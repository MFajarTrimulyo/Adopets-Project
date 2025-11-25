import './bootstrap';

import $ from 'jquery';
import Swal from 'sweetalert2';
import DataTable from 'datatables.net-dt';

window.$ = window.jQuery = $;
window.Swal = Swal;

$(function() {

    // ==========================================
    // 1. DATATABLES
    // ==========================================
    
    // Dashboard Tables 
    if ($('.dashboard-data-tables').length) {
        new DataTable('.dashboard-data-tables', {
            responsive: true,
            info: false,
            lengthChange: false,
            searching: false,
            paging: false,
            order: [],
        });
    }

    // Standard Tables
    const commonSettings = {
        responsive: true,
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
        }
    };

    // User Data
    if ($('#user-data-tables').length) {
        new DataTable('#user-data-tables', {
            ...commonSettings,
            language: { ...commonSettings.language, emptyTable: "Belum ada data user." }
        });
    }

    // Animal Data
    if ($('#animal-data-tables').length) {
        new DataTable('#animal-data-tables', {
            ...commonSettings,
            language: { ...commonSettings.language, emptyTable: "Belum ada data hewan." }
        });
    }
    
    // Animal Types
    if ($('#animal-type-data-tables').length) {
        new DataTable('#animal-type-data-tables', {
            ...commonSettings,
            lengthChange: false,
            language: { ...commonSettings.language, emptyTable: "Belum ada data jenis hewan." }
        });
    }

    // Adoptions
    if ($('#adoption-data-tables').length) {
        new DataTable('#adoption-data-tables', {
            ...commonSettings,
            language: { ...commonSettings.language, emptyTable: "Tidak ada pengajuan aktif saat ini." }
        });
    }
    
    // Reports
    if ($('#report-data-tables').length) {
        new DataTable('#report-data-tables', {
            ...commonSettings,
            language: { ...commonSettings.language, emptyTable: "Belum ada data laporan aktif." }
        });
    }


    // ==========================================
    // 2. DROPDOWN (UPDATED FOR NEW LAYOUT)
    // ==========================================
    
    function setupDropdown(toggleId, menuId, iconId) {
        const $toggle = $(toggleId);
        const $menu = $(menuId);
        const $icon = $(iconId);

        if ($toggle.length && $menu.length) {
            $toggle.on('click', function(e) {
                e.stopPropagation();
                const isHidden = $menu.hasClass('hidden');

                // Close other main menus
                $('[id$="-menu"]').not($menu).addClass('hidden');
                $('[id$="-icon"]').not($icon).css('transform', 'rotate(0deg)');
                
                // Toggle current
                if (isHidden) {
                    $menu.removeClass('hidden');
                    if($icon.length) $icon.css('transform', 'rotate(180deg)');
                } else {
                    $menu.addClass('hidden');
                    if($icon.length) $icon.css('transform', 'rotate(0deg)');
                }
            });
        }
    }

    // Initialize Dropdowns using New IDs
    setupDropdown('#main-menu-toggle', '#main-menu-content', '#main-menu-icon');
    setupDropdown('#profile-toggle', '#profile-menu', '#profile-icon');

    setupDropdown('#notification-toggle', '#notification-menu');

    // Action Dropdown (Inside Tables)
    $('.action-dropdown-toggle').on('click', function(e) {
        e.stopPropagation();
        const $currentMenu = $(this).next('.action-dropdown-menu');
        
        // Close all other action menus
        $('.action-dropdown-menu').not($currentMenu).addClass('hidden');
        
        // Toggle this one
        $currentMenu.toggleClass('hidden');
    });

    // Close All Dropdowns when clicking outside
    $(document).on('click', function() {
        $('#main-menu-content').addClass('hidden');
        $('#main-menu-icon').css('transform', 'rotate(0deg)');

        $('#profile-menu').addClass('hidden');
        $('#profile-icon').css('transform', 'rotate(0deg)');

        $('.action-dropdown-menu').addClass('hidden');
    });

    // Prevent closing when clicking inside the menu
    $('#main-menu-content, #profile-menu, .action-dropdown-menu').on('click', function(e) {
        e.stopPropagation();
    });


    // ==========================================
    // 3. SWEETALERT
    // ==========================================
    const successMessage = $('body').data('success-message');
    const errorMessage = $('body').data('error-message');

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onclick = Swal.close;
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
    });

    if (successMessage) {
        Toast.fire({
            icon: 'success',
            title: successMessage
        });
    }

    if (errorMessage) {
        Toast.fire({
            icon: 'error',
            title: errorMessage
        });
    }
});
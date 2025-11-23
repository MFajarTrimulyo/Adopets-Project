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
    if ($('.dashboard-data-tables').length) {
        new DataTable('.dashboard-data-tables', {
            responsive: true,
            info: false,
            lengthChange: false,
            layout: {
                topStart: 'search',
                topEnd: null
            },
            paging: false,
        });
    }

    if ($('#user-data-tables').length) {
        new DataTable('#user-data-tables', {
            responsive: true,
            language: {
                emptyTable: "Belum ada data user.",
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            }
        });
    }

    if ($('#animal-data-tables').length) {
        new DataTable('#animal-data-tables', {
            responsive: true,
            language: {
                emptyTable: "Belum ada data hewan.",
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            }
        });
    }
    
    if ($('#animal-type-data-tables').length) {
        new DataTable('#animal-type-data-tables', {
            lengthChange: false,
            responsive: true,
            language: {
                emptyTable: "Belum ada data jenis hewan.",
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            }
        });
    }

    if ($('#adoption-data-tables').length) {
        new DataTable('#adoption-data-tables', {
            responsive: true,
            // Optional: Customize the empty message here
            language: {
                emptyTable: "Tidak ada pengajuan aktif saat ini.",
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            }
        });
    }
    
    if ($('#history-data-tables').length) {
        new DataTable('#history-data-tables', {
            responsive: true,
            language: {
                emptyTable: "Belum ada riwayat adopsi.",
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            }
        });
    }

    if ($('#report-data-tables').length) {
        new DataTable('#report-data-tables', {
            responsive: true,
            language: {
                emptyTable: "Belum ada data laporan aktif.",
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            }
        });
    }

    if ($('#report-history-tables').length) {
        new DataTable('#report-history-tables', {
            responsive: true,
            language: {
                emptyTable: "Belum ada riwayat Laporan.",
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            }
        });
    }


    // ==========================================
    // 2. DROPDOWN
    // ==========================================
    var $toggleBtn = $('#dropdown-toggle');
    var $dropdownMenu = $('#dropdown-menu');
    var $dropdownIcon = $('#dropdown-icon');

    $toggleBtn.on('click', function(e) {
        e.stopPropagation();
        $dropdownMenu.toggleClass('hidden');
        $dropdownIcon.toggleClass('rotate-180');
    });

    // Profile Dropdown
    var $profileToggle = $('#profile-toggle');
    var $profileMenu = $('#profile-menu');
    var $profileIcon = $('#profile-icon');

    $profileToggle.on('click', function(e) {
        e.stopPropagation();
        $profileMenu.toggleClass('hidden');
        $profileIcon.toggleClass('rotate-180');
    });

    // Change Action Dropdown
    var $actionToggle = $('.action-dropdown-toggle');
    var $actionMenu = $('.action-dropdown-menu');


    $actionToggle.on('click', function(e) {
        e.stopPropagation();
        var $menu = $(this).next($actionMenu);
        $actionMenu.not($menu).addClass('hidden');
        $menu.toggleClass('hidden');
    });

    // Menutup Semua Dropdown saat klik di luar
    $(document).on('click', function() {
        $dropdownMenu.addClass('hidden');
        $dropdownIcon.removeClass('rotate-180');

        $profileMenu.addClass('hidden');
        $profileIcon.removeClass('rotate-180');

        $actionMenu.addClass('hidden');
    });

    // Mencegah Menu Tertutup saat klik di dalam Menu
    $profileMenu.on('click', function(e) {
        e.stopPropagation();
    });
    $dropdownMenu.on('click', function(e) {
        e.stopPropagation();
    });
    $actionMenu.on('click', function(e) {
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
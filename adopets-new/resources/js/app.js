import './bootstrap';

import $ from 'jquery';
window.$ = window.jQuery = $;

import DataTable from 'datatables.net-dt';

$(document).ready(function() {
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
    
    new DataTable('#user-data-tables', {});
    new DataTable('#animal-data-tables', {});
    new DataTable('#adoption-data-tables', {});
    new DataTable('#report-data-tables', {});
});


// For Dropdown
$(function() {
    // Menu Dropdown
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

    // Change Role Dropdown
    var $roleToggle = $('.role-dropdown-toggle');
    var $roleMenu = $('.role-dropdown-menu');


    $roleToggle.on('click', function(e) {
        e.stopPropagation();
        var $menu = $(this).next($roleMenu);
        $roleMenu.not($menu).addClass('hidden');
        $menu.toggleClass('hidden');
    });

    // Closing All Dropdown
    $(document).on('click', function() {
        $dropdownMenu.addClass('hidden');
        $dropdownIcon.removeClass('rotate-180');

        $profileMenu.addClass('hidden');
        $profileIcon.removeClass('rotate-180');

        $roleMenu.addClass('hidden');
    });

    // Prevent Menus From Closing when Pressing Inside
    $profileMenu.on('click', function(e) {
        e.stopPropagation();
    });
    $dropdownMenu.on('click', function(e) {
        e.stopPropagation();
    });
    $roleMenu.on('click', function(e) {
        e.stopPropagation();
    });
});
<?php

/**
 * Ensures that the module init file can't be accessed directly, only within the application.
 */
defined('BASEPATH') or exit('No direct script access allowed');

/*
Module Name: Form Builder
Description: A powerful form builder and response database for Perfex CRM. Create beautiful forms with a drag-and-drop builder, share them via public links, and manage responses — like Google Forms or Typeform, built right into your CRM.
Version: 1.0.0
Requires at least: 2.3.*
Author: Perfex Form Builder
Author URI: https://perfexcrm.com
*/

define('PERFEX_FORM_MODULE_NAME', 'perfex_form');

/**
 * Register activation hook
 */
register_activation_hook(PERFEX_FORM_MODULE_NAME, 'perfex_form_activation_hook');

function perfex_form_activation_hook()
{
    $CI = &get_instance();
    require(__DIR__ . '/install.php');
}

/**
 * Register deactivation hook
 */
register_deactivation_hook(PERFEX_FORM_MODULE_NAME, 'perfex_form_deactivation_hook');

function perfex_form_deactivation_hook()
{
    // Nothing to do on deactivation for now
}

/**
 * Register uninstall hook
 */
register_uninstall_hook(PERFEX_FORM_MODULE_NAME, 'perfex_form_uninstall_hook');

function perfex_form_uninstall_hook()
{
    $CI = &get_instance();
    require(__DIR__ . '/uninstall.php');
}

/**
 * Register language files
 */
register_language_files(PERFEX_FORM_MODULE_NAME, [PERFEX_FORM_MODULE_NAME]);

/**
 * Register staff permissions
 */
hooks()->add_action('admin_init', 'perfex_form_register_permissions');

function perfex_form_register_permissions()
{
    $capabilities = [];
    $capabilities['capabilities'] = [
        'view'             => _l('pf_permission_view'),
        'create'           => _l('pf_permission_create'),
        'edit'             => _l('pf_permission_edit'),
        'delete'           => _l('pf_permission_delete'),
        'view_submissions' => _l('pf_permission_view_submissions'),
    ];

    register_staff_capabilities('perfex-form-builder', $capabilities, _l('pf_module_name'));
}

/**
 * Add sidebar menu item
 */
hooks()->add_action('admin_init', 'perfex_form_init_menu_items');

function perfex_form_init_menu_items()
{
    $CI = &get_instance();

    if (staff_can('view', 'perfex-form-builder')) {
        $CI->app_menu->add_sidebar_menu_item('perfex-form-builder', [
            'name'     => _l('pf_menu_form_builder'),
            'collapse' => true,
            'position' => 37,
            'icon'     => 'fa fa-wpforms',
        ]);

        $CI->app_menu->add_sidebar_children_item('perfex-form-builder', [
            'slug'     => 'perfex-form-all-forms',
            'name'     => _l('pf_menu_all_forms'),
            'href'     => admin_url('perfex_form'),
            'position' => 1,
            'icon'     => 'fa fa-list',
        ]);

        $CI->app_menu->add_sidebar_children_item('perfex-form-builder', [
            'slug'     => 'perfex-form-new-form',
            'name'     => _l('pf_menu_new_form'),
            'href'     => admin_url('perfex_form/create'),
            'position' => 2,
            'icon'     => 'fa fa-plus',
        ]);
    }
}

/**
 * Load module CSS in admin area
 */
hooks()->add_action('app_admin_head', 'perfex_form_add_admin_head');

function perfex_form_add_admin_head()
{
    $CI = &get_instance();

    // Only load on our module pages
    if ($CI->uri->segment(2) === 'perfex_form' || $CI->uri->segment(1) === 'perfex_form') {
        echo '<link rel="stylesheet" type="text/css" href="' . module_dir_url(PERFEX_FORM_MODULE_NAME, 'assets/css/builder.css') . '?v=' . time() . '">';
    }
}

/**
 * Load module JS in admin footer
 */
hooks()->add_action('app_admin_footer', 'perfex_form_add_admin_footer');

function perfex_form_add_admin_footer()
{
    $CI = &get_instance();

    if ($CI->uri->segment(2) === 'perfex_form' || $CI->uri->segment(1) === 'perfex_form') {
        echo '<script src="' . module_dir_url(PERFEX_FORM_MODULE_NAME, 'assets/js/builder.js') . '?v=' . time() . '"></script>';
    }
}

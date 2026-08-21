<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Form Builder Module — Uninstall
 *
 * Drops all tables created by the module and cleans up uploads.
 */

$CI = &get_instance();

$CI->db->query('DROP TABLE IF EXISTS `' . db_prefix() . 'pf_rate_limits`');
$CI->db->query('DROP TABLE IF EXISTS `' . db_prefix() . 'pf_entries`');
$CI->db->query('DROP TABLE IF EXISTS `' . db_prefix() . 'pf_submissions`');
$CI->db->query('DROP TABLE IF EXISTS `' . db_prefix() . 'pf_fields`');
$CI->db->query('DROP TABLE IF EXISTS `' . db_prefix() . 'pf_forms`');

// Note: Upload files in uploads/perfex_form/ are NOT deleted on uninstall
// to prevent data loss. Admin should manually remove if needed.

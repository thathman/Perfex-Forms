<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Form Builder Module — Install / Activation
 *
 * Creates the database tables required by the module.
 * Uses db_prefix() to respect user-configured table prefix.
 */

$CI = &get_instance();

// ──────────────────────────────────────────────
// 1. Forms table
// ──────────────────────────────────────────────
if (!$CI->db->table_exists(db_prefix() . 'pf_forms')) {
    $CI->db->query('CREATE TABLE `' . db_prefix() . "pf_forms` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `title` VARCHAR(255) NOT NULL,
        `description` TEXT NULL,
        `slug` VARCHAR(255) NOT NULL,
        `hash` VARCHAR(32) NOT NULL,
        `status` ENUM('draft','active','closed') NOT NULL DEFAULT 'draft',
        `render_mode` ENUM('classic','conversational') NOT NULL DEFAULT 'classic',
        `settings` TEXT NULL COMMENT 'JSON: theme color, branding, etc.',
        `require_login` TINYINT(1) NOT NULL DEFAULT 0,
        `limit_responses` INT(11) NULL DEFAULT NULL,
        `thankyou_message` TEXT NULL,
        `redirect_url` VARCHAR(500) NULL,
        `notify_emails` VARCHAR(500) NULL COMMENT 'Comma-separated staff emails to notify',
        `webhook_url` VARCHAR(500) NULL COMMENT 'Webhook URL to POST submission data',
        `webhook_secret` VARCHAR(255) NULL COMMENT 'Secret for webhook signature',
        `auto_create_lead` TINYINT(1) NOT NULL DEFAULT 0,
        `lead_source` INT(11) NULL DEFAULT NULL COMMENT 'Perfex lead source ID',
        `lead_status` INT(11) NULL DEFAULT NULL COMMENT 'Perfex lead status ID',
        `lead_assigned` INT(11) NULL DEFAULT NULL COMMENT 'Staff ID to assign lead to',
        `lead_field_map` TEXT NULL COMMENT 'JSON: form field ID -> lead field mapping',
        `attach_to_contact` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Try to match/link to existing contact by email',
        `contact_field_map` TEXT NULL COMMENT 'JSON: form field ID -> contact field mapping',
        `spam_honeypot` TINYINT(1) NOT NULL DEFAULT 1 COMMENT 'Enable honeypot spam check',
        `spam_time_check` INT(11) NOT NULL DEFAULT 3 COMMENT 'Min seconds to submit (0=disabled)',
        `spam_daily_limit` INT(11) NOT NULL DEFAULT 0 COMMENT 'Max submissions per IP per day (0=unlimited)',
        `recaptcha_enabled` TINYINT(1) NOT NULL DEFAULT 0,
        `recaptcha_site_key` VARCHAR(255) NULL,
        `recaptcha_secret_key` VARCHAR(255) NULL,
        `created_by` INT(11) NOT NULL DEFAULT 0,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `slug` (`slug`),
        KEY `hash` (`hash`),
        KEY `status` (`status`)
    ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}

// ──────────────────────────────────────────────
// 2. Fields table
// ──────────────────────────────────────────────
if (!$CI->db->table_exists(db_prefix() . 'pf_fields')) {
    $CI->db->query('CREATE TABLE `' . db_prefix() . "pf_fields` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `form_id` INT(11) NOT NULL,
        `field_type` VARCHAR(50) NOT NULL DEFAULT 'text',
        `label` VARCHAR(500) NOT NULL,
        `description` VARCHAR(500) NULL,
        `placeholder` VARCHAR(255) NULL,
        `is_required` TINYINT(1) NOT NULL DEFAULT 0,
        `options` TEXT NULL COMMENT 'JSON array for select/radio/checkbox options',
        `validation_rules` TEXT NULL COMMENT 'JSON: min, max, pattern, file types, etc.',
        `field_order` INT(11) NOT NULL DEFAULT 0,
        `settings` TEXT NULL COMMENT 'JSON: conditional logic, width, etc.',
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `form_id` (`form_id`),
        KEY `field_order` (`field_order`)
    ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}

// ──────────────────────────────────────────────
// 3. Submissions table
// ──────────────────────────────────────────────
if (!$CI->db->table_exists(db_prefix() . 'pf_submissions')) {
    $CI->db->query('CREATE TABLE `' . db_prefix() . "pf_submissions` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `form_id` INT(11) NOT NULL,
        `contact_id` INT(11) NULL DEFAULT NULL,
        `lead_id` INT(11) NULL DEFAULT NULL COMMENT 'Auto-created lead ID',
        `submitted_by_name` VARCHAR(255) NULL,
        `submitted_by_email` VARCHAR(255) NULL,
        `ip_address` VARCHAR(45) NULL,
        `user_agent` VARCHAR(500) NULL,
        `status` ENUM('new','read','archived') NOT NULL DEFAULT 'new',
        `submitted_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `form_id` (`form_id`),
        KEY `contact_id` (`contact_id`),
        KEY `lead_id` (`lead_id`),
        KEY `status` (`status`)
    ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}

// ──────────────────────────────────────────────
// 4. Entries table (individual field values)
// ──────────────────────────────────────────────
if (!$CI->db->table_exists(db_prefix() . 'pf_entries')) {
    $CI->db->query('CREATE TABLE `' . db_prefix() . "pf_entries` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `submission_id` INT(11) NOT NULL,
        `field_id` INT(11) NOT NULL,
        `field_label` VARCHAR(500) NULL COMMENT 'Snapshot of label at time of submission',
        `value` LONGTEXT NULL,
        PRIMARY KEY (`id`),
        KEY `submission_id` (`submission_id`),
        KEY `field_id` (`field_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}

// ──────────────────────────────────────────────
// 5. Spam rate limiting table
// ──────────────────────────────────────────────
if (!$CI->db->table_exists(db_prefix() . 'pf_rate_limits')) {
    $CI->db->query('CREATE TABLE `' . db_prefix() . "pf_rate_limits` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `form_id` INT(11) NOT NULL,
        `ip_address` VARCHAR(45) NOT NULL,
        `submitted_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `form_ip_date` (`form_id`, `ip_address`, `submitted_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}

// ──────────────────────────────────────────────
// 6. Create dedicated upload directory
// ──────────────────────────────────────────────
$upload_path = FCPATH . 'uploads/perfex_form/';
if (!is_dir($upload_path)) {
    mkdir($upload_path, 0755, true);
    // Security: prevent directory listing
    file_put_contents($upload_path . 'index.html', '');
    file_put_contents($upload_path . '.htaccess', "Options -Indexes\n");
}

<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Form Builder Module — English Language File
 */

// Module & menu
$lang['pf_module_name']        = 'Form Builder';
$lang['pf_menu_form_builder']  = 'Form Builder';
$lang['pf_menu_all_forms']     = 'All Forms';
$lang['pf_menu_new_form']      = 'New Form';

// Permissions
$lang['pf_permission_view']             = 'View Forms';
$lang['pf_permission_create']           = 'Create Forms';
$lang['pf_permission_edit']             = 'Edit Forms';
$lang['pf_permission_delete']           = 'Delete Forms';
$lang['pf_permission_view_submissions'] = 'View Submissions';

// Forms list
$lang['pf_forms']              = 'Forms';
$lang['pf_form']               = 'Form';
$lang['pf_new_form']           = 'New Form';
$lang['pf_edit_form']          = 'Edit Form';
$lang['pf_form_title']         = 'Form Title';
$lang['pf_form_description']   = 'Description';
$lang['pf_form_status']        = 'Status';
$lang['pf_form_responses']     = 'Responses';
$lang['pf_form_created']       = 'Created';
$lang['pf_form_actions']       = 'Actions';
$lang['pf_form_share_link']    = 'Share Link';
$lang['pf_form_no_forms']      = 'No forms found. Click "New Form" to create one.';

// Status
$lang['pf_status_draft']       = 'Draft';
$lang['pf_status_active']      = 'Active';
$lang['pf_status_closed']      = 'Closed';

// Form builder
$lang['pf_builder']            = 'Form Builder';
$lang['pf_builder_title']      = 'Build Your Form';
$lang['pf_save_form']          = 'Save Form';
$lang['pf_preview_form']       = 'Preview';
$lang['pf_share_form']         = 'Share';
$lang['pf_duplicate_form']     = 'Duplicate';
$lang['pf_delete_form']        = 'Delete Form';
$lang['pf_form_saved']         = 'Form saved successfully.';
$lang['pf_form_created_success'] = 'Form created successfully.';
$lang['pf_form_updated']       = 'Form updated successfully.';
$lang['pf_form_deleted']       = 'Form deleted successfully.';
$lang['pf_form_duplicated']    = 'Form duplicated successfully.';
$lang['pf_confirm_delete']     = 'Are you sure you want to delete this form? All submissions will also be deleted.';

// Field types
$lang['pf_field_text']          = 'Short Text';
$lang['pf_field_textarea']      = 'Long Text';
$lang['pf_field_email']         = 'Email';
$lang['pf_field_number']        = 'Number';
$lang['pf_field_phone']         = 'Phone';
$lang['pf_field_date']          = 'Date';
$lang['pf_field_time']          = 'Time';
$lang['pf_field_select']        = 'Dropdown';
$lang['pf_field_multi_select']  = 'Multi Select';
$lang['pf_field_radio']         = 'Multiple Choice';
$lang['pf_field_checkbox']      = 'Checkboxes';
$lang['pf_field_file_upload']   = 'File Upload';
$lang['pf_field_rating']        = 'Rating';
$lang['pf_field_scale']         = 'Linear Scale';
$lang['pf_field_section_break'] = 'Section Break';
$lang['pf_field_heading']       = 'Heading';

// Field properties
$lang['pf_field_label']         = 'Question';
$lang['pf_field_description']   = 'Description';
$lang['pf_field_placeholder']   = 'Placeholder';
$lang['pf_field_required']      = 'Required';
$lang['pf_field_options']       = 'Options';
$lang['pf_field_add_option']    = 'Add Option';
$lang['pf_field_remove']        = 'Remove Field';
$lang['pf_field_duplicate']     = 'Duplicate Field';
$lang['pf_drag_field_here']     = 'Drag a field type here to add it to your form';
$lang['pf_no_fields']           = 'Your form is empty. Drag fields from the left panel to start building.';

// Field palette sections
$lang['pf_palette_basic']       = 'Basic Fields';
$lang['pf_palette_choice']      = 'Choice Fields';
$lang['pf_palette_advanced']    = 'Advanced Fields';
$lang['pf_palette_layout']      = 'Layout Elements';

// Form settings
$lang['pf_settings']                = 'Settings';
$lang['pf_settings_general']        = 'General';
$lang['pf_settings_appearance']     = 'Appearance';
$lang['pf_settings_notifications']  = 'Notifications';
$lang['pf_render_mode']             = 'Form Style';
$lang['pf_render_classic']          = 'Classic (all questions visible)';
$lang['pf_render_conversational']   = 'Conversational (one at a time)';
$lang['pf_require_login']           = 'Require login to submit';
$lang['pf_limit_responses']         = 'Limit number of responses';
$lang['pf_limit_responses_help']    = 'Leave empty for unlimited.';
$lang['pf_thankyou_message']        = 'Thank You Message';
$lang['pf_redirect_url']            = 'Redirect URL after submission';
$lang['pf_theme_color']             = 'Theme Color';
$lang['pf_notify_emails']           = 'Notify these emails on new submission';
$lang['pf_notify_emails_help']      = 'Comma-separated email addresses.';
$lang['pf_notify_template']         = 'Submission Email Template (HTML)';
$lang['pf_notify_template_help']    = 'Available placeholders: {form_title}, {submission_id}, {submitted_at}, {submission_link}, {responses_html}, {responses_text}.';

// Webhooks
$lang['pf_settings_webhooks']       = 'Webhooks';
$lang['pf_webhook_url']             = 'Webhook URL';
$lang['pf_webhook_url_help']        = 'POST JSON payload to this URL on every new submission.';
$lang['pf_webhook_secret']          = 'Webhook Secret';
$lang['pf_webhook_secret_help']     = 'Included as X-PF-Signature header (HMAC-SHA256). Leave empty for no signature.';

// Lead creation
$lang['pf_settings_leads']          = 'Lead Creation';
$lang['pf_auto_create_lead']        = 'Auto-create lead on new submission';
$lang['pf_auto_create_lead_help']   = 'A new lead will be created in Perfex CRM for each submission.';
$lang['pf_lead_source']             = 'Lead Source';
$lang['pf_lead_status']             = 'Lead Status';
$lang['pf_lead_assigned']           = 'Assign Lead To';
$lang['pf_lead_field_map']          = 'Map Form Fields to Lead Fields';
$lang['pf_lead_field_name']         = 'Name';
$lang['pf_lead_field_email']        = 'Email';
$lang['pf_lead_field_phone']        = 'Phone';
$lang['pf_lead_field_company']      = 'Company';
$lang['pf_lead_field_title']        = 'Position';
$lang['pf_lead_field_address']      = 'Address';
$lang['pf_lead_field_city']         = 'City';
$lang['pf_lead_field_country']      = 'Country';
$lang['pf_lead_field_website']      = 'Website';
$lang['pf_lead_field_description']  = 'Description';
$lang['pf_lead_field_none']         = '— Do not map —';
$lang['pf_lead_created']            = 'Lead auto-created from form submission.';
$lang['pf_select_form_field']       = 'Select form field...';

// Contact attachment
$lang['pf_settings_contacts']       = 'Contact Linking';
$lang['pf_attach_to_contact']       = 'Link submissions to existing contacts';
$lang['pf_attach_to_contact_help']  = 'Match by email address. If a contact exists, the submission will be linked to them.';
$lang['pf_contact_linked']          = 'Linked to Contact';
$lang['pf_lead_linked']             = 'Lead Created';

// Spam protection
$lang['pf_settings_spam']           = 'Spam Protection';
$lang['pf_spam_honeypot']           = 'Enable honeypot field';
$lang['pf_spam_honeypot_help']      = 'Hidden field that bots fill but humans don\'t see.';
$lang['pf_spam_time_check']         = 'Minimum submission time (seconds)';
$lang['pf_spam_time_check_help']    = 'Reject submissions faster than this. 0 = disabled.';
$lang['pf_spam_daily_limit']        = 'Max submissions per IP per day';
$lang['pf_spam_daily_limit_help']   = '0 = unlimited.';
$lang['pf_recaptcha_enabled']       = 'Enable reCAPTCHA v2';
$lang['pf_recaptcha_site_key']      = 'reCAPTCHA Site Key';
$lang['pf_recaptcha_secret_key']    = 'reCAPTCHA Secret Key';
$lang['pf_recaptcha_use_perfex_keys']      = 'Use global Perfex reCAPTCHA keys';
$lang['pf_recaptcha_use_perfex_keys_help'] = 'Uses keys from Setup > Settings > Google.';
$lang['pf_recaptcha_site_key_placeholder'] = 'Leave empty to use Perfex global key';
$lang['pf_recaptcha_secret_key_placeholder'] = 'Leave empty to use Perfex global key';
$lang['pf_spam_detected']           = 'Your submission was flagged as spam. Please try again.';
$lang['pf_too_fast']                = 'You submitted too quickly. Please wait a moment and try again.';
$lang['pf_rate_limited']            = 'Too many submissions from your IP address. Please try again later.';
$lang['pf_recaptcha_failed']        = 'reCAPTCHA verification failed. Please try again.';

// Submissions
$lang['pf_submissions']              = 'Submissions';
$lang['pf_submission']               = 'Submission';
$lang['pf_submission_detail']        = 'Submission Detail';
$lang['pf_submission_date']          = 'Submitted At';
$lang['pf_submission_by']            = 'Submitted By';
$lang['pf_submission_ip']            = 'IP Address';
$lang['pf_submission_status']        = 'Status';
$lang['pf_submission_new']           = 'New';
$lang['pf_submission_read']          = 'Read';
$lang['pf_submission_archived']      = 'Archived';
$lang['pf_no_submissions']           = 'No submissions yet.';
$lang['pf_mark_as_read']             = 'Mark as Read';
$lang['pf_delete_submission']        = 'Delete Submission';
$lang['pf_confirm_delete_submission'] = 'Are you sure you want to delete this submission?';
$lang['pf_export_csv']               = 'Export CSV';
$lang['pf_export_excel']             = 'Export Excel';
$lang['pf_download_submission']      = 'Download Submission';
$lang['pf_back_to_submissions']      = 'Back to Submissions';
$lang['pf_back_to_forms']            = 'Back to Forms';
$lang['pf_total_submissions']        = 'Total Submissions';
$lang['pf_new_submissions']          = 'New Submissions';

// Public form
$lang['pf_submit']                = 'Submit';
$lang['pf_next']                  = 'Next';
$lang['pf_previous']              = 'Previous';
$lang['pf_form_not_found']        = 'Form not found.';
$lang['pf_form_closed']           = 'This form is no longer accepting submissions.';
$lang['pf_form_limit_reached']    = 'This form has reached its maximum number of responses.';
$lang['pf_form_login_required']   = 'You must be logged in to submit this form.';
$lang['pf_form_submitted']        = 'Your response has been recorded. Thank you!';
$lang['pf_default_thankyou']      = 'Thank you for your submission!';
$lang['pf_field_required_error']  = 'This field is required.';
$lang['pf_field_email_error']     = 'Please enter a valid email address.';
$lang['pf_field_number_error']    = 'Please enter a valid number.';
$lang['pf_file_upload_error']     = 'File upload failed. Please try again.';
$lang['pf_file_type_error']       = 'File type not allowed.';
$lang['pf_file_size_error']       = 'File is too large. Maximum size: %s MB.';

// Misc
$lang['pf_copied_to_clipboard']   = 'Link copied to clipboard!';
$lang['pf_link']                  = 'Link';
$lang['pf_anonymous']             = 'Anonymous';
$lang['pf_view_lead']             = 'View Lead';
$lang['pf_view_contact']          = 'View Contact';

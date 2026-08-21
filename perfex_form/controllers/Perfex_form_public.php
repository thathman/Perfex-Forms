<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Perfex Form Builder — Public Controller
 *
 * Handles public form display and submission with:
 * - Spam protection (honeypot, time check, rate limiting, reCAPTCHA v2)
 * - File uploads to dedicated uploads/perfex_form/ directory
 * - Auto lead creation in Perfex CRM
 * - Contact matching/linking by email
 * - Webhook firing on submission
 * - Email notifications
 */
class Perfex_form_public extends App_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('perfex_form/perfex_form_model', 'pf_model');
    }

    /**
     * Display a public form by hash
     */
    public function view($hash = '')
    {
        if (empty($hash)) {
            show_404();
        }

        $form = $this->pf_model->get_form_by_hash($hash);
        if (!$form) {
            show_404();
        }

        // Check if form is active
        if ($form['status'] !== 'active') {
            $this->_render_message($form, _l('pf_form_closed'));
            return;
        }

        // Check login requirement (accept both client and staff sessions)
        if ($form['require_login'] && !$this->_is_logged_in_user()) {
            $this->_render_message($form, _l('pf_form_login_required'));
            return;
        }

        // Check response limit
        if ($form['limit_responses']) {
            $count = $this->pf_model->count_submissions($form['id']);
            if ($count >= $form['limit_responses']) {
                $this->_render_message($form, _l('pf_form_limit_reached'));
                return;
            }
        }

        $fields = $this->pf_model->get_fields($form['id']);

        // Decode JSON fields
        foreach ($fields as &$field) {
            $field['options'] = $field['options'] ? json_decode($field['options'], true) : [];
            $field['validation_rules'] = $field['validation_rules'] ? json_decode($field['validation_rules'], true) : [];
            $field['settings'] = $field['settings'] ? json_decode($field['settings'], true) : [];
        }

        $settings = $this->_decode_form_settings($form);
        $keys = $this->_resolve_recaptcha_keys($form, $settings);

        $data = [
            'form'               => $form,
            'fields'             => $fields,
            'settings'           => $settings,
            'recaptcha_site_key' => $keys['site_key'],
            'form_time'          => time(),  // For time-based spam check
        ];

        // Choose render mode
        $view = ($form['render_mode'] === 'conversational')
            ? 'perfex_form/public/form_conversational'
            : 'perfex_form/public/form_classic';

        $this->load->view($view, $data);
    }

    /**
     * Handle form submission
     */
    public function submit($hash = '')
    {
        if (empty($hash) || !$this->input->post()) {
            show_404();
        }

        $form = $this->pf_model->get_form_by_hash($hash);
        if (!$form || $form['status'] !== 'active') {
            show_404();
        }

        // Enforce login requirement for submit as well
        if ($form['require_login'] && !$this->_is_logged_in_user()) {
            $this->_render_message($form, _l('pf_form_login_required'));
            return;
        }

        $fields = $this->pf_model->get_fields($form['id']);
        $ip = $this->input->ip_address();

        // ─── SPAM PROTECTION ─────────────────────────────
        $spam_errors = $this->_check_spam($form, $ip);
        if (!empty($spam_errors)) {
            $this->_render_form_with_errors($form, $fields, $spam_errors);
            return;
        }

        // ─── RESPONSE LIMIT CHECK ────────────────────────
        if ($form['limit_responses']) {
            $count = $this->pf_model->count_submissions($form['id']);
            if ($count >= $form['limit_responses']) {
                $this->_render_message($form, _l('pf_form_limit_reached'));
                return;
            }
        }

        // ─── FIELD VALIDATION ────────────────────────────
        $errors = [];
        foreach ($fields as $field) {
            if ($field['is_required']) {
                $value = $this->input->post('field_' . $field['id']);
                if ($value === null || $value === '' || (is_array($value) && empty($value))) {
                    // For file_upload, check $_FILES
                    if ($field['field_type'] === 'file_upload') {
                        if (empty($_FILES['field_' . $field['id']]) || $_FILES['field_' . $field['id']]['error'] === UPLOAD_ERR_NO_FILE) {
                            $errors[] = $field['label'] . ': ' . _l('pf_field_required_error');
                        }
                    } else {
                        $errors[] = $field['label'] . ': ' . _l('pf_field_required_error');
                    }
                }
            }

            // Type-specific validation
            $value = $this->input->post('field_' . $field['id']);
            if (!empty($value)) {
                if ($field['field_type'] === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = $field['label'] . ': ' . _l('pf_field_email_error');
                }
                if ($field['field_type'] === 'number' && !is_numeric($value)) {
                    $errors[] = $field['label'] . ': ' . _l('pf_field_number_error');
                }
            }
        }

        if (!empty($errors)) {
            $this->_render_form_with_errors($form, $fields, $errors);
            return;
        }

        // ─── CREATE SUBMISSION ───────────────────────────
        $submission_data = [
            'form_id'            => $form['id'],
            'submitted_by_name'  => $this->input->post('_pf_name') ?: '',
            'submitted_by_email' => $this->input->post('_pf_email') ?: '',
            'ip_address'         => $ip,
            'user_agent'         => $this->input->user_agent(),
            'status'             => 'new',
        ];

        // Link to contact if logged in
        if (is_client_logged_in()) {
            $submission_data['contact_id'] = get_contact_user_id();
        }

        $submission_id = $this->pf_model->create_submission($submission_data);

        // ─── CREATE ENTRIES + FILE UPLOADS ───────────────
        $entries    = [];
        $entry_map  = []; // field_id => value (for lead/webhook/contact)

        foreach ($fields as $field) {
            // Skip layout fields
            if (in_array($field['field_type'], ['heading', 'section_break'])) {
                continue;
            }

            $field_name = 'field_' . $field['id'];

            // Handle file uploads
            if ($field['field_type'] === 'file_upload') {
                $upload_result = $this->pf_model->handle_file_upload($form['id'], $submission_id, $field_name);
                $value = $upload_result['path']; // Relative path or empty
                if (!$upload_result['success'] && !empty($upload_result['error'])) {
                    // Non-fatal: log error but continue
                    log_activity('File upload error [Form: ' . $form['title'] . ', Field: ' . $field['label'] . ']: ' . $upload_result['error']);
                }
            } else {
                $value = $this->input->post($field_name);
                // Handle array values (checkbox, multi_select)
                if (is_array($value)) {
                    $value = json_encode($value);
                }
            }

            $entries[] = [
                'submission_id' => $submission_id,
                'field_id'      => $field['id'],
                'field_label'   => $field['label'],
                'value'         => $value ?: '',
            ];

            $entry_map[$field['id']] = $value ?: '';
        }

        if (!empty($entries)) {
            $this->pf_model->create_entries($entries);
        }

        // ─── CONTACT LINKING ─────────────────────────────
        if ($form['attach_to_contact'] && !$submission_data['contact_id']) {
            $email = $this->pf_model->find_email_from_entries($fields, $entry_map);
            if (!$email && !empty($submission_data['submitted_by_email'])) {
                $email = $submission_data['submitted_by_email'];
            }
            if ($email) {
                $contact_id = $this->pf_model->find_contact_by_email($email);
                if ($contact_id) {
                    $this->pf_model->update_submission($submission_id, ['contact_id' => $contact_id]);
                    $submission_data['contact_id'] = $contact_id;
                }
            }
        }

        // ─── AUTO-CREATE LEAD ────────────────────────────
        if ($form['auto_create_lead']) {
            $this->pf_model->create_lead_from_submission($form, $submission_id, $entry_map, $fields);
        }

        // ─── RECORD RATE LIMIT ───────────────────────────
        $this->pf_model->record_rate_limit($form['id'], $ip);

        // ─── EMAIL NOTIFICATIONS ─────────────────────────
        if (!empty($form['notify_emails'])) {
            $this->_send_notification($form, $submission_id, $entry_map, $fields);
        }

        // ─── WEBHOOK ─────────────────────────────────────
        if (!empty($form['webhook_url'])) {
            $this->pf_model->fire_webhook($form, $submission_id, $entry_map, $fields);
        }

        // ─── REDIRECT ────────────────────────────────────
        if (!empty($form['redirect_url'])) {
            redirect($form['redirect_url']);
        } else {
            redirect(site_url('perfex_form/perfex_form_public/thankyou/' . $hash));
        }
    }

    /**
     * Thank you page
     */
    public function thankyou($hash = '')
    {
        $form = $this->pf_model->get_form_by_hash($hash);
        if (!$form) {
            show_404();
        }

        $data = [
            'form'     => $form,
            'settings' => $form['settings'] ? json_decode($form['settings'], true) : [],
        ];

        $this->load->view('perfex_form/public/form_thankyou', $data);
    }

    // ─────────────────────────────────────────────────────
    //  SPAM PROTECTION
    // ─────────────────────────────────────────────────────

    /**
     * Run all spam checks
     *
     * @return array  Array of error messages (empty = passed)
     */
    private function _check_spam($form, $ip)
    {
        $errors = [];

        // 1. Honeypot check
        if ($form['spam_honeypot']) {
            $honeypot = $this->input->post('_pf_website_url');
            if (!empty($honeypot)) {
                // Bot detected — silently reject (don't reveal why)
                $errors[] = _l('pf_spam_detected');
                log_activity('Spam detected (honeypot) [Form: ' . $form['title'] . ', IP: ' . $ip . ']');
                return $errors;
            }
        }

        // 2. Time-based check
        if ($form['spam_time_check'] > 0) {
            $form_loaded_at = (int)$this->input->post('_pf_t');
            $now = time();
            if ($form_loaded_at > 0 && ($now - $form_loaded_at) < $form['spam_time_check']) {
                $errors[] = _l('pf_too_fast');
                log_activity('Spam detected (too fast) [Form: ' . $form['title'] . ', IP: ' . $ip . ', Duration: ' . ($now - $form_loaded_at) . 's]');
                return $errors;
            }
        }

        // 3. Rate limiting
        if ($form['spam_daily_limit'] > 0) {
            if (!$this->pf_model->check_rate_limit($form['id'], $ip, $form['spam_daily_limit'])) {
                $errors[] = _l('pf_rate_limited');
                log_activity('Rate limited [Form: ' . $form['title'] . ', IP: ' . $ip . ']');
                return $errors;
            }
        }

        // 4. reCAPTCHA v2
        if ($form['recaptcha_enabled']) {
            $settings = $this->_decode_form_settings($form);
            $keys = $this->_resolve_recaptcha_keys($form, $settings);
            $token = $this->input->post('g-recaptcha-response');

            if (empty($token) || empty($keys['secret_key']) || !$this->pf_model->verify_recaptcha($token, $keys['secret_key'])) {
                $errors[] = _l('pf_recaptcha_failed');
                log_activity('reCAPTCHA failed [Form: ' . $form['title'] . ', IP: ' . $ip . ']');
                return $errors;
            }
        }

        return $errors;
    }

    // ─────────────────────────────────────────────────────
    //  HELPERS
    // ─────────────────────────────────────────────────────


    /**
     * Accept authenticated client portal users and authenticated staff users.
     */
    private function _is_logged_in_user()
    {
        $client_logged_in = function_exists('is_client_logged_in') && is_client_logged_in();
        $staff_logged_in  = function_exists('is_staff_logged_in') && is_staff_logged_in();

        return $client_logged_in || $staff_logged_in;
    }

    /**
     * Re-render form with errors
     */
    private function _render_form_with_errors($form, $fields, $errors)
    {
        foreach ($fields as &$f) {
            $f['options'] = $f['options'] ? json_decode($f['options'], true) : [];
            $f['validation_rules'] = $f['validation_rules'] ? json_decode($f['validation_rules'], true) : [];
            $f['settings'] = $f['settings'] ? json_decode($f['settings'], true) : [];
        }

        $data = [
            'form'               => $form,
            'fields'             => $fields,
            'settings'           => $this->_decode_form_settings($form),
            'recaptcha_site_key' => $this->_resolve_recaptcha_keys($form)['site_key'],
            'errors'             => $errors,
            'old_input'          => $this->input->post(),
            'form_time'          => time(),
        ];

        $view = ($form['render_mode'] === 'conversational')
            ? 'perfex_form/public/form_conversational'
            : 'perfex_form/public/form_classic';

        $this->load->view($view, $data);
    }

    /**
     * Render a message page (form closed, login required, etc.)
     */
    private function _render_message($form, $message)
    {
        $data = [
            'form'     => $form,
            'message'  => $message,
            'settings' => $form['settings'] ? json_decode($form['settings'], true) : [],
        ];
        $this->load->view('perfex_form/public/form_thankyou', $data);
    }

    /**
     * Send email notification to staff (enhanced with field values)
     */
    private function _send_notification($form, $submission_id, $entry_map, $fields)
    {
        $emails = array_map('trim', explode(',', $form['notify_emails']));
        $settings = $this->_decode_form_settings($form);
        $subject = 'New Form Submission: ' . $form['title'];

        // Field values
        $field_lookup = [];
        foreach ($fields as $f) {
            $field_lookup[$f['id']] = $f;
        }

        $field_rows_html = '';
        $field_rows_text = [];

        foreach ($entry_map as $field_id => $value) {
            $field_info = isset($field_lookup[$field_id]) ? $field_lookup[$field_id] : null;
            if (!$field_info || in_array($field_info['field_type'], ['heading', 'section_break'])) {
                continue;
            }

            $label = $field_info ? $field_info['label'] : 'Field ' . $field_id;
            $display_value = $value;

            // Decode JSON arrays for display
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                $display_value = implode(', ', $decoded);
            }

            $field_rows_html .= '<div style="margin-bottom: 12px;">';
            $field_rows_html .= '<strong style="color: #555; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">' . htmlspecialchars($label) . '</strong><br>';
            $field_rows_html .= '<span style="color: #333; font-size: 15px;">' . nl2br(htmlspecialchars($display_value ?: '—')) . '</span>';
            $field_rows_html .= '</div>';
            $field_rows_text[] = $label . ': ' . ($display_value ?: '-');
        }

        $submission_link = admin_url('perfex_form/submission_detail/' . $submission_id);
        $template = isset($settings['submission_email_template']) ? trim($settings['submission_email_template']) : '';
        if ($template === '') {
            $template = $this->_default_notification_template();
        }

        $replacements = [
            '{form_title}'     => htmlspecialchars($form['title']),
            '{submission_id}'  => (string)$submission_id,
            '{submitted_at}'   => date('Y-m-d H:i:s'),
            '{submission_link}' => htmlspecialchars($submission_link),
            '{responses_html}' => $field_rows_html,
            '{responses_text}' => nl2br(htmlspecialchars(implode("\n", $field_rows_text))),
        ];

        $body = strtr($template, $replacements);

        foreach ($emails as $email) {
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $CI = &get_instance();
                $CI->load->library('email');
                $CI->email->initialize();
                $CI->email->clear(true);
                $CI->email->set_newline("\r\n");
                $CI->email->set_mailtype('html');

                $from_email = trim((string)get_option('companyemail'));
                if ($from_email === '') {
                    $from_email = trim((string)get_option('smtp_email'));
                }
                $from_name = trim((string)get_option('companyname'));
                if ($from_name === '') {
                    $from_name = 'Perfex Form Builder';
                }

                if ($from_email === '') {
                    log_activity('Form notification skipped: missing sender email [Form: ' . $form['title'] . ', Submission: #' . $submission_id . ', Recipient: ' . $email . ']');
                    continue;
                }

                $CI->email->from($from_email, $from_name);
                $CI->email->to($email);
                $CI->email->subject($subject);
                $CI->email->message($body);

                if (!$CI->email->send()) {
                    $debug = $CI->email->print_debugger(['headers', 'subject']);
                    log_activity('Form notification failed [Form: ' . $form['title'] . ', Submission: #' . $submission_id . ', Recipient: ' . $email . '] Debug: ' . strip_tags($debug));
                } else {
                    log_activity('Form notification sent [Form: ' . $form['title'] . ', Submission: #' . $submission_id . ', Recipient: ' . $email . ']');
                }
            }
        }
    }

    private function _decode_form_settings($form)
    {
        $settings = !empty($form['settings']) ? json_decode($form['settings'], true) : [];
        return is_array($settings) ? $settings : [];
    }

    private function _resolve_recaptcha_keys($form, $settings = null)
    {
        if ($settings === null) {
            $settings = $this->_decode_form_settings($form);
        }

        $use_perfex = isset($settings['use_perfex_recaptcha']) ? (int)$settings['use_perfex_recaptcha'] === 1 : true;

        $site_key = '';
        $secret_key = '';

        if (!$use_perfex) {
            $site_key = isset($form['recaptcha_site_key']) ? trim($form['recaptcha_site_key']) : '';
            $secret_key = isset($form['recaptcha_secret_key']) ? trim($form['recaptcha_secret_key']) : '';
        }

        if ($site_key === '') {
            $site_key = trim((string)get_option('recaptcha_site_key'));
        }
        if ($secret_key === '') {
            $secret_key = trim((string)get_option('recaptcha_secret_key'));
        }

        return [
            'site_key'   => $site_key,
            'secret_key' => $secret_key,
        ];
    }

    private function _default_notification_template()
    {
        return '<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">'
            . '<div style="background: #4f46e5; color: #fff; padding: 20px; border-radius: 8px 8px 0 0;">'
            . '<h2 style="margin: 0;">New Submission Received</h2>'
            . '<p style="margin: 5px 0 0; opacity: 0.85;">{form_title}</p>'
            . '</div>'
            . '<div style="background: #f9f9f9; padding: 20px; border: 1px solid #eee; border-top: none; border-radius: 0 0 8px 8px;">'
            . '<p style="color: #888; font-size: 13px;">Submission #{submission_id} — {submitted_at}</p>'
            . '{responses_html}'
            . '<hr style="border: none; border-top: 1px solid #eee; margin: 16px 0;">'
            . '<a href="{submission_link}" style="display: inline-block; padding: 10px 20px; background: #4f46e5; color: #fff; text-decoration: none; border-radius: 5px; font-size: 14px;">View Full Submission</a>'
            . '</div>'
            . '</div>';
    }
}

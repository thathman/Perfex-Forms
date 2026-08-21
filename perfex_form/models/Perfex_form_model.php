<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Perfex Form Builder — Data Model
 *
 * Handles all CRUD operations for forms, fields, submissions, entries,
 * plus CRM integrations (leads, contacts), webhooks, file uploads, and spam protection.
 */
class Perfex_form_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // ─────────────────────────────────────────────────────
    //  FORMS
    // ─────────────────────────────────────────────────────

    /**
     * Get all forms, optionally filtered by status
     */
    public function get_forms($status = null)
    {
        if ($status) {
            $this->db->where('status', $status);
        }
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get(db_prefix() . 'pf_forms')->result_array();
    }

    /**
     * Get a single form by ID
     */
    public function get_form($id)
    {
        $this->db->where('id', $id);
        $form = $this->db->get(db_prefix() . 'pf_forms')->row_array();
        return $form ?: null;
    }

    /**
     * Get a single form by hash (for public access)
     */
    public function get_form_by_hash($hash)
    {
        $this->db->where('hash', $hash);
        $form = $this->db->get(db_prefix() . 'pf_forms')->row_array();
        return $form ?: null;
    }

    /**
     * Create a new form
     */
    public function create_form($data)
    {
        $data['slug']       = $this->_generate_slug($data['title']);
        $data['hash']       = md5(uniqid(mt_rand(), true));
        $data['created_by'] = get_staff_user_id();
        $data['created_at'] = date('Y-m-d H:i:s');

        // Defaults
        if (!isset($data['status'])) {
            $data['status'] = 'draft';
        }
        if (!isset($data['render_mode'])) {
            $data['render_mode'] = 'classic';
        }

        $this->db->insert(db_prefix() . 'pf_forms', $data);
        $insert_id = $this->db->insert_id();

        log_activity('Form Created [ID: ' . $insert_id . ', Title: ' . $data['title'] . ']');
        return $insert_id;
    }

    /**
     * Update an existing form
     */
    public function update_form($id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');

        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'pf_forms', $data);

        log_activity('Form Updated [ID: ' . $id . ']');
        return $this->db->affected_rows() > 0;
    }

    /**
     * Delete a form and all related data
     */
    public function delete_form($id)
    {
        $form = $this->get_form($id);
        if (!$form) {
            return false;
        }

        // Delete uploaded files for this form
        $this->_delete_form_uploads($id);

        // Delete entries for all submissions of this form
        $submissions = $this->get_submissions($id);
        foreach ($submissions as $sub) {
            $this->db->where('submission_id', $sub['id']);
            $this->db->delete(db_prefix() . 'pf_entries');
        }

        // Delete submissions
        $this->db->where('form_id', $id);
        $this->db->delete(db_prefix() . 'pf_submissions');

        // Delete fields
        $this->db->where('form_id', $id);
        $this->db->delete(db_prefix() . 'pf_fields');

        // Delete rate limits
        $this->db->where('form_id', $id);
        $this->db->delete(db_prefix() . 'pf_rate_limits');

        // Delete form
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'pf_forms');

        log_activity('Form Deleted [ID: ' . $id . ', Title: ' . $form['title'] . ']');
        return true;
    }

    /**
     * Duplicate a form (with fields, without submissions)
     */
    public function duplicate_form($id)
    {
        $form = $this->get_form($id);
        if (!$form) {
            return false;
        }

        $fields = $this->get_fields($id);

        // Create new form
        $new_form = $form;
        unset($new_form['id']);
        $new_form['title']      = $form['title'] . ' (Copy)';
        $new_form['slug']       = $this->_generate_slug($new_form['title']);
        $new_form['hash']       = md5(uniqid(mt_rand(), true));
        $new_form['status']     = 'draft';
        $new_form['created_by'] = get_staff_user_id();
        $new_form['created_at'] = date('Y-m-d H:i:s');
        $new_form['updated_at'] = null;

        $this->db->insert(db_prefix() . 'pf_forms', $new_form);
        $new_form_id = $this->db->insert_id();

        // Duplicate fields
        foreach ($fields as $field) {
            $new_field = $field;
            unset($new_field['id']);
            $new_field['form_id']    = $new_form_id;
            $new_field['created_at'] = date('Y-m-d H:i:s');
            $this->db->insert(db_prefix() . 'pf_fields', $new_field);
        }

        log_activity('Form Duplicated [Original ID: ' . $id . ', New ID: ' . $new_form_id . ']');
        return $new_form_id;
    }

    /**
     * Generate URL-safe slug
     */
    private function _generate_slug($title)
    {
        $slug = url_title($title, 'dash', true);

        // Ensure uniqueness
        $original_slug = $slug;
        $counter = 1;
        while (true) {
            $this->db->where('slug', $slug);
            $exists = $this->db->get(db_prefix() . 'pf_forms')->row();
            if (!$exists) {
                break;
            }
            $slug = $original_slug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    // ─────────────────────────────────────────────────────
    //  FIELDS
    // ─────────────────────────────────────────────────────

    /**
     * Get all fields for a form, ordered by field_order
     */
    public function get_fields($form_id)
    {
        $this->db->where('form_id', $form_id);
        $this->db->order_by('field_order', 'ASC');
        return $this->db->get(db_prefix() . 'pf_fields')->result_array();
    }

    /**
     * Get a single field
     */
    public function get_field($id)
    {
        $this->db->where('id', $id);
        return $this->db->get(db_prefix() . 'pf_fields')->row_array();
    }

    /**
     * Save fields for a form (replaces all existing fields)
     * Expects $fields_data as an array of field arrays
     */
    public function save_fields($form_id, $fields_data)
    {
        // Delete existing fields
        $this->db->where('form_id', $form_id);
        $this->db->delete(db_prefix() . 'pf_fields');

        // Insert new fields
        if (!empty($fields_data)) {
            foreach ($fields_data as $order => $field) {
                $insert = [
                    'form_id'          => $form_id,
                    'field_type'       => isset($field['field_type']) ? $field['field_type'] : 'text',
                    'label'            => isset($field['label']) ? $field['label'] : '',
                    'description'      => isset($field['description']) ? $field['description'] : '',
                    'placeholder'      => isset($field['placeholder']) ? $field['placeholder'] : '',
                    'is_required'      => isset($field['is_required']) ? (int)$field['is_required'] : 0,
                    'options'          => isset($field['options']) ? (is_array($field['options']) ? json_encode($field['options']) : $field['options']) : null,
                    'validation_rules' => isset($field['validation_rules']) ? (is_array($field['validation_rules']) ? json_encode($field['validation_rules']) : $field['validation_rules']) : null,
                    'field_order'      => $order,
                    'settings'         => isset($field['settings']) ? (is_array($field['settings']) ? json_encode($field['settings']) : $field['settings']) : null,
                    'created_at'       => date('Y-m-d H:i:s'),
                ];
                $this->db->insert(db_prefix() . 'pf_fields', $insert);
            }
        }

        // Touch parent form
        $this->db->where('id', $form_id);
        $this->db->update(db_prefix() . 'pf_forms', ['updated_at' => date('Y-m-d H:i:s')]);

        return true;
    }

    // ─────────────────────────────────────────────────────
    //  SUBMISSIONS
    // ─────────────────────────────────────────────────────

    /**
     * Get all submissions for a form
     */
    public function get_submissions($form_id, $status = null)
    {
        $this->db->where('form_id', $form_id);
        if ($status) {
            $this->db->where('status', $status);
        }
        $this->db->order_by('submitted_at', 'DESC');
        return $this->db->get(db_prefix() . 'pf_submissions')->result_array();
    }

    /**
     * Get a single submission
     */
    public function get_submission($id)
    {
        $this->db->where('id', $id);
        return $this->db->get(db_prefix() . 'pf_submissions')->row_array();
    }

    /**
     * Create a new submission
     */
    public function create_submission($data)
    {
        if (!isset($data['submitted_at'])) {
            $data['submitted_at'] = date('Y-m-d H:i:s');
        }
        if (!isset($data['status'])) {
            $data['status'] = 'new';
        }

        $this->db->insert(db_prefix() . 'pf_submissions', $data);
        return $this->db->insert_id();
    }

    /**
     * Update a submission
     */
    public function update_submission($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'pf_submissions', $data);
        return $this->db->affected_rows() > 0;
    }

    /**
     * Mark a submission as read
     */
    public function mark_submission_read($id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'pf_submissions', ['status' => 'read']);
        return $this->db->affected_rows() > 0;
    }

    /**
     * Delete a submission and its entries
     */
    public function delete_submission($id)
    {
        $submission = $this->get_submission($id);

        // Delete uploaded files for this submission
        if ($submission) {
            $this->_delete_submission_uploads($submission['form_id'], $id);
        }

        // Delete entries
        $this->db->where('submission_id', $id);
        $this->db->delete(db_prefix() . 'pf_entries');

        // Delete submission
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'pf_submissions');

        return true;
    }

    /**
     * Count submissions for a form
     */
    public function count_submissions($form_id, $status = null)
    {
        $this->db->where('form_id', $form_id);
        if ($status) {
            $this->db->where('status', $status);
        }
        return $this->db->count_all_results(db_prefix() . 'pf_submissions');
    }

    // ─────────────────────────────────────────────────────
    //  ENTRIES
    // ─────────────────────────────────────────────────────

    /**
     * Get all entries for a submission
     */
    public function get_entries($submission_id)
    {
        $this->db->where('submission_id', $submission_id);
        return $this->db->get(db_prefix() . 'pf_entries')->result_array();
    }

    /**
     * Create a single entry
     */
    public function create_entry($data)
    {
        $this->db->insert(db_prefix() . 'pf_entries', $data);
        return $this->db->insert_id();
    }

    /**
     * Create multiple entries at once
     */
    public function create_entries($entries)
    {
        if (!empty($entries)) {
            $this->db->insert_batch(db_prefix() . 'pf_entries', $entries);
        }
        return true;
    }

    // ─────────────────────────────────────────────────────
    //  FILE UPLOADS
    // ─────────────────────────────────────────────────────

    /**
     * Get upload path for a form/submission
     */
    public function get_upload_path($form_id, $submission_id = null)
    {
        $path = FCPATH . 'uploads/perfex_form/' . $form_id . '/';
        if ($submission_id) {
            $path .= $submission_id . '/';
        }
        return $path;
    }

    /**
     * Handle a file upload for a field
     *
     * @param int $form_id
     * @param int $submission_id
     * @param string $field_name   The $_FILES key (e.g. 'field_42')
     * @return array ['success' => bool, 'path' => relative path or '', 'error' => string]
     */
    public function handle_file_upload($form_id, $submission_id, $field_name)
    {
        if (empty($_FILES[$field_name]) || $_FILES[$field_name]['error'] === UPLOAD_ERR_NO_FILE) {
            return ['success' => true, 'path' => '', 'error' => ''];
        }

        if ($_FILES[$field_name]['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'path' => '', 'error' => _l('pf_file_upload_error')];
        }

        $upload_dir = $this->get_upload_path($form_id, $submission_id);

        // Create directory
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
            file_put_contents($upload_dir . 'index.html', '');
        }

        // Allowed file types
        $allowed_types = 'gif|jpg|jpeg|png|pdf|doc|docx|xls|xlsx|csv|txt|zip|rar|ppt|pptx';

        // Max file size: 10MB
        $max_size = 10 * 1024; // in KB for CI upload

        $CI = &get_instance();
        $CI->load->library('upload');

        $config = [
            'upload_path'   => $upload_dir,
            'allowed_types' => $allowed_types,
            'max_size'      => $max_size,
            'encrypt_name'  => true,
        ];

        $CI->upload->initialize($config);

        if (!$CI->upload->do_upload($field_name)) {
            return [
                'success' => false,
                'path'    => '',
                'error'   => $CI->upload->display_errors('', ''),
            ];
        }

        $upload_data = $CI->upload->data();
        $relative_path = 'uploads/perfex_form/' . $form_id . '/' . $submission_id . '/' . $upload_data['file_name'];

        return [
            'success' => true,
            'path'    => $relative_path,
            'error'   => '',
        ];
    }

    /**
     * Delete all uploaded files for a form
     */
    private function _delete_form_uploads($form_id)
    {
        $path = FCPATH . 'uploads/perfex_form/' . $form_id;
        if (is_dir($path)) {
            $this->_rrmdir($path);
        }
    }

    /**
     * Delete uploaded files for a specific submission
     */
    private function _delete_submission_uploads($form_id, $submission_id)
    {
        $path = FCPATH . 'uploads/perfex_form/' . $form_id . '/' . $submission_id;
        if (is_dir($path)) {
            $this->_rrmdir($path);
        }
    }

    /**
     * Recursively delete a directory
     */
    private function _rrmdir($dir)
    {
        if (is_dir($dir)) {
            $objects = scandir($dir);
            foreach ($objects as $object) {
                if ($object != '.' && $object != '..') {
                    if (is_dir($dir . '/' . $object)) {
                        $this->_rrmdir($dir . '/' . $object);
                    } else {
                        unlink($dir . '/' . $object);
                    }
                }
            }
            rmdir($dir);
        }
    }

    // ─────────────────────────────────────────────────────
    //  SPAM PROTECTION
    // ─────────────────────────────────────────────────────

    /**
     * Check rate limit for an IP on a form
     *
     * @return bool true if allowed, false if rate limited
     */
    public function check_rate_limit($form_id, $ip_address, $daily_limit)
    {
        if ($daily_limit <= 0) {
            return true; // No limit
        }

        $today = date('Y-m-d 00:00:00');

        $this->db->where('form_id', $form_id);
        $this->db->where('ip_address', $ip_address);
        $this->db->where('submitted_at >=', $today);
        $count = $this->db->count_all_results(db_prefix() . 'pf_rate_limits');

        return $count < $daily_limit;
    }

    /**
     * Record a submission for rate limiting
     */
    public function record_rate_limit($form_id, $ip_address)
    {
        $this->db->insert(db_prefix() . 'pf_rate_limits', [
            'form_id'      => $form_id,
            'ip_address'   => $ip_address,
            'submitted_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Clean up old rate limit records (call periodically)
     */
    public function cleanup_rate_limits()
    {
        $yesterday = date('Y-m-d 00:00:00', strtotime('-1 day'));
        $this->db->where('submitted_at <', $yesterday);
        $this->db->delete(db_prefix() . 'pf_rate_limits');
    }

    /**
     * Verify reCAPTCHA v3 token
     */
    public function verify_recaptcha($token, $secret_key)
    {
        $url = 'https://www.google.com/recaptcha/api/siteverify';
        $data = [
            'secret'   => $secret_key,
            'response' => $token,
            'remoteip' => $this->input->ip_address(),
        ];

        $options = [
            'http' => [
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($data),
            ],
        ];

        $context = stream_context_create($options);
        $result  = @file_get_contents($url, false, $context);

        if ($result === false) {
            return false;
        }

        $response = json_decode($result, true);

        // Score threshold: 0.5 (0.0 = bot, 1.0 = human)
        return isset($response['success'])
            && $response['success'] === true
            && (isset($response['score']) ? $response['score'] >= 0.5 : true);
    }

    // ─────────────────────────────────────────────────────
    //  LEAD CREATION
    // ─────────────────────────────────────────────────────

    /**
     * Auto-create a lead from a form submission
     *
     * @param array $form          Form row
     * @param int   $submission_id Submission ID
     * @param array $entry_map     [field_id => value]
     * @param array $fields        Array of field rows
     * @return int|false           Lead ID or false
     */
    public function create_lead_from_submission($form, $submission_id, $entry_map, $fields)
    {
        $field_map = !empty($form['lead_field_map'])
            ? json_decode($form['lead_field_map'], true)
            : [];

        if (empty($field_map)) {
            return false;
        }

        // Build field ID -> label lookup
        $field_lookup = [];
        foreach ($fields as $f) {
            $field_lookup[$f['id']] = $f;
        }

        // Map form fields to lead data
        $lead_data = [
            'source'      => !empty($form['lead_source']) ? $form['lead_source'] : 0,
            'status'      => !empty($form['lead_status']) ? $form['lead_status'] : 1,
            'assigned'    => !empty($form['lead_assigned']) ? $form['lead_assigned'] : 0,
            'dateadded'   => date('Y-m-d H:i:s'),
            'lastcontact' => null,
            'is_public'   => 1,
        ];

        // Lead field mapping:  lead_field_name => form_field_id
        $lead_fields = [
            'name'        => 'name',
            'email'       => 'email',
            'phonenumber' => 'phone',
            'company'     => 'company',
            'title'       => 'title',
            'address'     => 'address',
            'city'        => 'city',
            'country'     => 'country',
            'website'     => 'website',
            'description' => 'description',
        ];

        foreach ($lead_fields as $db_field => $map_key) {
            if (isset($field_map[$map_key]) && !empty($field_map[$map_key])) {
                $form_field_id = $field_map[$map_key];
                $lead_data[$db_field] = isset($entry_map[$form_field_id]) ? $entry_map[$form_field_id] : '';
            }
        }

        // Ensure we have at least a name or email
        if (empty($lead_data['name']) && empty($lead_data['email'])) {
            // Use submission email/name as fallback
            $submission = $this->get_submission($submission_id);
            if (!empty($submission['submitted_by_name'])) {
                $lead_data['name'] = $submission['submitted_by_name'];
            }
            if (!empty($submission['submitted_by_email'])) {
                $lead_data['email'] = $submission['submitted_by_email'];
            }
        }

        // Append form reference to description
        $desc_append = "\n\n---\n" . _l('pf_lead_created') . "\nForm: " . $form['title'] . "\nSubmission ID: #" . $submission_id;
        $lead_data['description'] = (isset($lead_data['description']) ? $lead_data['description'] : '') . $desc_append;

        // Insert into Perfex leads table
        $this->db->insert(db_prefix() . 'leads', $lead_data);
        $lead_id = $this->db->insert_id();

        if ($lead_id) {
            // Update submission with lead ID
            $this->update_submission($submission_id, ['lead_id' => $lead_id]);

            log_activity('Lead auto-created from form submission [Lead ID: ' . $lead_id . ', Form: ' . $form['title'] . ', Submission: #' . $submission_id . ']');
        }

        return $lead_id ?: false;
    }

    // ─────────────────────────────────────────────────────
    //  CONTACT LINKING
    // ─────────────────────────────────────────────────────

    /**
     * Try to find and link a contact by email
     *
     * @param string $email
     * @return int|null  Contact ID or null
     */
    public function find_contact_by_email($email)
    {
        if (empty($email)) {
            return null;
        }

        $this->db->where('email', $email);
        $this->db->limit(1);
        $contact = $this->db->get(db_prefix() . 'contacts')->row_array();

        return $contact ? (int)$contact['id'] : null;
    }

    /**
     * Find the email field value from entries
     */
    public function find_email_from_entries($fields, $entry_map)
    {
        foreach ($fields as $field) {
            if ($field['field_type'] === 'email' && isset($entry_map[$field['id']])) {
                $email = $entry_map[$field['id']];
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    return $email;
                }
            }
        }
        return null;
    }

    // ─────────────────────────────────────────────────────
    //  WEBHOOKS
    // ─────────────────────────────────────────────────────

    /**
     * Fire a webhook with submission data
     *
     * @param array $form
     * @param int   $submission_id
     * @param array $entry_map     [field_id => value]
     * @param array $fields        Array of field rows
     */
    public function fire_webhook($form, $submission_id, $entry_map, $fields)
    {
        $url = $form['webhook_url'];
        if (empty($url)) {
            return;
        }

        $submission = $this->get_submission($submission_id);

        // Build payload
        $payload = [
            'event'         => 'form.submitted',
            'form_id'       => (int)$form['id'],
            'form_title'    => $form['title'],
            'form_slug'     => $form['slug'],
            'submission_id' => (int)$submission_id,
            'submitted_at'  => $submission['submitted_at'],
            'submitter'     => [
                'name'       => $submission['submitted_by_name'] ?: null,
                'email'      => $submission['submitted_by_email'] ?: null,
                'ip_address' => $submission['ip_address'] ?: null,
                'contact_id' => $submission['contact_id'] ? (int)$submission['contact_id'] : null,
                'lead_id'    => $submission['lead_id'] ? (int)$submission['lead_id'] : null,
            ],
            'fields' => [],
        ];

        // Build field lookup
        $field_lookup = [];
        foreach ($fields as $f) {
            $field_lookup[$f['id']] = $f;
        }

        foreach ($entry_map as $field_id => $value) {
            $field_info = isset($field_lookup[$field_id]) ? $field_lookup[$field_id] : null;
            $payload['fields'][] = [
                'field_id'   => (int)$field_id,
                'label'      => $field_info ? $field_info['label'] : 'Field ' . $field_id,
                'type'       => $field_info ? $field_info['field_type'] : 'text',
                'value'      => $value,
            ];
        }

        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        // Build headers
        $headers = [
            'Content-Type: application/json',
            'User-Agent: PerfexFormBuilder/1.0',
            'X-PF-Event: form.submitted',
            'X-PF-Form-ID: ' . $form['id'],
        ];

        // HMAC signature if secret is configured
        if (!empty($form['webhook_secret'])) {
            $signature = hash_hmac('sha256', $json, $form['webhook_secret']);
            $headers[] = 'X-PF-Signature: sha256=' . $signature;
        }

        // Send via cURL
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $json,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        // Log webhook result
        if ($http_code >= 200 && $http_code < 300) {
            log_activity('Webhook sent successfully [Form: ' . $form['title'] . ', URL: ' . $url . ', HTTP ' . $http_code . ']');
        } else {
            log_activity('Webhook failed [Form: ' . $form['title'] . ', URL: ' . $url . ', HTTP ' . $http_code . ', Error: ' . $error . ']');
        }
    }

    // ─────────────────────────────────────────────────────
    //  EXPORT
    // ─────────────────────────────────────────────────────

    /**
     * Get all submission data for export (flat format)
     */
    public function get_export_data($form_id)
    {
        $fields      = $this->get_fields($form_id);
        $submissions = $this->get_submissions($form_id);

        $rows = [];
        foreach ($submissions as $submission) {
            $entries = $this->get_entries($submission['id']);
            $row = [
                'Submission ID'  => $submission['id'],
                'Submitted At'   => $submission['submitted_at'],
                'Name'           => $submission['submitted_by_name'] ?: '',
                'Email'          => $submission['submitted_by_email'] ?: '',
                'IP Address'     => $submission['ip_address'] ?: '',
                'Status'         => $submission['status'],
                'Contact ID'     => $submission['contact_id'] ?: '',
                'Lead ID'        => $submission['lead_id'] ?: '',
            ];

            // Map each field to its value
            $entry_map = [];
            foreach ($entries as $entry) {
                $entry_map[$entry['field_id']] = $entry['value'];
            }

            foreach ($fields as $field) {
                $label = $field['label'] ?: ('Field ' . $field['id']);
                $row[$label] = isset($entry_map[$field['id']]) ? $entry_map[$field['id']] : '';
            }

            $rows[] = $row;
        }

        return $rows;
    }

    // ─────────────────────────────────────────────────────
    //  HELPERS — Lead/Contact Sources & Statuses
    // ─────────────────────────────────────────────────────

    /**
     * Get lead sources for dropdown
     */
    public function get_lead_sources()
    {
        return $this->db->get(db_prefix() . 'leads_sources')->result_array();
    }

    /**
     * Get lead statuses for dropdown
     */
    public function get_lead_statuses()
    {
        $this->db->order_by('statusorder', 'ASC');
        return $this->db->get(db_prefix() . 'leads_status')->result_array();
    }

    /**
     * Get staff members for assignment dropdown
     */
    public function get_staff_members()
    {
        $this->db->where('active', 1);
        $this->db->order_by('firstname', 'ASC');
        return $this->db->get(db_prefix() . 'staff')->result_array();
    }
}

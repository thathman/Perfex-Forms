<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Perfex Form Builder — Admin Controller
 *
 * Handles all admin-area operations: form CRUD, builder, submissions, export.
 */
class Perfex_form extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('perfex_form/perfex_form_model', 'pf_model');
    }

    /**
     * List all forms
     */
    public function index()
    {
        if (!staff_can('view', 'perfex-form-builder')) {
            access_denied('perfex-form-builder');
        }

        $data['title']  = _l('pf_forms');
        $data['forms']  = $this->pf_model->get_forms();

        // Add submission counts
        foreach ($data['forms'] as &$form) {
            $form['submission_count']     = $this->pf_model->count_submissions($form['id']);
            $form['new_submission_count'] = $this->pf_model->count_submissions($form['id'], 'new');
        }

        $this->load->view('forms_list', $data);
    }

    /**
     * Create a new form (shows create form or handles POST)
     */
    public function create()
    {
        if (!staff_can('create', 'perfex-form-builder')) {
            access_denied('perfex-form-builder');
        }

        if ($this->input->post()) {
            $post_data = [
                'title'       => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'render_mode' => $this->input->post('render_mode') ?: 'classic',
            ];

            $form_id = $this->pf_model->create_form($post_data);

            if ($form_id) {
                set_alert('success', _l('pf_form_created_success'));
                redirect(admin_url('perfex_form/builder/' . $form_id));
            }
        }

        $data['title'] = _l('pf_new_form');
        $this->load->view('form_create', $data);
    }

    /**
     * Form builder — drag-and-drop interface
     */
    public function builder($form_id = 0)
    {
        if (!staff_can('edit', 'perfex-form-builder')) {
            access_denied('perfex-form-builder');
        }

        $form = $this->pf_model->get_form($form_id);
        if (!$form) {
            show_404();
        }

        $data['title']          = _l('pf_builder') . ' - ' . $form['title'];
        $data['form']           = $form;
        $data['fields']         = $this->pf_model->get_fields($form_id);
        $data['lead_sources']   = $this->pf_model->get_lead_sources();
        $data['lead_statuses']  = $this->pf_model->get_lead_statuses();
        $data['staff_members']  = $this->pf_model->get_staff_members();

        $this->load->view('form_builder', $data);
    }

    /**
     * AJAX: Save fields for a form
     */
    public function save_fields($form_id = 0)
    {
        if (!staff_can('edit', 'perfex-form-builder')) {
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }

        $form = $this->pf_model->get_form($form_id);
        if (!$form) {
            echo json_encode(['success' => false, 'message' => 'Form not found']);
            return;
        }

        $fields_json = $this->input->post('fields');
        $fields = json_decode($fields_json, true);

        if ($fields === null && json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode(['success' => false, 'message' => 'Invalid JSON']);
            return;
        }

        $this->pf_model->save_fields($form_id, $fields ?: []);

        echo json_encode(['success' => true, 'message' => _l('pf_form_saved')]);
    }

    /**
     * AJAX: Save form settings (title, description, notifications, webhooks, leads, contacts, spam)
     */
    public function save_settings($form_id = 0)
    {
        if (!staff_can('edit', 'perfex-form-builder')) {
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }

        $form = $this->pf_model->get_form($form_id);
        if (!$form) {
            echo json_encode(['success' => false, 'message' => 'Form not found']);
            return;
        }

        // All saveable fields — each is only set if posted
        $text_fields = [
            'title', 'description', 'render_mode', 'thankyou_message',
            'redirect_url', 'notify_emails', 'settings',
            'webhook_url', 'webhook_secret',
            'lead_field_map', 'contact_field_map',
            'recaptcha_site_key', 'recaptcha_secret_key',
        ];

        $int_fields = [
            'require_login', 'auto_create_lead', 'attach_to_contact',
            'spam_honeypot', 'spam_time_check', 'spam_daily_limit',
            'recaptcha_enabled',
            'lead_source', 'lead_status', 'lead_assigned',
        ];

        $nullable_int_fields = ['limit_responses'];

        $update = [];

        foreach ($text_fields as $field) {
            if ($this->input->post($field) !== null) {
                $update[$field] = $this->input->post($field);
            }
        }

        foreach ($int_fields as $field) {
            if ($this->input->post($field) !== null) {
                $update[$field] = (int)$this->input->post($field);
            }
        }

        foreach ($nullable_int_fields as $field) {
            if ($this->input->post($field) !== null) {
                $val = $this->input->post($field);
                $update[$field] = ($val !== '' && $val !== null) ? (int)$val : null;
            }
        }

        if (!empty($update)) {
            $this->pf_model->update_form($form_id, $update);
        }

        echo json_encode(['success' => true, 'message' => _l('pf_form_updated')]);
    }

    /**
     * Update form status
     */
    public function update_status($form_id = 0)
    {
        if (!staff_can('edit', 'perfex-form-builder')) {
            access_denied('perfex-form-builder');
        }

        $status = $this->input->post('status');
        if (!in_array($status, ['draft', 'active', 'closed'])) {
            set_alert('danger', 'Invalid status.');
            redirect(admin_url('perfex_form'));
        }

        $this->pf_model->update_form($form_id, ['status' => $status]);
        set_alert('success', _l('pf_form_updated'));

        if ((int)$this->input->post('return_to_builder') === 1) {
            redirect(admin_url('perfex_form/builder/' . $form_id));
        }

        redirect(admin_url('perfex_form'));
    }

    /**
     * Delete a form
     */
    public function delete($form_id = 0)
    {
        if (!staff_can('delete', 'perfex-form-builder')) {
            access_denied('perfex-form-builder');
        }

        if ($this->pf_model->delete_form($form_id)) {
            set_alert('success', _l('pf_form_deleted'));
        }
        redirect(admin_url('perfex_form'));
    }

    /**
     * Duplicate a form
     */
    public function duplicate($form_id = 0)
    {
        if (!staff_can('create', 'perfex-form-builder')) {
            access_denied('perfex-form-builder');
        }

        $new_id = $this->pf_model->duplicate_form($form_id);
        if ($new_id) {
            set_alert('success', _l('pf_form_duplicated'));
            redirect(admin_url('perfex_form/builder/' . $new_id));
        }
        redirect(admin_url('perfex_form'));
    }

    /**
     * List submissions for a form
     */
    public function submissions($form_id = 0)
    {
        if (!staff_can('view_submissions', 'perfex-form-builder')) {
            access_denied('perfex-form-builder');
        }

        $form = $this->pf_model->get_form($form_id);
        if (!$form) {
            show_404();
        }

        $data['title']       = _l('pf_submissions') . ' - ' . $form['title'];
        $data['form']        = $form;
        $data['fields']      = $this->pf_model->get_fields($form_id);
        $data['submissions'] = $this->pf_model->get_submissions($form_id);

        // Attach entries to each submission
        foreach ($data['submissions'] as &$sub) {
            $sub['entries'] = $this->pf_model->get_entries($sub['id']);
        }

        $this->load->view('submissions_list', $data);
    }

    /**
     * View a single submission
     */
    public function submission_detail($submission_id = 0)
    {
        if (!staff_can('view_submissions', 'perfex-form-builder')) {
            access_denied('perfex-form-builder');
        }

        $submission = $this->pf_model->get_submission($submission_id);
        if (!$submission) {
            show_404();
        }

        $form = $this->pf_model->get_form($submission['form_id']);

        // Mark as read
        if ($submission['status'] === 'new') {
            $this->pf_model->mark_submission_read($submission_id);
            $submission['status'] = 'read';
        }

        $data['title']      = _l('pf_submission_detail');
        $data['form']       = $form;
        $data['submission'] = $submission;
        $data['entries']    = $this->pf_model->get_entries($submission_id);
        $data['fields']     = $this->pf_model->get_fields($submission['form_id']);

        $this->load->view('submission_detail', $data);
    }

    /**
     * Delete a submission
     */
    public function delete_submission($submission_id = 0)
    {
        if (!staff_can('delete', 'perfex-form-builder')) {
            access_denied('perfex-form-builder');
        }

        $submission = $this->pf_model->get_submission($submission_id);
        if (!$submission) {
            show_404();
        }

        $form_id = $submission['form_id'];
        $this->pf_model->delete_submission($submission_id);
        set_alert('success', _l('pf_delete_submission'));
        redirect(admin_url('perfex_form/submissions/' . $form_id));
    }

    /**
     * Export submissions to CSV
     */
    public function export_csv($form_id = 0)
    {
        if (!staff_can('view_submissions', 'perfex-form-builder')) {
            access_denied('perfex-form-builder');
        }

        $form = $this->pf_model->get_form($form_id);
        if (!$form) {
            show_404();
        }

        $rows = $this->pf_model->get_export_data($form_id);

        // Generate CSV
        $filename = 'form_submissions_' . $form['slug'] . '_' . date('Y-m-d') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // BOM for Excel UTF-8 compatibility
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        if (!empty($rows)) {
            // Header row
            fputcsv($output, array_keys($rows[0]));

            // Data rows
            foreach ($rows as $row) {
                fputcsv($output, $row);
            }
        }

        fclose($output);
        exit;
    }

    /**
     * Export single submission to CSV
     */
    public function download_submission($submission_id = 0)
    {
        if (!staff_can('view_submissions', 'perfex-form-builder')) {
            access_denied('perfex-form-builder');
        }

        $submission = $this->pf_model->get_submission($submission_id);
        if (!$submission) {
            show_404();
        }

        $form = $this->pf_model->get_form($submission['form_id']);
        if (!$form) {
            show_404();
        }

        $entries = $this->pf_model->get_entries($submission_id);
        $fields  = $this->pf_model->get_fields($submission['form_id']);

        $field_map = [];
        foreach ($fields as $f) {
            $field_map[$f['id']] = $f;
        }

        $filename = 'submission_' . (int)$submission_id . '_' . $form['slug'] . '_' . date('Y-m-d') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Meta
        fputcsv($output, ['Submission ID', $submission['id']]);
        fputcsv($output, ['Form Title', $form['title']]);
        fputcsv($output, ['Submitted At', $submission['submitted_at']]);
        fputcsv($output, ['Submitted By Name', $submission['submitted_by_name'] ?: '']);
        fputcsv($output, ['Submitted By Email', $submission['submitted_by_email'] ?: '']);
        fputcsv($output, ['IP Address', $submission['ip_address'] ?: '']);
        fputcsv($output, ['Status', $submission['status'] ?: '']);
        fputcsv($output, []);

        // Responses
        fputcsv($output, ['Field Label', 'Field Type', 'Value']);
        foreach ($entries as $entry) {
            $field_info = isset($field_map[$entry['field_id']]) ? $field_map[$entry['field_id']] : null;
            $field_type = $field_info ? $field_info['field_type'] : '';
            $label = $entry['field_label'] ?: ($field_info ? $field_info['label'] : 'Field #' . $entry['field_id']);
            $value = $entry['value'];

            if (in_array($field_type, ['checkbox', 'multi_select'], true)) {
                $decoded = json_decode($value, true);
                if (is_array($decoded)) {
                    $value = implode(', ', $decoded);
                }
            }

            fputcsv($output, [$label, $field_type, $value]);
        }

        fclose($output);
        exit;
    }

    /**
     * AJAX: Get form fields (for builder reload)
     */
    public function get_fields($form_id = 0)
    {
        if (!staff_can('view', 'perfex-form-builder')) {
            echo json_encode(['success' => false]);
            return;
        }

        $fields = $this->pf_model->get_fields($form_id);

        // Decode JSON fields for JS consumption
        foreach ($fields as &$field) {
            $field['options']          = $field['options'] ? json_decode($field['options'], true) : [];
            $field['validation_rules'] = $field['validation_rules'] ? json_decode($field['validation_rules'], true) : [];
            $field['settings']         = $field['settings'] ? json_decode($field['settings'], true) : [];
        }

        echo json_encode(['success' => true, 'fields' => $fields]);
    }
}

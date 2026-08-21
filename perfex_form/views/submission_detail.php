<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">

                <div class="tw-mb-4">
                    <a href="<?php echo admin_url('perfex_form/submissions/' . $form['id']); ?>" class="btn btn-default btn-sm">
                        <i class="fa fa-arrow-left tw-mr-1"></i> <?php echo _l('pf_back_to_submissions'); ?>
                    </a>
                    <a href="<?php echo admin_url('perfex_form/download_submission/' . $submission['id']); ?>" class="btn btn-default btn-sm tw-ml-1">
                        <i class="fa fa-download tw-mr-1"></i> <?php echo _l('pf_download_submission'); ?>
                    </a>
                </div>

                <div class="panel_s">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <i class="fa fa-file-text-o tw-mr-1"></i>
                            <?php echo _l('pf_submission_detail'); ?> #<?php echo $submission['id']; ?>
                        </h4>
                        <div class="pull-right">
                            <?php if (staff_can('delete', 'perfex-form-builder')): ?>
                            <a href="<?php echo admin_url('perfex_form/delete_submission/' . $submission['id']); ?>" class="btn btn-danger btn-xs _delete">
                                <i class="fa fa-trash tw-mr-1"></i> <?php echo _l('pf_delete_submission'); ?>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="panel-body">

                        <!-- Submission meta -->
                        <div class="row tw-mb-4">
                            <div class="col-sm-3">
                                <p class="tw-text-xs text-muted tw-mb-0"><?php echo _l('pf_submission_date'); ?></p>
                                <p class="tw-font-medium"><?php echo _dt($submission['submitted_at']); ?></p>
                            </div>
                            <div class="col-sm-3">
                                <p class="tw-text-xs text-muted tw-mb-0"><?php echo _l('pf_submission_by'); ?></p>
                                <p class="tw-font-medium">
                                    <?php if (!empty($submission['submitted_by_name'])): ?>
                                        <?php echo htmlspecialchars($submission['submitted_by_name']); ?>
                                        <?php if (!empty($submission['submitted_by_email'])): ?>
                                            <br><small><?php echo htmlspecialchars($submission['submitted_by_email']); ?></small>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted"><?php echo _l('pf_anonymous'); ?></span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="col-sm-3">
                                <p class="tw-text-xs text-muted tw-mb-0"><?php echo _l('pf_submission_ip'); ?></p>
                                <p class="tw-font-medium"><?php echo htmlspecialchars($submission['ip_address'] ?: '—'); ?></p>
                            </div>
                            <div class="col-sm-3">
                                <p class="tw-text-xs text-muted tw-mb-0"><?php echo _l('pf_submission_status'); ?></p>
                                <p class="tw-font-medium">
                                    <?php
                                    $status_label = $submission['status'];
                                    $status_class = 'default';
                                    if ($status_label === 'new') $status_class = 'info';
                                    if ($status_label === 'read') $status_class = 'success';
                                    ?>
                                    <span class="label label-<?php echo $status_class; ?>"><?php echo ucfirst($status_label); ?></span>
                                </p>
                            </div>
                        </div>

                        <!-- CRM Links: Contact & Lead -->
                        <?php if (!empty($submission['contact_id']) || !empty($submission['lead_id'])): ?>
                        <div class="row tw-mb-4">
                            <?php if (!empty($submission['contact_id'])): ?>
                            <div class="col-sm-6">
                                <div class="alert alert-success" style="margin-bottom:0;">
                                    <i class="fa fa-address-book tw-mr-1"></i>
                                    <strong><?php echo _l('pf_contact_linked'); ?>:</strong>
                                    <a href="<?php echo admin_url('clients/client/' . $submission['contact_id']); ?>" class="alert-link">
                                        <?php echo _l('pf_view_contact'); ?> #<?php echo $submission['contact_id']; ?>
                                    </a>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($submission['lead_id'])): ?>
                            <div class="col-sm-6">
                                <div class="alert alert-info" style="margin-bottom:0;">
                                    <i class="fa fa-user-plus tw-mr-1"></i>
                                    <strong><?php echo _l('pf_lead_linked'); ?>:</strong>
                                    <a href="<?php echo admin_url('leads/index/' . $submission['lead_id']); ?>" class="alert-link">
                                        <?php echo _l('pf_view_lead'); ?> #<?php echo $submission['lead_id']; ?>
                                    </a>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                        <hr>

                        <!-- Entries (Q&A pairs) -->
                        <?php
                        // Build a field map for type lookups
                        $field_map = [];
                        foreach ($fields as $f) {
                            $field_map[$f['id']] = $f;
                        }
                        ?>

                        <?php if (empty($entries)): ?>
                            <p class="text-muted text-center tw-py-6">No entries recorded.</p>
                        <?php else: ?>
                            <?php foreach ($entries as $entry): ?>
                                <?php
                                $field_info = isset($field_map[$entry['field_id']]) ? $field_map[$entry['field_id']] : null;
                                $field_type = $field_info ? $field_info['field_type'] : 'text';
                                $label = $entry['field_label'] ?: ($field_info ? $field_info['label'] : 'Field #' . $entry['field_id']);
                                $value = $entry['value'];
                                ?>
                                <div class="pf-entry-row">
                                    <div class="pf-entry-label">
                                        <?php echo htmlspecialchars($label); ?>
                                        <?php if ($field_info && $field_info['is_required']): ?>
                                            <span class="text-danger">*</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="pf-entry-value">
                                        <?php if ($field_type === 'rating'): ?>
                                            <span class="pf-stars-display">
                                                <?php
                                                $rating = intval($value);
                                                for ($i = 1; $i <= 5; $i++) {
                                                    echo $i <= $rating ? '★' : '☆';
                                                }
                                                ?>
                                            </span>
                                        <?php elseif ($field_type === 'file_upload' && !empty($value)): ?>
                                            <a href="<?php echo base_url($value); ?>" target="_blank" class="btn btn-default btn-xs">
                                                <i class="fa fa-download tw-mr-1"></i> Download File
                                            </a>
                                            <small class="text-muted tw-ml-2"><?php echo basename($value); ?></small>
                                        <?php elseif ($field_type === 'checkbox' || $field_type === 'multi_select'): ?>
                                            <?php
                                            $vals = json_decode($value, true);
                                            if (is_array($vals)) {
                                                foreach ($vals as $v) {
                                                    echo '<span class="label label-default tw-mr-1 tw-mb-1">' . htmlspecialchars($v) . '</span>';
                                                }
                                            } else {
                                                echo htmlspecialchars($value);
                                            }
                                            ?>
                                        <?php elseif ($field_type === 'textarea'): ?>
                                            <div class="pf-entry-text"><?php echo nl2br(htmlspecialchars($value)); ?></div>
                                        <?php else: ?>
                                            <?php echo htmlspecialchars($value ?: '—'); ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>

<style>
.pf-entry-row {
    padding: 14px 0;
    border-bottom: 1px solid #f0f0f0;
}
.pf-entry-row:last-child {
    border-bottom: none;
}
.pf-entry-label {
    font-size: 12px;
    font-weight: 600;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    margin-bottom: 4px;
}
.pf-entry-value {
    font-size: 15px;
    color: #333;
    line-height: 1.5;
}
.pf-entry-text {
    background: #fafafa;
    padding: 10px 14px;
    border-radius: 6px;
    border: 1px solid #eee;
}
.pf-stars-display {
    color: #ffb800;
    font-size: 20px;
    letter-spacing: 2px;
}
</style>
</body>
</html>

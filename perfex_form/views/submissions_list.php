<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">

                <div class="tw-mb-4">
                    <a href="<?php echo admin_url('perfex_form'); ?>" class="btn btn-default btn-sm">
                        <i class="fa fa-arrow-left tw-mr-1"></i> <?php echo _l('pf_back_to_forms'); ?>
                    </a>
                    <a href="<?php echo admin_url('perfex_form/builder/' . $form['id']); ?>" class="btn btn-default btn-sm tw-ml-1">
                        <i class="fa fa-pencil tw-mr-1"></i> <?php echo _l('pf_builder'); ?>
                    </a>
                </div>

                <!-- Stats Cards -->
                <div class="row tw-mb-4">
                    <div class="col-md-3 col-sm-6">
                        <div class="panel_s">
                            <div class="panel-body text-center">
                                <h3 class="tw-font-bold tw-text-2xl tw-mb-1"><?php echo count($submissions); ?></h3>
                                <p class="text-muted tw-text-sm tw-m-0"><?php echo _l('pf_total_submissions'); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="panel_s">
                            <div class="panel-body text-center">
                                <?php $new_count = count(array_filter($submissions, function($s){ return $s['status'] === 'new'; })); ?>
                                <h3 class="tw-font-bold tw-text-2xl tw-mb-1 <?php echo $new_count > 0 ? 'text-warning' : ''; ?>"><?php echo $new_count; ?></h3>
                                <p class="text-muted tw-text-sm tw-m-0"><?php echo _l('pf_new_submissions'); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="panel_s">
                            <div class="panel-body text-center">
                                <?php
                                $status_class = 'default';
                                if ($form['status'] === 'active') $status_class = 'success';
                                if ($form['status'] === 'closed') $status_class = 'danger';
                                ?>
                                <h3 class="tw-mb-1"><span class="label label-<?php echo $status_class; ?>"><?php echo _l('pf_status_' . $form['status']); ?></span></h3>
                                <p class="text-muted tw-text-sm tw-m-0"><?php echo _l('pf_form_status'); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="panel_s">
                            <div class="panel-body text-center">
                                <a href="<?php echo admin_url('perfex_form/export_csv/' . $form['id']); ?>" class="btn btn-default btn-sm">
                                    <i class="fa fa-download tw-mr-1"></i> <?php echo _l('pf_export_csv'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="panel_s">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <i class="fa fa-inbox tw-mr-1"></i>
                            <?php echo _l('pf_submissions'); ?> — <?php echo htmlspecialchars($form['title']); ?>
                        </h4>
                    </div>
                    <div class="panel-body">
                        <?php if (empty($submissions)): ?>
                            <div class="text-center tw-py-12">
                                <i class="fa fa-inbox fa-3x tw-text-neutral-300 tw-mb-3"></i>
                                <p class="tw-text-neutral-500"><?php echo _l('pf_no_submissions'); ?></p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped dt-table" data-order='[[0, "desc"]]'>
                                    <thead>
                                        <tr>
                                            <th width="40">#</th>
                                            <th><?php echo _l('pf_submission_date'); ?></th>
                                            <th><?php echo _l('pf_submission_by'); ?></th>
                                            <?php
                                            // Show first 3 field columns
                                            $preview_fields = array_slice($fields, 0, 3);
                                            foreach ($preview_fields as $pf): ?>
                                                <th><?php echo htmlspecialchars(mb_substr($pf['label'], 0, 30)); ?></th>
                                            <?php endforeach; ?>
                                            <th><?php echo _l('pf_submission_status'); ?></th>
                                            <th><?php echo _l('pf_form_actions'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($submissions as $sub): ?>
                                        <tr class="<?php echo $sub['status'] === 'new' ? 'font-bold' : ''; ?>">
                                            <td><?php echo $sub['id']; ?></td>
                                            <td data-order="<?php echo $sub['submitted_at']; ?>">
                                                <?php echo _dt($sub['submitted_at']); ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($sub['submitted_by_name'])): ?>
                                                    <?php echo htmlspecialchars($sub['submitted_by_name']); ?>
                                                    <?php if (!empty($sub['submitted_by_email'])): ?>
                                                        <br><small class="text-muted"><?php echo htmlspecialchars($sub['submitted_by_email']); ?></small>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="text-muted"><?php echo _l('pf_anonymous'); ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <?php
                                            // Build entry map
                                            $entry_map = [];
                                            foreach ($sub['entries'] as $e) {
                                                $entry_map[$e['field_id']] = $e['value'];
                                            }
                                            foreach ($preview_fields as $pf): ?>
                                                <td>
                                                    <?php
                                                    $val = isset($entry_map[$pf['id']]) ? $entry_map[$pf['id']] : '';
                                                    echo htmlspecialchars(mb_substr($val, 0, 50));
                                                    if (mb_strlen($val) > 50) echo '...';
                                                    ?>
                                                </td>
                                            <?php endforeach; ?>
                                            <td>
                                                <?php
                                                $s_class = 'default';
                                                if ($sub['status'] === 'new') $s_class = 'warning';
                                                if ($sub['status'] === 'read') $s_class = 'info';
                                                ?>
                                                <span class="label label-<?php echo $s_class; ?>">
                                                    <?php echo _l('pf_submission_' . $sub['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="<?php echo admin_url('perfex_form/submission_detail/' . $sub['id']); ?>" class="btn btn-default btn-xs">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="<?php echo admin_url('perfex_form/download_submission/' . $sub['id']); ?>" class="btn btn-default btn-xs">
                                                    <i class="fa fa-download"></i>
                                                </a>
                                                <?php if (staff_can('delete', 'perfex-form-builder')): ?>
                                                <a href="<?php echo admin_url('perfex_form/delete_submission/' . $sub['id']); ?>" class="btn btn-danger btn-xs _delete">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<style>
.font-bold td { font-weight: 600; }
</style>
</body>
</html>

<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">

                <div class="tw-flex tw-justify-between tw-items-center tw-mb-4">
                    <h4 class="tw-font-semibold tw-text-lg tw-m-0">
                        <i class="fa fa-wpforms tw-mr-1"></i> <?php echo _l('pf_forms'); ?>
                    </h4>
                    <?php if (staff_can('create', 'perfex-form-builder')): ?>
                    <a href="<?php echo admin_url('perfex_form/create'); ?>" class="btn btn-primary">
                        <i class="fa fa-plus tw-mr-1"></i> <?php echo _l('pf_new_form'); ?>
                    </a>
                    <?php endif; ?>
                </div>

                <!-- Status filter tabs -->
                <ul class="nav nav-tabs tw-mb-4" role="tablist">
                    <li role="presentation" class="active">
                        <a href="#all" data-filter="all" role="tab">
                            <?php echo _l('pf_forms'); ?>
                            <span class="badge"><?php echo count($forms); ?></span>
                        </a>
                    </li>
                    <li role="presentation">
                        <a href="#active" data-filter="active" role="tab">
                            <?php echo _l('pf_status_active'); ?>
                            <span class="badge badge-success"><?php echo count(array_filter($forms, function($f){ return $f['status'] === 'active'; })); ?></span>
                        </a>
                    </li>
                    <li role="presentation">
                        <a href="#draft" data-filter="draft" role="tab">
                            <?php echo _l('pf_status_draft'); ?>
                            <span class="badge badge-default"><?php echo count(array_filter($forms, function($f){ return $f['status'] === 'draft'; })); ?></span>
                        </a>
                    </li>
                    <li role="presentation">
                        <a href="#closed" data-filter="closed" role="tab">
                            <?php echo _l('pf_status_closed'); ?>
                            <span class="badge badge-danger"><?php echo count(array_filter($forms, function($f){ return $f['status'] === 'closed'; })); ?></span>
                        </a>
                    </li>
                </ul>

                <div class="panel_s">
                    <div class="panel-body">
                        <?php if (empty($forms)): ?>
                            <div class="text-center tw-py-12">
                                <i class="fa fa-wpforms fa-3x tw-text-neutral-300 tw-mb-3"></i>
                                <p class="tw-text-neutral-500"><?php echo _l('pf_form_no_forms'); ?></p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped dt-table" data-order='[[5, "desc"]]'>
                                    <thead>
                                        <tr>
                                            <th><?php echo _l('pf_form_title'); ?></th>
                                            <th><?php echo _l('pf_form_status'); ?></th>
                                            <th><?php echo _l('pf_form_responses'); ?></th>
                                            <th><?php echo _l('pf_form_share_link'); ?></th>
                                            <th><?php echo _l('pf_render_mode'); ?></th>
                                            <th><?php echo _l('pf_form_created'); ?></th>
                                            <th><?php echo _l('pf_form_actions'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($forms as $form): ?>
                                        <tr data-status="<?php echo $form['status']; ?>">
                                            <td>
                                                <a href="<?php echo admin_url('perfex_form/builder/' . $form['id']); ?>" class="tw-font-medium">
                                                    <?php echo htmlspecialchars($form['title']); ?>
                                                </a>
                                                <?php if (!empty($form['description'])): ?>
                                                    <br><small class="text-muted"><?php echo htmlspecialchars(mb_substr($form['description'], 0, 80)); ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php
                                                $status_class = 'default';
                                                if ($form['status'] === 'active') $status_class = 'success';
                                                if ($form['status'] === 'closed') $status_class = 'danger';
                                                ?>
                                                <span class="label label-<?php echo $status_class; ?>">
                                                    <?php echo _l('pf_status_' . $form['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="<?php echo admin_url('perfex_form/submissions/' . $form['id']); ?>">
                                                    <?php echo $form['submission_count']; ?>
                                                    <?php if ($form['new_submission_count'] > 0): ?>
                                                        <span class="label label-warning tw-ml-1"><?php echo $form['new_submission_count']; ?> <?php echo _l('pf_submission_new'); ?></span>
                                                    <?php endif; ?>
                                                </a>
                                            </td>
                                            <td>
                                                <?php if ($form['status'] === 'active'): ?>
                                                    <?php $public_url = site_url('perfex_form/perfex_form_public/view/' . $form['hash']); ?>
                                                    <div class="input-group input-group-sm" style="max-width: 280px;">
                                                        <input type="text" class="form-control pf-share-url" value="<?php echo $public_url; ?>" readonly>
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default pf-copy-btn" type="button" data-url="<?php echo $public_url; ?>" title="Copy">
                                                                <i class="fa fa-copy"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-muted">—</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($form['render_mode'] === 'conversational'): ?>
                                                    <i class="fa fa-comments-o tw-mr-1"></i> <?php echo _l('pf_render_conversational'); ?>
                                                <?php else: ?>
                                                    <i class="fa fa-list-alt tw-mr-1"></i> <?php echo _l('pf_render_classic'); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td data-order="<?php echo $form['created_at']; ?>">
                                                <?php echo _dt($form['created_at']); ?>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="<?php echo admin_url('perfex_form/builder/' . $form['id']); ?>" class="btn btn-default btn-sm" data-toggle="tooltip" title="<?php echo _l('pf_builder'); ?>">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    <a href="<?php echo admin_url('perfex_form/submissions/' . $form['id']); ?>" class="btn btn-default btn-sm" data-toggle="tooltip" title="<?php echo _l('pf_submissions'); ?>">
                                                        <i class="fa fa-inbox"></i>
                                                    </a>
                                                    <a href="<?php echo admin_url('perfex_form/duplicate/' . $form['id']); ?>" class="btn btn-default btn-sm" data-toggle="tooltip" title="<?php echo _l('pf_duplicate_form'); ?>">
                                                        <i class="fa fa-clone"></i>
                                                    </a>
                                                    <?php if (staff_can('delete', 'perfex-form-builder')): ?>
                                                    <a href="<?php echo admin_url('perfex_form/delete/' . $form['id']); ?>" class="btn btn-danger btn-sm _delete" data-toggle="tooltip" title="<?php echo _l('pf_delete_form'); ?>">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                </div>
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

<script>
$(function(){
    // Status filter tabs
    $('.nav-tabs a[data-filter]').on('click', function(e){
        e.preventDefault();
        $(this).closest('li').addClass('active').siblings().removeClass('active');
        var filter = $(this).data('filter');
        if (filter === 'all') {
            $('tr[data-status]').show();
        } else {
            $('tr[data-status]').hide();
            $('tr[data-status="' + filter + '"]').show();
        }
    });

    // Copy share link
    $(document).on('click', '.pf-copy-btn', function(){
        var url = $(this).data('url');
        navigator.clipboard.writeText(url).then(function(){
            alert_float('success', '<?php echo _l('pf_copied_to_clipboard'); ?>');
        });
    });
});
</script>
</body>
</html>

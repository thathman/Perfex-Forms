<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">

                <div class="tw-mb-4">
                    <a href="<?php echo admin_url('perfex_form'); ?>" class="btn btn-default btn-sm">
                        <i class="fa fa-arrow-left tw-mr-1"></i> <?php echo _l('pf_back_to_forms'); ?>
                    </a>
                </div>

                <div class="panel_s">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <i class="fa fa-plus tw-mr-1"></i> <?php echo _l('pf_new_form'); ?>
                        </h4>
                    </div>
                    <div class="panel-body">
                        <?php echo form_open(admin_url('perfex_form/create'), ['id' => 'pf-create-form']); ?>

                        <div class="form-group">
                            <label for="title" class="control-label">
                                <?php echo _l('pf_form_title'); ?> <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="title" name="title" class="form-control" required
                                   placeholder="e.g. Customer Feedback Survey" autofocus>
                        </div>

                        <div class="form-group">
                            <label for="description" class="control-label">
                                <?php echo _l('pf_form_description'); ?>
                            </label>
                            <textarea id="description" name="description" class="form-control" rows="3"
                                      placeholder="Optional description for your form"></textarea>
                        </div>

                        <div class="form-group">
                            <label class="control-label"><?php echo _l('pf_render_mode'); ?></label>
                            <div class="row tw-mt-2">
                                <div class="col-sm-6">
                                    <label class="pf-mode-card active">
                                        <input type="radio" name="render_mode" value="classic" checked>
                                        <div class="pf-mode-card-body">
                                            <i class="fa fa-list-alt fa-2x tw-mb-2"></i>
                                            <strong><?php echo _l('pf_render_classic'); ?></strong>
                                            <p class="text-muted tw-text-sm tw-mt-1">All questions visible at once, like Google Forms</p>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-sm-6">
                                    <label class="pf-mode-card">
                                        <input type="radio" name="render_mode" value="conversational">
                                        <div class="pf-mode-card-body">
                                            <i class="fa fa-comments-o fa-2x tw-mb-2"></i>
                                            <strong><?php echo _l('pf_render_conversational'); ?></strong>
                                            <p class="text-muted tw-text-sm tw-mt-1">One question at a time, like Typeform</p>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="text-right">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fa fa-arrow-right tw-mr-1"></i> <?php echo _l('pf_builder_title'); ?>
                            </button>
                        </div>

                        <?php echo form_close(); ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>

<style>
.pf-mode-card {
    display: block;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    padding: 0;
    margin: 0;
    cursor: pointer;
    transition: all 0.2s ease;
}
.pf-mode-card:hover {
    border-color: #84c529;
}
.pf-mode-card.active,
.pf-mode-card input:checked ~ .pf-mode-card-body {
    border-color: #84c529;
    background: rgba(132, 197, 41, 0.05);
}
.pf-mode-card input {
    display: none;
}
.pf-mode-card-body {
    padding: 20px;
    text-align: center;
    border-radius: 6px;
}
</style>

<script>
$(function(){
    $('input[name="render_mode"]').on('change', function(){
        $('.pf-mode-card').removeClass('active');
        $(this).closest('.pf-mode-card').addClass('active');
    });
});
</script>
</body>
</html>

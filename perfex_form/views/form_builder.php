<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
$pf_form_settings = !empty($form['settings']) ? json_decode($form['settings'], true) : [];
if (!is_array($pf_form_settings)) {
    $pf_form_settings = [];
}
$pf_default_notify_template = '<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">'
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
?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">

        <!-- Top Toolbar -->
        <div class="pf-builder-toolbar">
            <div class="pf-toolbar-left">
                <a href="<?php echo admin_url('perfex_form'); ?>" class="btn btn-default btn-sm tw-mr-2" data-toggle="tooltip" title="<?php echo _l('pf_back_to_forms'); ?>">
                    <i class="fa fa-arrow-left"></i>
                </a>
                <input type="text" id="pf-form-title" class="pf-inline-title" value="<?php echo htmlspecialchars($form['title']); ?>" placeholder="<?php echo _l('pf_form_title'); ?>">
                <?php
                    $status_class = 'default';
                    if ($form['status'] === 'active') $status_class = 'success';
                    if ($form['status'] === 'closed') $status_class = 'danger';
                ?>
                <span class="label label-<?php echo $status_class; ?> tw-ml-2" id="pf-status-badge">
                    <?php echo _l('pf_status_' . $form['status']); ?>
                </span>
            </div>
            <div class="pf-toolbar-right">
                <div class="btn-group tw-mr-2">
                    <button class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown">
                        <i class="fa fa-power-off tw-mr-1"></i> <?php echo _l('pf_form_status'); ?> <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-right">
                        <li><a href="#" onclick="pfUpdateStatus('draft'); return false;"><i class="fa fa-circle text-muted tw-mr-1"></i> <?php echo _l('pf_status_draft'); ?></a></li>
                        <li><a href="#" onclick="pfUpdateStatus('active'); return false;"><i class="fa fa-circle text-success tw-mr-1"></i> <?php echo _l('pf_status_active'); ?></a></li>
                        <li><a href="#" onclick="pfUpdateStatus('closed'); return false;"><i class="fa fa-circle text-danger tw-mr-1"></i> <?php echo _l('pf_status_closed'); ?></a></li>
                    </ul>
                </div>
                <button class="btn btn-default btn-sm tw-mr-2" id="pf-btn-settings" data-toggle="tooltip" title="<?php echo _l('pf_settings'); ?>">
                    <i class="fa fa-cog"></i>
                </button>
                <button class="btn btn-default btn-sm tw-mr-2" id="pf-btn-preview" data-toggle="tooltip" title="<?php echo _l('pf_preview_form'); ?>">
                    <i class="fa fa-eye"></i>
                </button>
                <?php if ($form['status'] === 'active'): ?>
                <button class="btn btn-default btn-sm tw-mr-2 pf-copy-btn" data-url="<?php echo site_url('perfex_form/perfex_form_public/view/' . $form['hash']); ?>" data-toggle="tooltip" title="<?php echo _l('pf_share_form'); ?>">
                    <i class="fa fa-share-alt"></i>
                </button>
                <?php endif; ?>
                <button class="btn btn-primary btn-sm" id="pf-btn-save">
                    <i class="fa fa-check tw-mr-1"></i> <?php echo _l('pf_save_form'); ?>
                </button>
            </div>
        </div>

        <!-- Builder Layout: 3-column -->
        <div class="pf-builder-container">

            <!-- LEFT: Field Palette -->
            <div class="pf-palette" id="pf-palette">
                <div class="pf-palette-header"><?php echo _l('pf_palette_basic'); ?></div>
                <div class="pf-palette-items">
                    <div class="pf-palette-item" data-type="text"><i class="fa fa-font"></i> <?php echo _l('pf_field_text'); ?></div>
                    <div class="pf-palette-item" data-type="textarea"><i class="fa fa-align-left"></i> <?php echo _l('pf_field_textarea'); ?></div>
                    <div class="pf-palette-item" data-type="email"><i class="fa fa-envelope-o"></i> <?php echo _l('pf_field_email'); ?></div>
                    <div class="pf-palette-item" data-type="number"><i class="fa fa-hashtag"></i> <?php echo _l('pf_field_number'); ?></div>
                    <div class="pf-palette-item" data-type="phone"><i class="fa fa-phone"></i> <?php echo _l('pf_field_phone'); ?></div>
                    <div class="pf-palette-item" data-type="date"><i class="fa fa-calendar"></i> <?php echo _l('pf_field_date'); ?></div>
                    <div class="pf-palette-item" data-type="time"><i class="fa fa-clock-o"></i> <?php echo _l('pf_field_time'); ?></div>
                </div>

                <div class="pf-palette-header"><?php echo _l('pf_palette_choice'); ?></div>
                <div class="pf-palette-items">
                    <div class="pf-palette-item" data-type="select"><i class="fa fa-caret-square-o-down"></i> <?php echo _l('pf_field_select'); ?></div>
                    <div class="pf-palette-item" data-type="multi_select"><i class="fa fa-list-ul"></i> <?php echo _l('pf_field_multi_select'); ?></div>
                    <div class="pf-palette-item" data-type="radio"><i class="fa fa-dot-circle-o"></i> <?php echo _l('pf_field_radio'); ?></div>
                    <div class="pf-palette-item" data-type="checkbox"><i class="fa fa-check-square-o"></i> <?php echo _l('pf_field_checkbox'); ?></div>
                </div>

                <div class="pf-palette-header"><?php echo _l('pf_palette_advanced'); ?></div>
                <div class="pf-palette-items">
                    <div class="pf-palette-item" data-type="file_upload"><i class="fa fa-cloud-upload"></i> <?php echo _l('pf_field_file_upload'); ?></div>
                    <div class="pf-palette-item" data-type="rating"><i class="fa fa-star"></i> <?php echo _l('pf_field_rating'); ?></div>
                    <div class="pf-palette-item" data-type="scale"><i class="fa fa-sliders"></i> <?php echo _l('pf_field_scale'); ?></div>
                </div>

                <div class="pf-palette-header"><?php echo _l('pf_palette_layout'); ?></div>
                <div class="pf-palette-items">
                    <div class="pf-palette-item" data-type="heading"><i class="fa fa-header"></i> <?php echo _l('pf_field_heading'); ?></div>
                    <div class="pf-palette-item" data-type="section_break"><i class="fa fa-minus"></i> <?php echo _l('pf_field_section_break'); ?></div>
                </div>
            </div>

            <!-- CENTER: Form Canvas -->
            <div class="pf-canvas-wrapper">
                <div class="pf-canvas" id="pf-canvas">
                    <div class="pf-canvas-empty" id="pf-canvas-empty" style="<?php echo !empty($fields) ? 'display:none;' : ''; ?>">
                        <i class="fa fa-hand-pointer-o fa-3x tw-mb-3 tw-text-neutral-300"></i>
                        <p class="tw-text-neutral-400"><?php echo _l('pf_no_fields'); ?></p>
                    </div>
                    <div id="pf-fields-list">
                        <!-- Fields will be rendered by JS -->
                    </div>
                </div>
            </div>

            <!-- RIGHT: Properties Panel -->
            <div class="pf-properties" id="pf-properties">
                <div class="pf-properties-empty" id="pf-props-empty">
                    <i class="fa fa-mouse-pointer fa-2x tw-mb-2 tw-text-neutral-300"></i>
                    <p class="tw-text-neutral-400 tw-text-sm">Click a field to edit its properties</p>
                </div>
                <div class="pf-properties-content" id="pf-props-content" style="display:none;">
                    <div class="pf-props-header">
                        <span id="pf-props-type-label" class="tw-font-semibold"></span>
                        <div class="pull-right">
                            <button class="btn btn-xs btn-default" id="pf-btn-duplicate-field" data-toggle="tooltip" title="<?php echo _l('pf_field_duplicate'); ?>"><i class="fa fa-clone"></i></button>
                            <button class="btn btn-xs btn-danger" id="pf-btn-remove-field" data-toggle="tooltip" title="<?php echo _l('pf_field_remove'); ?>"><i class="fa fa-trash"></i></button>
                        </div>
                    </div>
                    <hr class="tw-my-2">

                    <div class="form-group">
                        <label class="control-label tw-text-xs"><?php echo _l('pf_field_label'); ?></label>
                        <input type="text" class="form-control" id="pf-prop-label" placeholder="Your question">
                    </div>

                    <div class="form-group">
                        <label class="control-label tw-text-xs"><?php echo _l('pf_field_description'); ?></label>
                        <input type="text" class="form-control" id="pf-prop-description" placeholder="Optional helper text">
                    </div>

                    <div class="form-group" id="pf-prop-placeholder-group">
                        <label class="control-label tw-text-xs"><?php echo _l('pf_field_placeholder'); ?></label>
                        <input type="text" class="form-control" id="pf-prop-placeholder" placeholder="Placeholder text">
                    </div>

                    <div class="form-group">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" id="pf-prop-required"> <?php echo _l('pf_field_required'); ?>
                            </label>
                        </div>
                    </div>

                    <!-- Options editor (for select, radio, checkbox) -->
                    <div class="form-group" id="pf-prop-options-group" style="display:none;">
                        <label class="control-label tw-text-xs"><?php echo _l('pf_field_options'); ?></label>
                        <div id="pf-options-list"></div>
                        <button class="btn btn-default btn-xs tw-mt-2" id="pf-btn-add-option">
                            <i class="fa fa-plus tw-mr-1"></i> <?php echo _l('pf_field_add_option'); ?>
                        </button>
                    </div>
                </div>
            </div>

        </div>

        <!-- Settings Modal (Tabbed) -->
        <div class="modal fade" id="pf-settings-modal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                        <h4 class="modal-title"><i class="fa fa-cog tw-mr-1"></i> <?php echo _l('pf_settings'); ?></h4>
                    </div>
                    <div class="modal-body" style="padding:0;">
                        <div class="row" style="margin:0;">
                            <!-- Settings Tabs (vertical) -->
                            <div class="col-md-3" style="background:#f9f9f9; border-right:1px solid #eee; padding:20px 0;">
                                <ul class="nav nav-pills nav-stacked pf-settings-tabs" role="tablist">
                                    <li class="active"><a href="#pf-tab-general" data-toggle="tab"><i class="fa fa-sliders tw-mr-1"></i> <?php echo _l('pf_settings_general'); ?></a></li>
                                    <li><a href="#pf-tab-notifications" data-toggle="tab"><i class="fa fa-bell tw-mr-1"></i> <?php echo _l('pf_settings_notifications'); ?></a></li>
                                    <li><a href="#pf-tab-leads" data-toggle="tab"><i class="fa fa-user-plus tw-mr-1"></i> <?php echo _l('pf_settings_leads'); ?></a></li>
                                    <li><a href="#pf-tab-contacts" data-toggle="tab"><i class="fa fa-address-book tw-mr-1"></i> <?php echo _l('pf_settings_contacts'); ?></a></li>
                                    <li><a href="#pf-tab-spam" data-toggle="tab"><i class="fa fa-shield tw-mr-1"></i> <?php echo _l('pf_settings_spam'); ?></a></li>
                                </ul>
                            </div>

                            <!-- Tab Content -->
                            <div class="col-md-9" style="padding:20px 25px;">
                                <div class="tab-content">

                                    <!-- TAB: General -->
                                    <div class="tab-pane active" id="pf-tab-general">
                                        <div class="form-group">
                                            <label class="control-label"><?php echo _l('pf_form_description'); ?></label>
                                            <textarea class="form-control" id="pf-setting-description" rows="3"><?php echo htmlspecialchars($form['description'] ?: ''); ?></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label"><?php echo _l('pf_render_mode'); ?></label>
                                            <select class="form-control" id="pf-setting-render-mode">
                                                <option value="classic" <?php echo $form['render_mode'] === 'classic' ? 'selected' : ''; ?>><?php echo _l('pf_render_classic'); ?></option>
                                                <option value="conversational" <?php echo $form['render_mode'] === 'conversational' ? 'selected' : ''; ?>><?php echo _l('pf_render_conversational'); ?></option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="pf-setting-require-login" <?php echo $form['require_login'] ? 'checked' : ''; ?>>
                                                    <?php echo _l('pf_require_login'); ?>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label"><?php echo _l('pf_limit_responses'); ?></label>
                                            <input type="number" class="form-control" id="pf-setting-limit" min="0" value="<?php echo $form['limit_responses'] ?: ''; ?>" placeholder="<?php echo _l('pf_limit_responses_help'); ?>">
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label"><?php echo _l('pf_thankyou_message'); ?></label>
                                            <textarea class="form-control" id="pf-setting-thankyou" rows="2"><?php echo htmlspecialchars($form['thankyou_message'] ?: ''); ?></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label"><?php echo _l('pf_redirect_url'); ?></label>
                                            <input type="url" class="form-control" id="pf-setting-redirect" value="<?php echo htmlspecialchars($form['redirect_url'] ?: ''); ?>" placeholder="https://">
                                        </div>
                                    </div>

                                    <!-- TAB: Notifications & Webhooks -->
                                    <div class="tab-pane" id="pf-tab-notifications">
                                        <h5 class="tw-font-semibold tw-mb-3"><i class="fa fa-envelope tw-mr-1"></i> Email Notifications</h5>
                                        <div class="form-group">
                                            <label class="control-label"><?php echo _l('pf_notify_emails'); ?></label>
                                            <input type="text" class="form-control" id="pf-setting-notify" value="<?php echo htmlspecialchars($form['notify_emails'] ?: ''); ?>" placeholder="<?php echo _l('pf_notify_emails_help'); ?>">
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label"><?php echo _l('pf_notify_template'); ?></label>
                                            <textarea class="form-control" id="pf-setting-notify-template" rows="8"><?php
                                                echo htmlspecialchars(isset($pf_form_settings['submission_email_template']) && $pf_form_settings['submission_email_template'] !== ''
                                                    ? $pf_form_settings['submission_email_template']
                                                    : $pf_default_notify_template);
                                            ?></textarea>
                                            <p class="help-block"><?php echo _l('pf_notify_template_help'); ?></p>
                                        </div>
                                        <hr>
                                        <h5 class="tw-font-semibold tw-mb-3"><i class="fa fa-plug tw-mr-1"></i> <?php echo _l('pf_settings_webhooks'); ?></h5>
                                        <div class="form-group">
                                            <label class="control-label"><?php echo _l('pf_webhook_url'); ?></label>
                                            <input type="url" class="form-control" id="pf-setting-webhook-url" value="<?php echo htmlspecialchars($form['webhook_url'] ?: ''); ?>" placeholder="https://hooks.example.com/form-submit">
                                            <p class="help-block"><?php echo _l('pf_webhook_url_help'); ?></p>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label"><?php echo _l('pf_webhook_secret'); ?></label>
                                            <input type="text" class="form-control" id="pf-setting-webhook-secret" value="<?php echo htmlspecialchars($form['webhook_secret'] ?: ''); ?>" placeholder="Optional secret key">
                                            <p class="help-block"><?php echo _l('pf_webhook_secret_help'); ?></p>
                                        </div>
                                    </div>

                                    <!-- TAB: Lead Creation -->
                                    <div class="tab-pane" id="pf-tab-leads">
                                        <div class="form-group">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="pf-setting-auto-create-lead" <?php echo $form['auto_create_lead'] ? 'checked' : ''; ?>>
                                                    <strong><?php echo _l('pf_auto_create_lead'); ?></strong>
                                                </label>
                                            </div>
                                            <p class="help-block"><?php echo _l('pf_auto_create_lead_help'); ?></p>
                                        </div>

                                        <div id="pf-lead-settings" style="<?php echo !$form['auto_create_lead'] ? 'display:none;' : ''; ?>">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label"><?php echo _l('pf_lead_source'); ?></label>
                                                        <select class="form-control" id="pf-setting-lead-source">
                                                            <option value="">—</option>
                                                            <?php foreach ($lead_sources as $src): ?>
                                                                <option value="<?php echo $src['id']; ?>" <?php echo $form['lead_source'] == $src['id'] ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($src['name']); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label"><?php echo _l('pf_lead_status'); ?></label>
                                                        <select class="form-control" id="pf-setting-lead-status">
                                                            <option value="">—</option>
                                                            <?php foreach ($lead_statuses as $st): ?>
                                                                <option value="<?php echo $st['id']; ?>" <?php echo $form['lead_status'] == $st['id'] ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($st['name']); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label"><?php echo _l('pf_lead_assigned'); ?></label>
                                                        <select class="form-control" id="pf-setting-lead-assigned">
                                                            <option value="">—</option>
                                                            <?php foreach ($staff_members as $staff): ?>
                                                                <option value="<?php echo $staff['staffid']; ?>" <?php echo $form['lead_assigned'] == $staff['staffid'] ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($staff['firstname'] . ' ' . $staff['lastname']); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <hr>
                                            <h5 class="tw-font-semibold tw-mb-3"><?php echo _l('pf_lead_field_map'); ?></h5>
                                            <p class="text-muted tw-text-sm tw-mb-3">Map your form fields to Perfex CRM lead fields. Only fields with labels are shown.</p>
                                            <?php
                                            $lead_map = $form['lead_field_map'] ? json_decode($form['lead_field_map'], true) : [];
                                            $map_fields = ['name','email','phone','company','title','address','city','country','website','description'];
                                            ?>
                                            <?php foreach ($map_fields as $mf): ?>
                                            <div class="row tw-mb-2">
                                                <div class="col-md-4">
                                                    <label class="control-label tw-text-sm"><?php echo _l('pf_lead_field_' . $mf); ?></label>
                                                </div>
                                                <div class="col-md-8">
                                                    <select class="form-control input-sm pf-lead-map-select" data-map-key="<?php echo $mf; ?>">
                                                        <option value=""><?php echo _l('pf_lead_field_none'); ?></option>
                                                        <?php foreach ($fields as $f): ?>
                                                            <?php if (in_array($f['field_type'], ['heading','section_break'])) continue; ?>
                                                            <option value="<?php echo $f['id']; ?>" <?php echo (isset($lead_map[$mf]) && $lead_map[$mf] == $f['id']) ? 'selected' : ''; ?>>
                                                                <?php echo htmlspecialchars($f['label'] ?: 'Field #' . $f['id']); ?> (<?php echo $f['field_type']; ?>)
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>

                                    <!-- TAB: Contact Linking -->
                                    <div class="tab-pane" id="pf-tab-contacts">
                                        <div class="form-group">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="pf-setting-attach-contact" <?php echo $form['attach_to_contact'] ? 'checked' : ''; ?>>
                                                    <strong><?php echo _l('pf_attach_to_contact'); ?></strong>
                                                </label>
                                            </div>
                                            <p class="help-block"><?php echo _l('pf_attach_to_contact_help'); ?></p>
                                        </div>
                                        <div class="alert alert-info">
                                            <i class="fa fa-info-circle tw-mr-1"></i>
                                            When enabled, the system looks for an <strong>email</strong> field in the form submission and tries to match it to an existing contact in your CRM. If a match is found, the submission is automatically linked to that contact.
                                            <br><br>
                                            If the submitter is logged in as a client, their contact is linked automatically regardless of this setting.
                                        </div>
                                    </div>

                                    <!-- TAB: Spam Protection -->
                                    <div class="tab-pane" id="pf-tab-spam">
                                        <div class="form-group">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="pf-setting-spam-honeypot" <?php echo $form['spam_honeypot'] ? 'checked' : ''; ?>>
                                                    <strong><?php echo _l('pf_spam_honeypot'); ?></strong>
                                                </label>
                                            </div>
                                            <p class="help-block"><?php echo _l('pf_spam_honeypot_help'); ?></p>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label"><?php echo _l('pf_spam_time_check'); ?></label>
                                                    <input type="number" class="form-control" id="pf-setting-spam-time" min="0" value="<?php echo $form['spam_time_check']; ?>" placeholder="3">
                                                    <p class="help-block"><?php echo _l('pf_spam_time_check_help'); ?></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label"><?php echo _l('pf_spam_daily_limit'); ?></label>
                                                    <input type="number" class="form-control" id="pf-setting-spam-daily" min="0" value="<?php echo $form['spam_daily_limit']; ?>" placeholder="0">
                                                    <p class="help-block"><?php echo _l('pf_spam_daily_limit_help'); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="form-group">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="pf-setting-recaptcha-enabled" <?php echo $form['recaptcha_enabled'] ? 'checked' : ''; ?>>
                                                    <strong><?php echo _l('pf_recaptcha_enabled'); ?></strong>
                                                </label>
                                            </div>
                                        </div>
                                        <div id="pf-recaptcha-settings" style="<?php echo !$form['recaptcha_enabled'] ? 'display:none;' : ''; ?>">
                                            <div class="form-group">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" id="pf-setting-recaptcha-use-perfex" <?php echo (!isset($pf_form_settings['use_perfex_recaptcha']) || (int)$pf_form_settings['use_perfex_recaptcha'] === 1) ? 'checked' : ''; ?>>
                                                        <strong><?php echo _l('pf_recaptcha_use_perfex_keys'); ?></strong>
                                                    </label>
                                                </div>
                                                <p class="help-block"><?php echo _l('pf_recaptcha_use_perfex_keys_help'); ?></p>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label"><?php echo _l('pf_recaptcha_site_key'); ?></label>
                                                <input type="text" class="form-control" id="pf-setting-recaptcha-site" value="<?php echo htmlspecialchars($form['recaptcha_site_key'] ?: ''); ?>" placeholder="<?php echo _l('pf_recaptcha_site_key_placeholder'); ?>">
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label"><?php echo _l('pf_recaptcha_secret_key'); ?></label>
                                                <input type="text" class="form-control" id="pf-setting-recaptcha-secret" value="<?php echo htmlspecialchars($form['recaptcha_secret_key'] ?: ''); ?>" placeholder="<?php echo _l('pf_recaptcha_secret_key_placeholder'); ?>">
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="pf-btn-save-settings">
                            <i class="fa fa-check tw-mr-1"></i> Save Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php init_tail(); ?>

<!-- Pass data to JS -->
<script>
var PF = {
    formId: <?php echo $form['id']; ?>,
    formHash: '<?php echo $form['hash']; ?>',
    formStatus: '<?php echo $form['status']; ?>',
    saveFieldsUrl: '<?php echo admin_url('perfex_form/save_fields/' . $form['id']); ?>',
    saveSettingsUrl: '<?php echo admin_url('perfex_form/save_settings/' . $form['id']); ?>',
    getFieldsUrl: '<?php echo admin_url('perfex_form/get_fields/' . $form['id']); ?>',
    previewUrl: '<?php echo site_url('perfex_form/perfex_form_public/view/' . $form['hash']); ?>',
    csrfTokenName: '<?php echo $this->security->get_csrf_token_name(); ?>',
    csrfHash: '<?php echo $this->security->get_csrf_hash(); ?>',
    existingFields: <?php echo json_encode(array_map(function($f){
        $f['options'] = $f['options'] ? json_decode($f['options'], true) : [];
        $f['validation_rules'] = $f['validation_rules'] ? json_decode($f['validation_rules'], true) : [];
        $f['settings'] = $f['settings'] ? json_decode($f['settings'], true) : [];
        return $f;
    }, $fields)); ?>,
    labels: {
        untitled: 'Untitled Question',
        option: 'Option',
        dragHere: '<?php echo _l('pf_drag_field_here'); ?>',
        saved: '<?php echo _l('pf_form_saved'); ?>'
    },
    formSettings: <?php echo json_encode($pf_form_settings); ?>
};
</script>

<script>
// Copy share link
$(document).on('click', '.pf-copy-btn', function(){
    var url = $(this).data('url');
    if (url) {
        navigator.clipboard.writeText(url).then(function(){
            alert_float('success', '<?php echo _l('pf_copied_to_clipboard'); ?>');
        });
    }
});

// Status update
function pfUpdateStatus(status) {
    var form = $('<form>', {
        method: 'POST',
        action: '<?php echo admin_url('perfex_form/update_status/' . $form['id']); ?>'
    });
    form.append($('<input>', {type: 'hidden', name: '<?php echo $this->security->get_csrf_token_name(); ?>', value: '<?php echo $this->security->get_csrf_hash(); ?>'}));
    form.append($('<input>', {type: 'hidden', name: 'status', value: status}));
    form.append($('<input>', {type: 'hidden', name: 'return_to_builder', value: '1'}));
    form.appendTo('body').submit();
}

// Settings modal
$('#pf-btn-settings').on('click', function(){
    $('#pf-settings-modal').modal('show');
});

$('#pf-btn-save-settings').on('click', function(){
    var data = {};
    data[PF.csrfTokenName] = PF.csrfHash;

    // General
    data.title = $('#pf-form-title').val();
    data.description = $('#pf-setting-description').val();
    data.render_mode = $('#pf-setting-render-mode').val();
    data.require_login = $('#pf-setting-require-login').is(':checked') ? 1 : 0;
    data.limit_responses = $('#pf-setting-limit').val();
    data.thankyou_message = $('#pf-setting-thankyou').val();
    data.redirect_url = $('#pf-setting-redirect').val();

    // Notifications
    data.notify_emails = $('#pf-setting-notify').val();
    PF.formSettings.submission_email_template = $('#pf-setting-notify-template').val();
    PF.formSettings.use_perfex_recaptcha = $('#pf-setting-recaptcha-use-perfex').is(':checked') ? 1 : 0;
    data.settings = JSON.stringify(PF.formSettings);

    // Webhooks
    data.webhook_url = $('#pf-setting-webhook-url').val();
    data.webhook_secret = $('#pf-setting-webhook-secret').val();

    // Lead creation
    data.auto_create_lead = $('#pf-setting-auto-create-lead').is(':checked') ? 1 : 0;
    data.lead_source = $('#pf-setting-lead-source').val();
    data.lead_status = $('#pf-setting-lead-status').val();
    data.lead_assigned = $('#pf-setting-lead-assigned').val();

    // Lead field mapping
    var leadMap = {};
    $('.pf-lead-map-select').each(function(){
        var key = $(this).data('map-key');
        var val = $(this).val();
        if (val) leadMap[key] = val;
    });
    data.lead_field_map = JSON.stringify(leadMap);

    // Contact linking
    data.attach_to_contact = $('#pf-setting-attach-contact').is(':checked') ? 1 : 0;

    // Spam protection
    data.spam_honeypot = $('#pf-setting-spam-honeypot').is(':checked') ? 1 : 0;
    data.spam_time_check = $('#pf-setting-spam-time').val() || 0;
    data.spam_daily_limit = $('#pf-setting-spam-daily').val() || 0;

    // reCAPTCHA
    data.recaptcha_enabled = $('#pf-setting-recaptcha-enabled').is(':checked') ? 1 : 0;
    if ($('#pf-setting-recaptcha-use-perfex').is(':checked')) {
        data.recaptcha_site_key = '';
        data.recaptcha_secret_key = '';
    } else {
        data.recaptcha_site_key = $('#pf-setting-recaptcha-site').val();
        data.recaptcha_secret_key = $('#pf-setting-recaptcha-secret').val();
    }

    $.post(PF.saveSettingsUrl, data, function(response){
        var res = (typeof response === 'string') ? JSON.parse(response) : response;
        if (res.success) {
            alert_float('success', res.message);
            $('#pf-settings-modal').modal('hide');
        } else {
            alert_float('danger', res.message || 'Error saving settings');
        }
    });
});

// Toggle lead settings visibility
$('#pf-setting-auto-create-lead').on('change', function(){
    $('#pf-lead-settings').toggle(this.checked);
});

// Toggle reCAPTCHA settings visibility
$('#pf-setting-recaptcha-enabled').on('change', function(){
    $('#pf-recaptcha-settings').toggle(this.checked);
});

$('#pf-setting-recaptcha-use-perfex').on('change', function(){
    var usePerfex = this.checked;
    $('#pf-setting-recaptcha-site').prop('disabled', usePerfex);
    $('#pf-setting-recaptcha-secret').prop('disabled', usePerfex);
});

$('#pf-setting-recaptcha-use-perfex').trigger('change');

// Preview
$('#pf-btn-preview').on('click', function(){
    window.open(PF.previewUrl, '_blank');
});
</script>
</body>
</html>

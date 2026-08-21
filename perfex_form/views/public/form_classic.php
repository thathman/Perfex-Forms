<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($form['title']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo module_dir_url('perfex_form', 'assets/css/public_form.css'); ?>">
    <?php
    $theme_color = '#4f46e5'; // Default indigo
    if (!empty($settings['theme_color'])) {
        $theme_color = $settings['theme_color'];
    }
    $pf_recaptcha_site_key = isset($recaptcha_site_key) ? trim((string)$recaptcha_site_key) : '';
    if ($pf_recaptcha_site_key === '') {
        $pf_recaptcha_site_key = !empty($form['recaptcha_site_key'])
            ? trim((string)$form['recaptcha_site_key'])
            : trim((string)get_option('recaptcha_site_key'));
    }
    ?>
    <style>
        :root {
            --pf-primary: <?php echo $theme_color; ?>;
            --pf-primary-light: <?php echo $theme_color; ?>1a;
        }
    </style>
</head>
<body class="pf-body-classic">

    <div class="pf-form-wrapper">
        <!-- Form Header -->
        <div class="pf-form-header">
            <div class="pf-header-accent"></div>
            <h1 class="pf-form-title"><?php echo htmlspecialchars($form['title']); ?></h1>
            <?php if (!empty($form['description'])): ?>
                <p class="pf-form-desc"><?php echo nl2br(htmlspecialchars($form['description'])); ?></p>
            <?php endif; ?>
            <p class="pf-required-note"><span class="pf-required">*</span> Required</p>
        </div>

        <!-- Errors -->
        <?php if (!empty($errors)): ?>
            <div class="pf-errors">
                <div class="pf-error-icon"><i>⚠</i></div>
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?php echo htmlspecialchars($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <form method="post" action="<?php echo site_url('perfex_form/perfex_form_public/submit/' . $form['hash']); ?>" enctype="multipart/form-data" class="pf-form" id="pf-public-form" novalidate>
            <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

            <!-- Spam Protection: Time check -->
            <input type="hidden" name="_pf_t" value="<?php echo isset($form_time) ? $form_time : time(); ?>">

            <!-- Spam Protection: Honeypot (hidden from humans via CSS) -->
            <?php if ($form['spam_honeypot']): ?>
            <div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">
                <label for="_pf_website_url">Leave this empty</label>
                <input type="text" name="_pf_website_url" id="_pf_website_url" tabindex="-1" autocomplete="off" value="">
            </div>
            <?php endif; ?>

            <?php foreach ($fields as $index => $field):
                $field_name  = 'field_' . $field['id'];
                $old_value   = isset($old_input[$field_name]) ? $old_input[$field_name] : '';
                $is_required = $field['is_required'];
            ?>

                <?php if ($field['field_type'] === 'heading'): ?>
                    <div class="pf-section-heading">
                        <h2><?php echo htmlspecialchars($field['label']); ?></h2>
                        <?php if (!empty($field['description'])): ?>
                            <p><?php echo htmlspecialchars($field['description']); ?></p>
                        <?php endif; ?>
                    </div>

                <?php elseif ($field['field_type'] === 'section_break'): ?>
                    <div class="pf-section-break"><hr></div>

                <?php else: ?>
                    <div class="pf-field-group" id="group-<?php echo $field['id']; ?>">
                        <label class="pf-label" for="<?php echo $field_name; ?>">
                            <?php echo htmlspecialchars($field['label']); ?>
                            <?php if ($is_required): ?><span class="pf-required">*</span><?php endif; ?>
                        </label>
                        <?php if (!empty($field['description'])): ?>
                            <p class="pf-help-text"><?php echo htmlspecialchars($field['description']); ?></p>
                        <?php endif; ?>

                        <?php
                        // Render input based on type
                        switch ($field['field_type']):
                            case 'text':
                            case 'phone':
                        ?>
                                <input type="<?php echo $field['field_type'] === 'phone' ? 'tel' : 'text'; ?>"
                                       name="<?php echo $field_name; ?>"
                                       id="<?php echo $field_name; ?>"
                                       class="pf-input"
                                       placeholder="<?php echo htmlspecialchars($field['placeholder']); ?>"
                                       value="<?php echo htmlspecialchars($old_value); ?>"
                                       <?php echo $is_required ? 'required' : ''; ?>>
                        <?php break; case 'email': ?>
                                <input type="email"
                                       name="<?php echo $field_name; ?>"
                                       id="<?php echo $field_name; ?>"
                                       class="pf-input"
                                       placeholder="<?php echo htmlspecialchars($field['placeholder'] ?: 'you@example.com'); ?>"
                                       value="<?php echo htmlspecialchars($old_value); ?>"
                                       <?php echo $is_required ? 'required' : ''; ?>>
                        <?php break; case 'number': ?>
                                <input type="number"
                                       name="<?php echo $field_name; ?>"
                                       id="<?php echo $field_name; ?>"
                                       class="pf-input"
                                       placeholder="<?php echo htmlspecialchars($field['placeholder']); ?>"
                                       value="<?php echo htmlspecialchars($old_value); ?>"
                                       <?php echo $is_required ? 'required' : ''; ?>>
                        <?php break; case 'textarea': ?>
                                <textarea name="<?php echo $field_name; ?>"
                                          id="<?php echo $field_name; ?>"
                                          class="pf-textarea"
                                          rows="4"
                                          placeholder="<?php echo htmlspecialchars($field['placeholder']); ?>"
                                          <?php echo $is_required ? 'required' : ''; ?>><?php echo htmlspecialchars($old_value); ?></textarea>
                        <?php break; case 'date': ?>
                                <input type="date"
                                       name="<?php echo $field_name; ?>"
                                       id="<?php echo $field_name; ?>"
                                       class="pf-input"
                                       value="<?php echo htmlspecialchars($old_value); ?>"
                                       <?php echo $is_required ? 'required' : ''; ?>>
                        <?php break; case 'time': ?>
                                <input type="time"
                                       name="<?php echo $field_name; ?>"
                                       id="<?php echo $field_name; ?>"
                                       class="pf-input"
                                       value="<?php echo htmlspecialchars($old_value); ?>"
                                       <?php echo $is_required ? 'required' : ''; ?>>
                        <?php break; case 'select': ?>
                                <select name="<?php echo $field_name; ?>"
                                        id="<?php echo $field_name; ?>"
                                        class="pf-select"
                                        <?php echo $is_required ? 'required' : ''; ?>>
                                    <option value=""><?php echo htmlspecialchars($field['placeholder'] ?: 'Select...'); ?></option>
                                    <?php foreach ($field['options'] as $opt): ?>
                                        <option value="<?php echo htmlspecialchars($opt); ?>" <?php echo $old_value === $opt ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($opt); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                        <?php break; case 'multi_select': ?>
                                <select name="<?php echo $field_name; ?>[]"
                                        id="<?php echo $field_name; ?>"
                                        class="pf-select"
                                        multiple
                                        <?php echo $is_required ? 'required' : ''; ?>>
                                    <?php foreach ($field['options'] as $opt): ?>
                                        <option value="<?php echo htmlspecialchars($opt); ?>"
                                            <?php echo (is_array($old_value) && in_array($opt, $old_value)) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($opt); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                        <?php break; case 'radio': ?>
                                <div class="pf-choices">
                                    <?php foreach ($field['options'] as $i => $opt): ?>
                                        <label class="pf-choice-item pf-choice-radio">
                                            <input type="radio"
                                                   name="<?php echo $field_name; ?>"
                                                   value="<?php echo htmlspecialchars($opt); ?>"
                                                   <?php echo $old_value === $opt ? 'checked' : ''; ?>
                                                   <?php echo ($is_required && $i === 0) ? 'required' : ''; ?>>
                                            <span class="pf-choice-indicator"></span>
                                            <span class="pf-choice-text"><?php echo htmlspecialchars($opt); ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                        <?php break; case 'checkbox': ?>
                                <div class="pf-choices">
                                    <?php foreach ($field['options'] as $opt): ?>
                                        <label class="pf-choice-item pf-choice-checkbox">
                                            <input type="checkbox"
                                                   name="<?php echo $field_name; ?>[]"
                                                   value="<?php echo htmlspecialchars($opt); ?>"
                                                   <?php echo (is_array($old_value) && in_array($opt, $old_value)) ? 'checked' : ''; ?>>
                                            <span class="pf-choice-indicator"></span>
                                            <span class="pf-choice-text"><?php echo htmlspecialchars($opt); ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                        <?php break; case 'file_upload': ?>
                                <div class="pf-file-upload">
                                    <input type="file"
                                           name="<?php echo $field_name; ?>"
                                           id="<?php echo $field_name; ?>"
                                           class="pf-file-input"
                                           <?php echo $is_required ? 'required' : ''; ?>>
                                    <label for="<?php echo $field_name; ?>" class="pf-file-label">
                                        <span class="pf-file-icon">📎</span>
                                        <span>Choose a file or drag it here</span>
                                    </label>
                                </div>
                        <?php break; case 'rating': ?>
                                <div class="pf-rating" data-field="<?php echo $field_name; ?>">
                                    <input type="hidden" name="<?php echo $field_name; ?>" id="<?php echo $field_name; ?>" value="<?php echo htmlspecialchars($old_value); ?>">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <span class="pf-star <?php echo (intval($old_value) >= $i) ? 'pf-star-active' : ''; ?>" data-value="<?php echo $i; ?>">★</span>
                                    <?php endfor; ?>
                                </div>
                        <?php break; case 'scale': ?>
                                <div class="pf-scale">
                                    <?php for ($i = 1; $i <= 10; $i++): ?>
                                        <label class="pf-scale-item">
                                            <input type="radio" name="<?php echo $field_name; ?>" value="<?php echo $i; ?>"
                                                   <?php echo $old_value == $i ? 'checked' : ''; ?>
                                                   <?php echo ($is_required && $i === 1) ? 'required' : ''; ?>>
                                            <span class="pf-scale-num"><?php echo $i; ?></span>
                                        </label>
                                    <?php endfor; ?>
                                </div>
                        <?php break; default: ?>
                                <input type="text"
                                       name="<?php echo $field_name; ?>"
                                       class="pf-input"
                                       value="<?php echo htmlspecialchars($old_value); ?>">
                        <?php endswitch; ?>
                    </div>
                <?php endif; ?>

            <?php endforeach; ?>

            <?php if ($form['recaptcha_enabled'] && !empty($pf_recaptcha_site_key)): ?>
            <div class="pf-field-group pf-recaptcha-group">
                <label class="pf-label">Security Check</label>
                <p class="pf-help-text">Please confirm you are not a bot before submitting.</p>
                <div class="g-recaptcha" data-sitekey="<?php echo htmlspecialchars($pf_recaptcha_site_key); ?>"></div>
            </div>
            <?php endif; ?>

            <div class="pf-submit-row">
                <button type="submit" class="pf-btn-submit"><?php echo _l('pf_submit'); ?></button>
            </div>
        </form>

        <div class="pf-footer">
            <small>Powered by Airix Media</small>
        </div>
    </div>

    <script src="<?php echo module_dir_url('perfex_form', 'assets/js/public_form.js'); ?>"></script>

    <?php if ($form['recaptcha_enabled'] && !empty($pf_recaptcha_site_key)): ?>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <?php endif; ?>
</body>
</html>

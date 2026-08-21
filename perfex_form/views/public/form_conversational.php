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
    $theme_color = '#4f46e5';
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
<body class="pf-body-conversational">

    <?php
    // Filter out layout-only fields for step counting
    $input_fields = array_values(array_filter($fields, function($f) {
        return !in_array($f['field_type'], ['heading', 'section_break']);
    }));
    $total_steps = count($input_fields);
    ?>

    <!-- Progress Bar -->
    <div class="pf-conv-progress">
        <div class="pf-conv-progress-bar" id="pf-progress-bar" style="width: 0%"></div>
    </div>

    <form method="post" action="<?php echo site_url('perfex_form/perfex_form_public/submit/' . $form['hash']); ?>" enctype="multipart/form-data" id="pf-conv-form" novalidate>
        <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        <!-- Spam: Time check -->
        <input type="hidden" name="_pf_t" value="<?php echo isset($form_time) ? $form_time : time(); ?>">

        <!-- Spam: Honeypot -->
        <?php if ($form['spam_honeypot']): ?>
        <div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">
            <input type="text" name="_pf_website_url" tabindex="-1" autocomplete="off" value="">
        </div>
        <?php endif; ?>

        <!-- Welcome Slide -->
        <div class="pf-conv-slide pf-conv-active" data-step="welcome">
            <div class="pf-conv-slide-inner">
                <h1 class="pf-conv-title"><?php echo htmlspecialchars($form['title']); ?></h1>
                <?php if (!empty($form['description'])): ?>
                    <p class="pf-conv-desc"><?php echo nl2br(htmlspecialchars($form['description'])); ?></p>
                <?php endif; ?>
                <button type="button" class="pf-conv-btn pf-conv-start" onclick="pfConvNext()">
                    Start <span class="pf-conv-key">press Enter ↵</span>
                </button>
            </div>
        </div>

        <!-- Question Slides -->
        <?php foreach ($input_fields as $step_index => $field):
            $field_name = 'field_' . $field['id'];
            $old_value  = isset($old_input[$field_name]) ? $old_input[$field_name] : '';
            $step_num   = $step_index + 1;
        ?>
        <div class="pf-conv-slide" data-step="<?php echo $step_num; ?>">
            <div class="pf-conv-slide-inner">
                <div class="pf-conv-step-num"><?php echo $step_num; ?> →</div>
                <h2 class="pf-conv-question">
                    <?php echo htmlspecialchars($field['label'] ?: 'Question ' . $step_num); ?>
                    <?php if ($field['is_required']): ?><span class="pf-required">*</span><?php endif; ?>
                </h2>
                <?php if (!empty($field['description'])): ?>
                    <p class="pf-conv-qdesc"><?php echo htmlspecialchars($field['description']); ?></p>
                <?php endif; ?>

                <div class="pf-conv-input-area">
                    <?php
                    // Same rendering as classic, but with conversational CSS class prefix
                    switch ($field['field_type']):
                        case 'text':
                        case 'phone':
                        case 'email':
                        case 'number':
                    ?>
                            <input type="<?php
                                echo $field['field_type'] === 'email' ? 'email' : (
                                     $field['field_type'] === 'number' ? 'number' : (
                                     $field['field_type'] === 'phone' ? 'tel' : 'text'));
                            ?>"
                                   name="<?php echo $field_name; ?>"
                                   class="pf-conv-input"
                                   placeholder="<?php echo htmlspecialchars($field['placeholder'] ?: 'Type your answer here...'); ?>"
                                   value="<?php echo htmlspecialchars($old_value); ?>"
                                   <?php echo $field['is_required'] ? 'required' : ''; ?>
                                   autofocus>
                    <?php break; case 'textarea': ?>
                            <textarea name="<?php echo $field_name; ?>"
                                      class="pf-conv-input pf-conv-textarea"
                                      rows="3"
                                      placeholder="<?php echo htmlspecialchars($field['placeholder'] ?: 'Type your answer here...'); ?>"
                                      <?php echo $field['is_required'] ? 'required' : ''; ?>><?php echo htmlspecialchars($old_value); ?></textarea>
                    <?php break; case 'date': ?>
                            <input type="date" name="<?php echo $field_name; ?>" class="pf-conv-input" value="<?php echo htmlspecialchars($old_value); ?>" <?php echo $field['is_required'] ? 'required' : ''; ?>>
                    <?php break; case 'time': ?>
                            <input type="time" name="<?php echo $field_name; ?>" class="pf-conv-input" value="<?php echo htmlspecialchars($old_value); ?>" <?php echo $field['is_required'] ? 'required' : ''; ?>>
                    <?php break; case 'select': ?>
                            <div class="pf-conv-choices">
                                <?php foreach ($field['options'] as $oi => $opt): ?>
                                    <label class="pf-conv-choice">
                                        <input type="radio" name="<?php echo $field_name; ?>" value="<?php echo htmlspecialchars($opt); ?>" <?php echo $old_value === $opt ? 'checked' : ''; ?>>
                                        <span class="pf-conv-choice-key"><?php echo chr(65 + $oi); ?></span>
                                        <span class="pf-conv-choice-text"><?php echo htmlspecialchars($opt); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                    <?php break; case 'multi_select': case 'checkbox': ?>
                            <div class="pf-conv-choices">
                                <?php foreach ($field['options'] as $oi => $opt): ?>
                                    <label class="pf-conv-choice">
                                        <input type="checkbox" name="<?php echo $field_name; ?>[]" value="<?php echo htmlspecialchars($opt); ?>"
                                               <?php echo (is_array($old_value) && in_array($opt, $old_value)) ? 'checked' : ''; ?>>
                                        <span class="pf-conv-choice-key"><?php echo chr(65 + $oi); ?></span>
                                        <span class="pf-conv-choice-text"><?php echo htmlspecialchars($opt); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                    <?php break; case 'radio': ?>
                            <div class="pf-conv-choices">
                                <?php foreach ($field['options'] as $oi => $opt): ?>
                                    <label class="pf-conv-choice">
                                        <input type="radio" name="<?php echo $field_name; ?>" value="<?php echo htmlspecialchars($opt); ?>" <?php echo $old_value === $opt ? 'checked' : ''; ?>>
                                        <span class="pf-conv-choice-key"><?php echo chr(65 + $oi); ?></span>
                                        <span class="pf-conv-choice-text"><?php echo htmlspecialchars($opt); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                    <?php break; case 'rating': ?>
                            <div class="pf-conv-rating" data-field="<?php echo $field_name; ?>">
                                <input type="hidden" name="<?php echo $field_name; ?>" value="<?php echo htmlspecialchars($old_value); ?>">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <span class="pf-conv-star <?php echo (intval($old_value) >= $i) ? 'active' : ''; ?>" data-value="<?php echo $i; ?>">★</span>
                                <?php endfor; ?>
                            </div>
                    <?php break; case 'scale': ?>
                            <div class="pf-conv-scale">
                                <?php for ($i = 1; $i <= 10; $i++): ?>
                                    <label class="pf-conv-scale-item">
                                        <input type="radio" name="<?php echo $field_name; ?>" value="<?php echo $i; ?>" <?php echo $old_value == $i ? 'checked' : ''; ?>>
                                        <span><?php echo $i; ?></span>
                                    </label>
                                <?php endfor; ?>
                            </div>
                    <?php break; case 'file_upload': ?>
                            <div class="pf-conv-file">
                                <input type="file" name="<?php echo $field_name; ?>" id="<?php echo $field_name; ?>" <?php echo $field['is_required'] ? 'required' : ''; ?>>
                            </div>
                    <?php break; endswitch; ?>
                </div>

                <div class="pf-conv-nav">
                    <?php if ($step_index > 0): ?>
                        <button type="button" class="pf-conv-btn pf-conv-btn-prev" onclick="pfConvPrev()">↑ <?php echo _l('pf_previous'); ?></button>
                    <?php endif; ?>

                    <?php if ($step_index < $total_steps - 1): ?>
                        <button type="button" class="pf-conv-btn pf-conv-btn-next" onclick="pfConvNext()">
                            OK ✓ <span class="pf-conv-key">press Enter ↵</span>
                        </button>
                    <?php else: ?>
                        <?php if ($form['recaptcha_enabled'] && !empty($pf_recaptcha_site_key)): ?>
                        <div class="pf-conv-recaptcha-wrap">
                            <div class="g-recaptcha" data-sitekey="<?php echo htmlspecialchars($pf_recaptcha_site_key); ?>"></div>
                        </div>
                        <?php endif; ?>
                        <button type="submit" class="pf-conv-btn pf-conv-btn-submit">
                            <?php echo _l('pf_submit'); ?> <span class="pf-conv-key">press Enter ↵</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

    </form>

    <div class="pf-conv-footer">
        <small>Powered by Airix Media</small>
    </div>

    <script>
    var pfConvCurrentStep = 'welcome';
    var pfConvTotalSteps = <?php echo $total_steps; ?>;

    function pfConvNext() {
        var slides = document.querySelectorAll('.pf-conv-slide');
        var currentSlide = document.querySelector('.pf-conv-slide.pf-conv-active');
        var currentStep = currentSlide.getAttribute('data-step');
        var nextStep;

        if (currentStep === 'welcome') {
            nextStep = '1';
        } else {
            var num = parseInt(currentStep);
            if (num < pfConvTotalSteps) {
                nextStep = String(num + 1);
            } else {
                return;
            }
        }

        // Transition
        currentSlide.classList.remove('pf-conv-active');
        currentSlide.classList.add('pf-conv-exit-up');

        var nextSlide = document.querySelector('.pf-conv-slide[data-step="' + nextStep + '"]');
        nextSlide.classList.add('pf-conv-active', 'pf-conv-enter-up');

        setTimeout(function() {
            currentSlide.classList.remove('pf-conv-exit-up');
            nextSlide.classList.remove('pf-conv-enter-up');
        }, 500);

        pfConvCurrentStep = nextStep;
        updateProgress();

        // Focus input
        setTimeout(function() {
            var input = nextSlide.querySelector('input:not([type=hidden]), textarea, select');
            if (input) input.focus();
        }, 600);
    }

    function pfConvPrev() {
        var currentSlide = document.querySelector('.pf-conv-slide.pf-conv-active');
        var currentStep = currentSlide.getAttribute('data-step');
        var num = parseInt(currentStep);
        var prevStep = num > 1 ? String(num - 1) : 'welcome';

        currentSlide.classList.remove('pf-conv-active');
        currentSlide.classList.add('pf-conv-exit-down');

        var prevSlide = document.querySelector('.pf-conv-slide[data-step="' + prevStep + '"]');
        prevSlide.classList.add('pf-conv-active', 'pf-conv-enter-down');

        setTimeout(function() {
            currentSlide.classList.remove('pf-conv-exit-down');
            prevSlide.classList.remove('pf-conv-enter-down');
        }, 500);

        pfConvCurrentStep = prevStep;
        updateProgress();
    }

    function updateProgress() {
        var step = pfConvCurrentStep === 'welcome' ? 0 : parseInt(pfConvCurrentStep);
        var pct = (step / pfConvTotalSteps) * 100;
        document.getElementById('pf-progress-bar').style.width = pct + '%';
    }

    // Keyboard navigation (Enter to advance)
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            var currentSlide = document.querySelector('.pf-conv-slide.pf-conv-active');
            var textarea = currentSlide.querySelector('textarea:focus');
            if (textarea) return; // Allow Enter in textarea

            e.preventDefault();
            var step = currentSlide.getAttribute('data-step');
            var num = step === 'welcome' ? 0 : parseInt(step);

            if (num < pfConvTotalSteps) {
                pfConvNext();
            } else {
                // Submit
                document.getElementById('pf-conv-form').submit();
            }
        }
    });

    // Choice auto-advance for radio
    document.addEventListener('change', function(e) {
        if (e.target.type === 'radio') {
            var slide = e.target.closest('.pf-conv-slide');
            if (slide) {
                setTimeout(function() {
                    pfConvNext();
                }, 400);
            }
        }
    });

    // Star rating
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('pf-conv-star')) {
            var val = e.target.getAttribute('data-value');
            var container = e.target.closest('.pf-conv-rating');
            container.querySelector('input[type=hidden]').value = val;
            var stars = container.querySelectorAll('.pf-conv-star');
            stars.forEach(function(s) {
                s.classList.toggle('active', parseInt(s.getAttribute('data-value')) <= parseInt(val));
            });
        }
    });
    </script>

    <?php if ($form['recaptcha_enabled'] && !empty($pf_recaptcha_site_key)): ?>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <?php endif; ?>
</body>
</html>

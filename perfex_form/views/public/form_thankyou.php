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
    ?>
    <style>:root { --pf-primary: <?php echo $theme_color; ?>; }</style>
</head>
<body class="pf-body-thankyou">
    <div class="pf-thankyou-wrapper">
        <div class="pf-thankyou-card">
            <div class="pf-thankyou-icon">✓</div>
            <h1 class="pf-thankyou-title">
                <?php
                if (!empty($message)) {
                    echo htmlspecialchars($message);
                } elseif (!empty($form['thankyou_message'])) {
                    echo nl2br(htmlspecialchars($form['thankyou_message']));
                } else {
                    echo _l('pf_default_thankyou');
                }
                ?>
            </h1>
            <p class="pf-thankyou-subtitle"><?php echo htmlspecialchars($form['title']); ?></p>
        </div>
        <div class="pf-footer">
            <small>Powered by Airix Media</small>
        </div>
    </div>
</body>
</html>

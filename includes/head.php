<?php
/**
 * Shared <head> template
 * Expected optional variable: $pageTitle
 */
$__title = isset($pageTitle) && $pageTitle !== ''
    ? $pageTitle . ' · ' . t('brand_name')
    : t('brand_name');
$__lang = nj_lang();
$__dir  = nj_dir();
?>
<!DOCTYPE html>
<html lang="<?php echo e($__lang); ?>" dir="<?php echo e($__dir); ?>" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($__title); ?></title>
    <meta name="description" content="<?php echo e(t('brand_tagline')); ?>">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('nj_theme');
                if (saved === 'dark' || saved === 'light') {
                    document.documentElement.setAttribute('data-theme', saved);
                }
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php if ($__lang === 'ar'): ?>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php else: ?>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php endif; ?>
    <link rel="stylesheet" href="<?php echo e(nj_url('assets/css/style.css')); ?>?v=2.0">
</head>
<body class="<?php echo e($bodyClass ?? ''); ?>">

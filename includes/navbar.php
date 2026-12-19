<?php
/**
 * Shared Navigation Bar with FR/AR/EN Switcher, Dark Mode Toggle & Mobile Drawer
 */
$__role = $_SESSION['role'] ?? '';
$__lang = nj_lang();
$__script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');

if ($__role === 'etudiant') {
    $__home = nj_url('student/dashboard.php');
} elseif ($__role === 'entreprise') {
    $__home = nj_url('company/dashboard.php');
} else {
    $__home = nj_url('index.php');
}

$__isActive = static function (string $needle) use ($__script): string {
    return str_ends_with($__script, $needle) ? ' active' : '';
};

$__flash = nj_get_flash();
?>
<header class="site-header">
    <nav class="navbar container" aria-label="Main navigation">
        <a class="brand" href="<?php echo e($__home); ?>">
            <span class="brand-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="7" width="20" height="14" rx="3"></rect>
                    <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path>
                    <path d="M2 13h20"></path>
                </svg>
            </span>
            <span class="brand-text">
                <strong><?php echo e(t('brand_name')); ?></strong>
            </span>
        </a>

        <button class="nav-toggle" type="button" id="navToggle" aria-label="Menu" aria-expanded="false" aria-controls="navDrawer">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="nav-drawer" id="navDrawer">
            <div class="nav-links">
                <?php if ($__role === 'etudiant'): ?>
                    <a class="nav-link<?php echo $__isActive('/student/dashboard.php'); ?>" href="<?php echo e(nj_url('student/dashboard.php')); ?>"><?php echo e(t('nav_dashboard')); ?></a>
                    <a class="nav-link<?php echo $__isActive('/student/offers.php'); ?>" href="<?php echo e(nj_url('student/offers.php')); ?>"><?php echo e(t('nav_offers')); ?></a>
                    <a class="nav-link<?php echo $__isActive('/student/upload_cv.php'); ?>" href="<?php echo e(nj_url('student/upload_cv.php')); ?>"><?php echo e(t('nav_my_cv')); ?></a>
                    <a class="nav-link<?php echo $__isActive('/student/my_candidatures.php'); ?>" href="<?php echo e(nj_url('student/my_candidatures.php')); ?>"><?php echo e(t('nav_my_apps')); ?></a>
                <?php elseif ($__role === 'entreprise'): ?>
                    <a class="nav-link<?php echo $__isActive('/company/dashboard.php'); ?>" href="<?php echo e(nj_url('company/dashboard.php')); ?>"><?php echo e(t('nav_dashboard')); ?></a>
                    <a class="nav-link<?php echo $__isActive('/company/add_offer.php'); ?>" href="<?php echo e(nj_url('company/add_offer.php')); ?>"><?php echo e(t('nav_publish')); ?></a>
                    <a class="nav-link<?php echo $__isActive('/company/my_offers.php'); ?>" href="<?php echo e(nj_url('company/my_offers.php')); ?>"><?php echo e(t('nav_my_offers')); ?></a>
                    <a class="nav-link<?php echo $__isActive('/company/candidatures.php'); ?>" href="<?php echo e(nj_url('company/candidatures.php')); ?>"><?php echo e(t('nav_apps')); ?></a>
                <?php else: ?>
                    <a class="nav-link<?php echo $__isActive('/index.php'); ?>" href="<?php echo e(nj_url('index.php')); ?>"><?php echo e(t('nav_home')); ?></a>
                    <a class="nav-link<?php echo $__isActive('/auth/login.php'); ?>" href="<?php echo e(nj_url('auth/login.php')); ?>"><?php echo e(t('nav_login')); ?></a>
                    <a class="nav-link<?php echo $__isActive('/auth/register_student.php'); ?>" href="<?php echo e(nj_url('auth/register_student.php')); ?>"><?php echo e(t('nav_reg_student')); ?></a>
                    <a class="nav-link nav-link-cta<?php echo $__isActive('/auth/register_company.php'); ?>" href="<?php echo e(nj_url('auth/register_company.php')); ?>"><?php echo e(t('nav_reg_company')); ?></a>
                <?php endif; ?>
            </div>

            <div class="nav-controls">
                <div class="lang-switcher" role="group" aria-label="Language">
                    <a href="<?php echo nj_lang_url('fr'); ?>" class="lang-btn<?php echo $__lang === 'fr' ? ' active' : ''; ?>">FR</a>
                    <a href="<?php echo nj_lang_url('ar'); ?>" class="lang-btn<?php echo $__lang === 'ar' ? ' active' : ''; ?>">AR</a>
                    <a href="<?php echo nj_lang_url('en'); ?>" class="lang-btn<?php echo $__lang === 'en' ? ' active' : ''; ?>">EN</a>
                </div>

                <button type="button" class="icon-btn" id="themeToggle" aria-label="<?php echo e(t('toggle_theme')); ?>" title="<?php echo e(t('toggle_theme')); ?>">
                    <svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="5"></circle>
                        <line x1="12" y1="1" x2="12" y2="3"></line>
                        <line x1="12" y1="21" x2="12" y2="23"></line>
                        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                        <line x1="1" y1="12" x2="3" y2="12"></line>
                        <line x1="21" y1="12" x2="23" y2="12"></line>
                        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                        <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                    </svg>
                    <svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                    </svg>
                </button>

                <?php if ($__role !== ''): ?>
                    <a class="btn btn-sm btn-ghost-danger" href="<?php echo e(nj_url('auth/logout.php')); ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span><?php echo e(t('nav_logout')); ?></span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>

<?php if ($__flash): ?>
    <div class="toast-seed" data-type="<?php echo e($__flash['type']); ?>" data-message="<?php echo e($__flash['message']); ?>"></div>
<?php endif; ?>

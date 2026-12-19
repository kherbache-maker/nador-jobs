<?php
/**
 * Shared Footer, Modals, Toast Container & JS Config
 */
$__jsConfig = [
    'showPw'           => t('show_pw'),
    'hidePw'           => t('hide_pw'),
    'pwWeak'           => t('pw_weak'),
    'pwMedium'         => t('pw_medium'),
    'pwStrong'         => t('pw_strong'),
    'confirmBtn'       => t('confirm'),
    'cancelBtn'        => t('cancel'),
    'closeBtn'         => t('close'),
    'cvErrType'        => t('cv_err_type'),
    'cvErrSize'        => t('cv_err_size'),
    'offersCountLabel' => t('offers_count_label'),
    'noOffersSearch'   => t('no_offers_search'),
    'dir'              => nj_dir(),
];
?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand-col">
            <a class="brand footer-brand" href="<?php echo e(nj_url('index.php')); ?>">
                <span class="brand-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="7" width="20" height="14" rx="3"></rect>
                        <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path>
                        <path d="M2 13h20"></path>
                    </svg>
                </span>
                <strong><?php echo e(t('brand_name')); ?></strong>
            </a>
            <p class="footer-tagline"><?php echo e(t('brand_tagline')); ?></p>
        </div>

        <div>
            <h4><?php echo e(t('footer_links')); ?></h4>
            <ul class="footer-links">
                <li><a href="<?php echo e(nj_url('index.php')); ?>"><?php echo e(t('nav_home')); ?></a></li>
                <li><a href="<?php echo e(nj_url('student/offers.php')); ?>"><?php echo e(t('nav_offers')); ?></a></li>
                <li><a href="<?php echo e(nj_url('auth/login.php')); ?>"><?php echo e(t('nav_login')); ?></a></li>
            </ul>
        </div>

        <div>
            <h4><?php echo e(t('footer_accounts')); ?></h4>
            <ul class="footer-links">
                <li><a href="<?php echo e(nj_url('auth/register_student.php')); ?>"><?php echo e(t('reg_student_title')); ?></a></li>
                <li><a href="<?php echo e(nj_url('auth/register_company.php')); ?>"><?php echo e(t('reg_company_title')); ?></a></li>
            </ul>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>© <?php echo date('Y'); ?> <?php echo e(t('brand_name')); ?> · <?php echo e(t('footer_rights')); ?></p>
        <p><?php echo e(t('footer_made')); ?></p>
    </div>
</footer>

<!-- Toast notification stack -->
<div class="toast-container" id="toastContainer" aria-live="polite" aria-atomic="true"></div>

<!-- Custom confirmation modal -->
<div class="modal-backdrop" id="confirmModal" hidden>
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="confirmModalTitle">
        <div class="modal-icon" id="confirmModalIcon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
        </div>
        <h3 id="confirmModalTitle"></h3>
        <p id="confirmModalMessage"></p>
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" id="confirmModalCancel"><?php echo e(t('cancel')); ?></button>
            <button type="button" class="btn btn-primary" id="confirmModalOk"><?php echo e(t('confirm')); ?></button>
        </div>
    </div>
</div>

<!-- Offer details modal -->
<div class="modal-backdrop" id="detailsModal" hidden>
    <div class="modal-card modal-card-lg" role="dialog" aria-modal="true" aria-labelledby="detailsModalTitle">
        <button type="button" class="modal-close" id="detailsModalClose" aria-label="<?php echo e(t('close')); ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
        <h3 id="detailsModalTitle"></h3>
        <div class="meta-pills" id="detailsModalMeta"></div>
        <div class="details-body" id="detailsModalDesc"></div>
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" id="detailsModalDismiss"><?php echo e(t('close')); ?></button>
        </div>
    </div>
</div>

<script>
    window.NJ_I18N = <?php echo json_encode($__jsConfig, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP); ?>;
</script>
<script src="<?php echo e(nj_url('assets/js/app.js')); ?>?v=2.0"></script>
</body>
</html>

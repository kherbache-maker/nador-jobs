<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/config/db.php';

$stats = [
    'offers'    => 0,
    'companies' => 0,
    'students'  => 0,
    'apps'      => 0,
];
$latestOffers = [];

try {
    $stats['offers']    = (int) $pdo->query('SELECT COUNT(*) FROM offres')->fetchColumn();
    $stats['companies'] = (int) $pdo->query('SELECT COUNT(*) FROM profils_entreprises')->fetchColumn();
    $stats['students']  = (int) $pdo->query('SELECT COUNT(*) FROM profils_etudiants')->fetchColumn();
    $stats['apps']      = (int) $pdo->query('SELECT COUNT(*) FROM candidatures')->fetchColumn();

    $stmt = $pdo->query(
        'SELECT o.id, o.titre, o.description, o.ville, o.duree, o.created_at, ent.nom_societe
         FROM offres o
         JOIN profils_entreprises ent ON ent.id = o.entreprise_id
         ORDER BY o.created_at DESC
         LIMIT 3'
    );
    $latestOffers = $stmt->fetchAll();
} catch (Throwable $ex) {
    error_log('Landing stats query failed: ' . $ex->getMessage());
}

$role = $_SESSION['role'] ?? '';
$dashUrl = $role === 'entreprise' ? nj_url('company/dashboard.php') : nj_url('student/dashboard.php');
$pageTitle = t('nav_home');

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/navbar.php';
?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-content">
                <div class="hero-badge">
                    <span class="pulse-dot" aria-hidden="true"></span>
                    <span><?php echo e(t('hero_badge')); ?></span>
                </div>

                <h1>
                    <?php echo e(t('hero_title_1')); ?><br>
                    <span class="text-gradient"><?php echo e(t('hero_title_highlight')); ?></span>
                </h1>

                <p class="hero-subtitle"><?php echo e(t('hero_subtitle')); ?></p>

                <div class="hero-actions">
                    <?php if ($role !== ''): ?>
                        <a class="btn btn-lg btn-light" href="<?php echo e($dashUrl); ?>">
                            <span><?php echo e(t('hero_cta_dash')); ?></span>
                        </a>
                    <?php else: ?>
                        <a class="btn btn-lg btn-light" href="<?php echo e(nj_url('auth/register_student.php')); ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                                <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                            </svg>
                            <span><?php echo e(t('hero_cta_student')); ?></span>
                        </a>
                        <a class="btn btn-lg btn-outline-light" href="<?php echo e(nj_url('auth/register_company.php')); ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect>
                                <path d="M9 22v-4h6v4"></path>
                            </svg>
                            <span><?php echo e(t('hero_cta_company')); ?></span>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="hero-trust">
                    <span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <?php echo e(t('preview_card_1')); ?>
                    </span>
                    <span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <?php echo e(t('preview_card_2')); ?>
                    </span>
                    <span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <?php echo e(t('preview_card_3')); ?>
                    </span>
                </div>
            </div>

            <div class="hero-visual" aria-hidden="true">
                <div class="preview-card">
                    <div class="preview-card-top">
                        <div class="preview-avatar">ND</div>
                        <span class="preview-pill"><?php echo e(t('preview_mock_tag')); ?></span>
                    </div>
                    <h3><?php echo e(t('preview_mock_title')); ?></h3>
                    <div class="preview-co"><?php echo e(t('preview_mock_co')); ?></div>
                    <div class="preview-meta">
                        <span><?php echo e(t('preview_mock_city')); ?></span>
                        <span><?php echo e(t('preview_mock_dur')); ?></span>
                        <span>PDF CV</span>
                    </div>
                    <div class="preview-progress"><span></span></div>
                    <div class="preview-floating-chip">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <span><?php echo e(t('apply_success')); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Overlapping Stats Strip -->
    <section class="stats-strip-wrap">
        <div class="container">
            <div class="stats-strip reveal">
                <div class="stat-strip-item">
                    <div class="stat-strip-icon tone-blue" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"></rect><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path></svg>
                    </div>
                    <div>
                        <div class="stat-strip-value"><?php echo $stats['offers']; ?></div>
                        <div class="stat-strip-label"><?php echo e(t('stat_offers')); ?></div>
                    </div>
                </div>

                <div class="stat-strip-item">
                    <div class="stat-strip-icon tone-cyan" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2"></rect><path d="M9 22v-4h6v4"></path></svg>
                    </div>
                    <div>
                        <div class="stat-strip-value"><?php echo $stats['companies']; ?></div>
                        <div class="stat-strip-label"><?php echo e(t('stat_companies')); ?></div>
                    </div>
                </div>

                <div class="stat-strip-item">
                    <div class="stat-strip-icon tone-green" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    </div>
                    <div>
                        <div class="stat-strip-value"><?php echo $stats['students']; ?></div>
                        <div class="stat-strip-label"><?php echo e(t('stat_students')); ?></div>
                    </div>
                </div>

                <div class="stat-strip-item">
                    <div class="stat-strip-icon tone-amber" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                    </div>
                    <div>
                        <div class="stat-strip-value"><?php echo $stats['apps']; ?></div>
                        <div class="stat-strip-label"><?php echo e(t('stat_apps')); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How it Works -->
    <section class="landing-section">
        <div class="container">
            <div class="section-header reveal">
                <h2><?php echo e(t('how_title')); ?></h2>
                <p><?php echo e(t('how_subtitle')); ?></p>
            </div>

            <div class="steps-grid">
                <div class="step-card reveal">
                    <div class="step-icon" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
                    </div>
                    <h3><?php echo e(t('step1_title')); ?></h3>
                    <p><?php echo e(t('step1_desc')); ?></p>
                </div>

                <div class="step-card reveal">
                    <div class="step-icon" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                    </div>
                    <h3><?php echo e(t('step2_title')); ?></h3>
                    <p><?php echo e(t('step2_desc')); ?></p>
                </div>

                <div class="step-card reveal">
                    <div class="step-icon" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                    </div>
                    <h3><?php echo e(t('step3_title')); ?></h3>
                    <p><?php echo e(t('step3_desc')); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest Offers Preview -->
    <section class="landing-section" style="padding-top: 12px;">
        <div class="container">
            <div class="section-header reveal">
                <h2><?php echo e(t('latest_offers_title')); ?></h2>
                <p><?php echo e(t('latest_offers_sub')); ?></p>
            </div>

            <?php if (count($latestOffers) === 0): ?>
                <div class="empty-state reveal">
                    <div class="empty-state-icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"></rect><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path></svg>
                    </div>
                    <p><?php echo e(t('no_offers_yet')); ?></p>
                </div>
            <?php else: ?>
                <div class="offers-grid offers-grid-3">
                    <?php foreach ($latestOffers as $offer): ?>
                        <?php $initials = strtoupper(mb_substr($offer['nom_societe'] ?: 'NJ', 0, 2)); ?>
                        <article class="card card-hover offer-card reveal">
                            <div class="offer-card-head">
                                <div class="offer-title-group">
                                    <div class="offer-avatar"><?php echo e($initials); ?></div>
                                    <div>
                                        <h3><?php echo e($offer['titre']); ?></h3>
                                        <div class="offer-company"><?php echo e($offer['nom_societe']); ?></div>
                                    </div>
                                </div>
                            </div>

                            <div class="meta-pills">
                                <?php if (!empty($offer['ville'])): ?>
                                    <span class="pill"><?php echo e($offer['ville']); ?></span>
                                <?php endif; ?>
                                <?php if (!empty($offer['duree'])): ?>
                                    <span class="pill"><?php echo e($offer['duree']); ?></span>
                                <?php endif; ?>
                            </div>

                            <p class="offer-desc"><?php echo e($offer['description']); ?></p>

                            <div class="offer-card-foot">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-secondary"
                                    data-open-details
                                    data-title="<?php echo e($offer['titre']); ?>"
                                    data-company="<?php echo e($offer['nom_societe']); ?>"
                                    data-city="<?php echo e($offer['ville'] ?? ''); ?>"
                                    data-duration="<?php echo e($offer['duree'] ?? ''); ?>"
                                    data-date="<?php echo e(nj_format_date($offer['created_at'] ?? '')); ?>"
                                    data-desc="<?php echo e($offer['description']); ?>"
                                >
                                    <?php echo e(t('view_details')); ?>
                                </button>
                                <a class="btn btn-sm btn-primary" href="<?php echo e($role === 'etudiant' ? nj_url('student/offers.php') : nj_url('auth/login.php')); ?>">
                                    <?php echo e(t('apply_btn')); ?>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Bottom CTA -->
    <section class="landing-section" style="padding-top: 8px;">
        <div class="container">
            <div class="cta-banner reveal">
                <h2><?php echo e(t('cta_title')); ?></h2>
                <p><?php echo e(t('cta_sub')); ?></p>
                <div class="hero-actions" style="justify-content: center; margin-bottom: 0;">
                    <a class="btn btn-lg btn-light" href="<?php echo e(nj_url('auth/register_student.php')); ?>"><?php echo e(t('hero_cta_student')); ?></a>
                    <a class="btn btn-lg btn-outline-light" href="<?php echo e(nj_url('auth/register_company.php')); ?>"><?php echo e(t('hero_cta_company')); ?></a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>

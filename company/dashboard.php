<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../config/db.php';

nj_require_role('entreprise');

$stmt = $pdo->prepare('SELECT id, nom_societe, secteur, ville FROM profils_entreprises WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$profil = $stmt->fetch();

if (!$profil) {
    header('Location: ' . nj_url('auth/logout.php'));
    exit;
}

$companyId = (int) $profil['id'];

$stmt = $pdo->prepare('SELECT COUNT(*) FROM offres WHERE entreprise_id = ?');
$stmt->execute([$companyId]);
$totalOffers = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare(
    "SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN c.statut = 'en_attente' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN c.statut = 'accepte' THEN 1 ELSE 0 END) AS accepted
     FROM candidatures c
     JOIN offres o ON o.id = c.offre_id
     WHERE o.entreprise_id = ?"
);
$stmt->execute([$companyId]);
$counts = $stmt->fetch() ?: ['total' => 0, 'pending' => 0, 'accepted' => 0];

$stmt = $pdo->prepare(
    'SELECT c.statut, c.created_at, o.titre, pe.id AS student_id, pe.nom, pe.filiere, pe.cv_fichier
     FROM candidatures c
     JOIN offres o ON o.id = c.offre_id
     JOIN profils_etudiants pe ON pe.id = c.etudiant_id
     WHERE o.entreprise_id = ?
     ORDER BY c.created_at DESC
     LIMIT 3'
);
$stmt->execute([$companyId]);
$recentApps = $stmt->fetchAll();

$statusLabels = [
    'en_attente' => t('status_en_attente'),
    'accepte'    => t('status_accepte'),
    'refuse'     => t('status_refuse'),
];

$pageTitle = t('company_space');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/navbar.php';
?>

<main class="page-shell">
    <div class="container">
        <div class="page-header reveal">
            <div>
                <div class="eyebrow"><?php echo e(t('company_space')); ?></div>
                <h1><?php echo e(t('welcome_user')); ?>, <?php echo e($profil['nom_societe']); ?></h1>
                <p><?php echo e(t('company_dash_sub')); ?></p>
            </div>
            <a class="btn btn-primary" href="<?php echo e(nj_url('company/add_offer.php')); ?>">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span><?php echo e(t('nav_publish')); ?></span>
            </a>
        </div>

        <!-- KPI Stats -->
        <section class="kpi-grid">
            <div class="kpi-card reveal">
                <div class="kpi-icon tone-blue" aria-hidden="true">
                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"></rect><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path></svg>
                </div>
                <div>
                    <div class="kpi-value"><?php echo $totalOffers; ?></div>
                    <div class="kpi-label"><?php echo e(t('kpi_my_offers')); ?></div>
                </div>
            </div>

            <div class="kpi-card reveal">
                <div class="kpi-icon tone-cyan" aria-hidden="true">
                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path></svg>
                </div>
                <div>
                    <div class="kpi-value"><?php echo (int) $counts['total']; ?></div>
                    <div class="kpi-label"><?php echo e(t('kpi_received_apps')); ?></div>
                </div>
            </div>

            <div class="kpi-card reveal">
                <div class="kpi-icon tone-amber" aria-hidden="true">
                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                </div>
                <div>
                    <div class="kpi-value"><?php echo (int) $counts['pending']; ?></div>
                    <div class="kpi-label"><?php echo e(t('kpi_pending')); ?></div>
                </div>
            </div>

            <div class="kpi-card reveal">
                <div class="kpi-icon tone-green" aria-hidden="true">
                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                </div>
                <div>
                    <div class="kpi-value"><?php echo (int) $counts['accepted']; ?></div>
                    <div class="kpi-label"><?php echo e(t('kpi_accepted')); ?></div>
                </div>
            </div>
        </section>

        <!-- Quick Actions (Fixed labels!) -->
        <div class="section-subhead reveal">
            <h2><?php echo e(t('quick_actions')); ?></h2>
        </div>

        <section class="actions-grid">
            <a class="action-card reveal" href="<?php echo e(nj_url('company/add_offer.php')); ?>">
                <div class="kpi-icon tone-blue" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                </div>
                <h3><?php echo e(t('nav_publish')); ?></h3>
                <p><?php echo e(t('action_publish_desc')); ?></p>
                <span class="action-card-arrow"><?php echo e(t('publish_btn')); ?> <span class="dir-arrow">→</span></span>
            </a>

            <a class="action-card reveal" href="<?php echo e(nj_url('company/my_offers.php')); ?>">
                <div class="kpi-icon tone-cyan" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"></rect><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path></svg>
                </div>
                <h3><?php echo e(t('nav_my_offers')); ?></h3>
                <p><?php echo e(t('action_manage_offers_desc')); ?></p>
                <span class="action-card-arrow"><?php echo e(t('view_all')); ?> <span class="dir-arrow">→</span></span>
            </a>

            <a class="action-card reveal" href="<?php echo e(nj_url('company/candidatures.php')); ?>">
                <div class="kpi-icon tone-green" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                </div>
                <h3><?php echo e(t('company_apps_title')); ?></h3>
                <p><?php echo e(t('action_review_apps_desc')); ?></p>
                <span class="action-card-arrow"><?php echo e(t('view_all')); ?> <span class="dir-arrow">→</span></span>
            </a>
        </section>

        <!-- Latest Applications -->
        <div class="section-subhead reveal">
            <h2><?php echo e(t('recent_received')); ?></h2>
            <a class="btn btn-sm btn-secondary" href="<?php echo e(nj_url('company/candidatures.php')); ?>"><?php echo e(t('view_all')); ?></a>
        </div>

        <?php if (count($recentApps) === 0): ?>
            <div class="empty-state reveal">
                <p><?php echo e(t('no_received_apps')); ?></p>
                <a class="btn btn-primary" href="<?php echo e(nj_url('company/add_offer.php')); ?>"><?php echo e(t('nav_publish')); ?></a>
            </div>
        <?php else: ?>
            <div class="offers-grid offers-grid-3">
                <?php foreach ($recentApps as $app): ?>
                    <article class="card card-hover offer-card reveal">
                        <div class="offer-card-head">
                            <div>
                                <h3 style="font-size:16px;font-weight:700;margin-bottom:2px;"><?php echo e($app['nom']); ?></h3>
                                <div class="offer-company"><?php echo e($app['titre']); ?></div>
                            </div>
                        </div>
                        <div class="meta-pills">
                            <?php if (!empty($app['filiere'])): ?><span class="pill"><?php echo e($app['filiere']); ?></span><?php endif; ?>
                            <span class="pill"><?php echo e(nj_format_date($app['created_at'])); ?></span>
                        </div>
                        <div class="offer-card-foot">
                            <?php if (!empty($app['cv_fichier'])): ?>
                                <a class="btn btn-sm btn-secondary" href="<?php echo e(nj_url('view_cv.php?student_id=' . (int) $app['student_id'])); ?>" target="_blank" rel="noopener">PDF</a>
                            <?php else: ?>
                                <span class="form-hint"><?php echo e(t('no_cv_provided')); ?></span>
                            <?php endif; ?>
                            <span class="badge badge-<?php echo e($app['statut']); ?>"><?php echo e($statusLabels[$app['statut']] ?? $app['statut']); ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>

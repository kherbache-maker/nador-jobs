<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../config/db.php';

nj_require_role('etudiant');

$stmt = $pdo->prepare('SELECT id, nom, filiere, ville, cv_fichier FROM profils_etudiants WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$profil = $stmt->fetch();

if (!$profil) {
    header('Location: ' . nj_url('auth/logout.php'));
    exit;
}

$studentId = (int) $profil['id'];
$totalOffers = (int) $pdo->query('SELECT COUNT(*) FROM offres')->fetchColumn();

$stmt = $pdo->prepare(
    "SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN statut = 'accepte' THEN 1 ELSE 0 END) AS accepted,
        SUM(CASE WHEN statut = 'refuse' THEN 1 ELSE 0 END) AS rejected
     FROM candidatures
     WHERE etudiant_id = ?"
);
$stmt->execute([$studentId]);
$counts = $stmt->fetch() ?: ['total' => 0, 'pending' => 0, 'accepted' => 0, 'rejected' => 0];

$stmt = $pdo->prepare(
    'SELECT c.statut, c.created_at, o.titre, o.ville, o.duree, ent.nom_societe
     FROM candidatures c
     JOIN offres o ON o.id = c.offre_id
     JOIN profils_entreprises ent ON ent.id = o.entreprise_id
     WHERE c.etudiant_id = ?
     ORDER BY c.created_at DESC
     LIMIT 3'
);
$stmt->execute([$studentId]);
$recentApps = $stmt->fetchAll();

$statusLabels = [
    'en_attente' => t('status_en_attente'),
    'accepte'    => t('status_accepte'),
    'refuse'     => t('status_refuse'),
];

$pageTitle = t('student_space');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/navbar.php';
?>

<main class="page-shell">
    <div class="container">
        <div class="page-header reveal">
            <div>
                <div class="eyebrow"><?php echo e(t('student_space')); ?></div>
                <h1><?php echo e(t('welcome_user')); ?>, <?php echo e($profil['nom']); ?></h1>
                <p><?php echo e(t('student_dash_sub')); ?></p>
            </div>
            <a class="btn btn-primary" href="<?php echo e(nj_url('student/offers.php')); ?>">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <span><?php echo e(t('browse_offers_cta')); ?></span>
            </a>
        </div>

        <?php if (empty($profil['cv_fichier'])): ?>
            <div class="callout-banner reveal">
                <span><?php echo e(t('cv_missing_tip')); ?></span>
                <a class="btn btn-sm btn-primary" href="<?php echo e(nj_url('student/upload_cv.php')); ?>"><?php echo e(t('upload_cv_title')); ?></a>
            </div>
        <?php endif; ?>

        <!-- KPI Stats -->
        <section class="kpi-grid">
            <div class="kpi-card reveal">
                <div class="kpi-icon tone-blue" aria-hidden="true">
                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"></rect><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path></svg>
                </div>
                <div>
                    <div class="kpi-value"><?php echo $totalOffers; ?></div>
                    <div class="kpi-label"><?php echo e(t('kpi_available_offers')); ?></div>
                </div>
            </div>

            <div class="kpi-card reveal">
                <div class="kpi-icon tone-cyan" aria-hidden="true">
                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                </div>
                <div>
                    <div class="kpi-value"><?php echo (int) $counts['total']; ?></div>
                    <div class="kpi-label"><?php echo e(t('kpi_total_apps')); ?></div>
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

            <div class="kpi-card reveal">
                <div class="kpi-icon tone-amber" aria-hidden="true">
                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                </div>
                <div>
                    <div class="kpi-value"><?php echo (int) $counts['pending']; ?></div>
                    <div class="kpi-label"><?php echo e(t('kpi_pending')); ?></div>
                </div>
            </div>
        </section>

        <!-- Quick Actions -->
        <div class="section-subhead reveal">
            <h2><?php echo e(t('quick_actions')); ?></h2>
        </div>

        <section class="actions-grid">
            <a class="action-card reveal" href="<?php echo e(nj_url('student/offers.php')); ?>">
                <div class="kpi-icon tone-blue" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                </div>
                <h3><?php echo e(t('nav_offers')); ?></h3>
                <p><?php echo e(t('action_browse_desc')); ?></p>
                <span class="action-card-arrow"><?php echo e(t('browse_offers_cta')); ?> <span class="dir-arrow">→</span></span>
            </a>

            <a class="action-card reveal" href="<?php echo e(nj_url('student/upload_cv.php')); ?>">
                <div class="kpi-icon <?php echo !empty($profil['cv_fichier']) ? 'tone-green' : 'tone-amber'; ?>" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                </div>
                <h3><?php echo e(t('nav_my_cv')); ?> · <?php echo e(!empty($profil['cv_fichier']) ? t('cv_uploaded') : t('cv_missing')); ?></h3>
                <p><?php echo e(t('action_cv_desc')); ?></p>
                <span class="action-card-arrow"><?php echo e(t('upload_cv_title')); ?> <span class="dir-arrow">→</span></span>
            </a>

            <a class="action-card reveal" href="<?php echo e(nj_url('student/my_candidatures.php')); ?>">
                <div class="kpi-icon tone-cyan" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                </div>
                <h3><?php echo e(t('nav_my_apps')); ?></h3>
                <p><?php echo e(t('action_apps_desc')); ?></p>
                <span class="action-card-arrow"><?php echo e(t('view_all')); ?> <span class="dir-arrow">→</span></span>
            </a>
        </section>

        <!-- Recent Applications -->
        <div class="section-subhead reveal">
            <h2><?php echo e(t('recent_apps')); ?></h2>
            <a class="btn btn-sm btn-secondary" href="<?php echo e(nj_url('student/my_candidatures.php')); ?>"><?php echo e(t('view_all')); ?></a>
        </div>

        <?php if (count($recentApps) === 0): ?>
            <div class="empty-state reveal">
                <p><?php echo e(t('no_apps_yet')); ?></p>
                <a class="btn btn-primary" href="<?php echo e(nj_url('student/offers.php')); ?>"><?php echo e(t('browse_offers_cta')); ?></a>
            </div>
        <?php else: ?>
            <div class="offers-grid offers-grid-3">
                <?php foreach ($recentApps as $app): ?>
                    <article class="card card-hover offer-card reveal">
                        <div class="offer-card-head">
                            <div>
                                <h3 style="font-size:16px;font-weight:700;margin-bottom:2px;"><?php echo e($app['titre']); ?></h3>
                                <div class="offer-company"><?php echo e($app['nom_societe']); ?></div>
                            </div>
                        </div>
                        <div class="meta-pills">
                            <?php if (!empty($app['ville'])): ?><span class="pill"><?php echo e($app['ville']); ?></span><?php endif; ?>
                            <?php if (!empty($app['duree'])): ?><span class="pill"><?php echo e($app['duree']); ?></span><?php endif; ?>
                        </div>
                        <div class="offer-card-foot">
                            <span class="form-hint"><?php echo e(nj_format_date($app['created_at'])); ?></span>
                            <span class="badge badge-<?php echo e($app['statut']); ?>"><?php echo e($statusLabels[$app['statut']] ?? $app['statut']); ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>

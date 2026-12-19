<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../config/db.php';

nj_require_role('entreprise');

$stmt = $pdo->prepare('SELECT id FROM profils_entreprises WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$profil = $stmt->fetch();
$idEntreprise = (int) ($profil['id'] ?? 0);

$stmt = $pdo->prepare(
    'SELECT c.id, c.statut, c.created_at,
            o.titre,
            pe.id AS student_id, pe.nom, pe.filiere, pe.ville, pe.cv_fichier
     FROM candidatures c
     JOIN offres o ON c.offre_id = o.id
     JOIN profils_etudiants pe ON c.etudiant_id = pe.id
     WHERE o.entreprise_id = ?
     ORDER BY c.created_at DESC'
);
$stmt->execute([$idEntreprise]);
$candidatures = $stmt->fetchAll();

$statusCounts = ['all' => count($candidatures), 'en_attente' => 0, 'accepte' => 0, 'refuse' => 0];
foreach ($candidatures as $c) {
    if (isset($statusCounts[$c['statut']])) {
        $statusCounts[$c['statut']]++;
    }
}

$statusLabels = [
    'en_attente' => t('status_en_attente'),
    'accepte'    => t('status_accepte'),
    'refuse'     => t('status_refuse'),
];

$pageTitle = t('company_apps_title');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/navbar.php';
?>

<main class="page-shell">
    <div class="container">
        <div class="page-header reveal">
            <div>
                <div class="eyebrow"><?php echo e(t('company_space')); ?></div>
                <h1><?php echo e(t('company_apps_title')); ?></h1>
                <p><?php echo e(t('company_apps_sub')); ?></p>
            </div>
            <a class="btn btn-secondary" href="<?php echo e(nj_url('company/dashboard.php')); ?>">← <?php echo e(t('back')); ?></a>
        </div>

        <?php if (count($candidatures) === 0): ?>
            <div class="empty-state reveal">
                <div class="empty-state-icon" aria-hidden="true">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                </div>
                <p><?php echo e(t('no_received_apps')); ?></p>
            </div>
        <?php else: ?>
            <!-- Filter Tabs & Live Search -->
            <div class="toolbar-card reveal">
                <div class="filter-tabs" style="margin-bottom: 14px;">
                    <button type="button" class="tab-btn active" data-status-tab="all">
                        <?php echo e(t('status_all')); ?> <span class="tab-count"><?php echo $statusCounts['all']; ?></span>
                    </button>
                    <button type="button" class="tab-btn" data-status-tab="en_attente">
                        <?php echo e(t('status_en_attente')); ?> <span class="tab-count"><?php echo $statusCounts['en_attente']; ?></span>
                    </button>
                    <button type="button" class="tab-btn" data-status-tab="accepte">
                        <?php echo e(t('status_accepte')); ?> <span class="tab-count"><?php echo $statusCounts['accepte']; ?></span>
                    </button>
                    <button type="button" class="tab-btn" data-status-tab="refuse">
                        <?php echo e(t('status_refuse')); ?> <span class="tab-count"><?php echo $statusCounts['refuse']; ?></span>
                    </button>
                </div>

                <div class="input-icon-wrap">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input
                        class="form-control"
                        type="text"
                        id="liveAppSearch"
                        placeholder="<?php echo e(t('filter_search_apps')); ?>"
                    >
                </div>
            </div>

            <div class="offers-grid">
                <?php foreach ($candidatures as $candidature): ?>
                    <?php
                        $initials = strtoupper(mb_substr($candidature['nom'] ?: 'ET', 0, 2));
                        $searchBlob = trim($candidature['nom'] . ' ' . $candidature['titre'] . ' ' . ($candidature['filiere'] ?? '') . ' ' . ($candidature['ville'] ?? ''));
                    ?>
                    <article
                        class="card card-hover offer-card reveal"
                        data-app-card
                        data-status="<?php echo e($candidature['statut']); ?>"
                        data-search="<?php echo e($searchBlob); ?>"
                    >
                        <div class="offer-card-head">
                            <div class="offer-title-group">
                                <div class="offer-avatar"><?php echo e($initials); ?></div>
                                <div>
                                    <h3><?php echo e($candidature['nom']); ?></h3>
                                    <div class="offer-company"><?php echo e(t('offer_label')); ?> : <?php echo e($candidature['titre']); ?></div>
                                </div>
                            </div>
                            <span class="badge badge-<?php echo e($candidature['statut']); ?>">
                                <?php echo e($statusLabels[$candidature['statut']] ?? $candidature['statut']); ?>
                            </span>
                        </div>

                        <div class="meta-pills">
                            <?php if (!empty($candidature['filiere'])): ?>
                                <span class="pill"><?php echo e($candidature['filiere']); ?></span>
                            <?php endif; ?>
                            <?php if (!empty($candidature['ville'])): ?>
                                <span class="pill"><?php echo e($candidature['ville']); ?></span>
                            <?php endif; ?>
                            <span class="pill"><?php echo e(nj_format_date($candidature['created_at'])); ?></span>
                        </div>

                        <div class="offer-card-foot">
                            <?php if (!empty($candidature['cv_fichier'])): ?>
                                <a class="btn btn-sm btn-secondary" href="<?php echo e(nj_url('view_cv.php?student_id=' . (int) $candidature['student_id'])); ?>" target="_blank" rel="noopener">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                    <span><?php echo e(t('view_candidate_cv')); ?></span>
                                </a>
                            <?php else: ?>
                                <span class="form-hint"><?php echo e(t('no_cv_provided')); ?></span>
                            <?php endif; ?>

                            <?php if ($candidature['statut'] === 'en_attente'): ?>
                                <form action="update_status.php" method="POST" style="display:flex;gap:8px;flex-wrap:wrap;">
                                    <?php echo nj_csrf_field(); ?>
                                    <input type="hidden" name="candidature_id" value="<?php echo (int) $candidature['id']; ?>">
                                    <button
                                        class="btn btn-sm btn-success"
                                        type="submit"
                                        name="statut"
                                        value="accepte"
                                        data-confirm-title="<?php echo e(t('confirm_accept_title')); ?>"
                                        data-confirm-message="<?php echo e(t('confirm_accept_msg')); ?>"
                                        data-confirm-variant="success"
                                    >
                                        <?php echo e(t('accept_btn')); ?>
                                    </button>
                                    <button
                                        class="btn btn-sm btn-danger"
                                        type="submit"
                                        name="statut"
                                        value="refuse"
                                        data-confirm-title="<?php echo e(t('confirm_reject_title')); ?>"
                                        data-confirm-message="<?php echo e(t('confirm_reject_msg')); ?>"
                                        data-confirm-variant="danger"
                                    >
                                        <?php echo e(t('reject_btn')); ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="empty-state" id="liveAppEmpty" hidden style="margin-top: 20px;">
                <p><?php echo e(t('no_received_apps')); ?></p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>

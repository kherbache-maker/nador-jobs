<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../config/db.php';

nj_require_role('etudiant');

$stmt = $pdo->prepare('SELECT id FROM profils_etudiants WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$profil = $stmt->fetch();
$idEtudiant = (int) ($profil['id'] ?? 0);

$stmt = $pdo->prepare(
    'SELECT c.statut, c.created_at, o.titre, o.ville, o.duree, o.description, ent.nom_societe
     FROM candidatures c
     JOIN offres o ON c.offre_id = o.id
     JOIN profils_entreprises ent ON o.entreprise_id = ent.id
     WHERE c.etudiant_id = ?
     ORDER BY c.created_at DESC'
);
$stmt->execute([$idEtudiant]);
$candidatures = $stmt->fetchAll();

$statusLabels = [
    'en_attente' => t('status_en_attente'),
    'accepte'    => t('status_accepte'),
    'refuse'     => t('status_refuse'),
];

$pageTitle = t('my_apps_title');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/navbar.php';
?>

<main class="page-shell">
    <div class="container">
        <div class="page-header reveal">
            <div>
                <div class="eyebrow"><?php echo e(t('student_space')); ?></div>
                <h1><?php echo e(t('my_apps_title')); ?></h1>
                <p><?php echo e(t('my_apps_sub')); ?></p>
            </div>
            <a class="btn btn-primary" href="<?php echo e(nj_url('student/offers.php')); ?>"><?php echo e(t('browse_offers_cta')); ?></a>
        </div>

        <?php if (count($candidatures) === 0): ?>
            <div class="empty-state reveal">
                <div class="empty-state-icon" aria-hidden="true">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                </div>
                <h3><?php echo e(t('no_apps_yet')); ?></h3>
                <a class="btn btn-primary" href="<?php echo e(nj_url('student/offers.php')); ?>"><?php echo e(t('browse_offers_cta')); ?></a>
            </div>
        <?php else: ?>
            <div class="offers-grid">
                <?php foreach ($candidatures as $candidature): ?>
                    <?php $initials = strtoupper(mb_substr($candidature['nom_societe'] ?: 'NJ', 0, 2)); ?>
                    <article class="card card-hover offer-card reveal">
                        <div class="offer-card-head">
                            <div class="offer-title-group">
                                <div class="offer-avatar"><?php echo e($initials); ?></div>
                                <div>
                                    <h3><?php echo e($candidature['titre']); ?></h3>
                                    <div class="offer-company"><?php echo e($candidature['nom_societe']); ?></div>
                                </div>
                            </div>
                            <span class="badge badge-<?php echo e($candidature['statut']); ?>">
                                <?php echo e($statusLabels[$candidature['statut']] ?? $candidature['statut']); ?>
                            </span>
                        </div>

                        <div class="meta-pills">
                            <?php if (!empty($candidature['ville'])): ?>
                                <span class="pill"><?php echo e($candidature['ville']); ?></span>
                            <?php endif; ?>
                            <?php if (!empty($candidature['duree'])): ?>
                                <span class="pill"><?php echo e($candidature['duree']); ?></span>
                            <?php endif; ?>
                            <span class="pill"><?php echo e(t('sent_on')); ?> <?php echo e(nj_format_date($candidature['created_at'])); ?></span>
                        </div>

                        <div class="offer-card-foot">
                            <button
                                type="button"
                                class="btn btn-sm btn-secondary"
                                data-open-details
                                data-title="<?php echo e($candidature['titre']); ?>"
                                data-company="<?php echo e($candidature['nom_societe']); ?>"
                                data-city="<?php echo e($candidature['ville'] ?? ''); ?>"
                                data-duration="<?php echo e($candidature['duree'] ?? ''); ?>"
                                data-date="<?php echo e(nj_format_date($candidature['created_at'])); ?>"
                                data-desc="<?php echo e($candidature['description']); ?>"
                            >
                                <?php echo e(t('view_details')); ?>
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>

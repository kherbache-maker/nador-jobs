<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../config/db.php';

nj_require_role('entreprise');

$stmt = $pdo->prepare('SELECT id FROM profils_entreprises WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$profil = $stmt->fetch();
$idEntreprise = (int) ($profil['id'] ?? 0);

$stmt = $pdo->prepare(
    'SELECT o.*, COUNT(c.id) AS nb_candidatures
     FROM offres o
     LEFT JOIN candidatures c ON c.offre_id = o.id
     WHERE o.entreprise_id = ?
     GROUP BY o.id
     ORDER BY o.created_at DESC'
);
$stmt->execute([$idEntreprise]);
$offres = $stmt->fetchAll();

$pageTitle = t('my_offers_title');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/navbar.php';
?>

<main class="page-shell">
    <div class="container">
        <div class="page-header reveal">
            <div>
                <div class="eyebrow"><?php echo e(t('company_space')); ?></div>
                <h1><?php echo e(t('my_offers_title')); ?></h1>
                <p><?php echo e(t('my_offers_sub')); ?></p>
            </div>
            <a class="btn btn-primary" href="<?php echo e(nj_url('company/add_offer.php')); ?>">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span><?php echo e(t('nav_publish')); ?></span>
            </a>
        </div>

        <?php if (count($offres) === 0): ?>
            <div class="empty-state reveal">
                <div class="empty-state-icon" aria-hidden="true">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"></rect><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path></svg>
                </div>
                <h3><?php echo e(t('no_company_offers')); ?></h3>
                <a class="btn btn-primary" href="<?php echo e(nj_url('company/add_offer.php')); ?>"><?php echo e(t('publish_btn')); ?></a>
            </div>
        <?php else: ?>
            <div class="offers-grid">
                <?php foreach ($offres as $offre): ?>
                    <article class="card card-hover offer-card reveal">
                        <div class="offer-card-head">
                            <div>
                                <h3 style="font-size:17.5px;font-weight:700;"><?php echo e($offre['titre']); ?></h3>
                                <div class="form-hint"><?php echo e(t('published_on')); ?> <?php echo e(nj_format_date($offre['created_at'])); ?></div>
                            </div>
                            <span class="badge badge-info">
                                <?php echo (int) $offre['nb_candidatures']; ?> <?php echo e(t('candidates_count')); ?>
                            </span>
                        </div>

                        <div class="meta-pills">
                            <?php if (!empty($offre['ville'])): ?>
                                <span class="pill"><?php echo e($offre['ville']); ?></span>
                            <?php endif; ?>
                            <?php if (!empty($offre['duree'])): ?>
                                <span class="pill"><?php echo e($offre['duree']); ?></span>
                            <?php endif; ?>
                        </div>

                        <p class="offer-desc"><?php echo e($offre['description']); ?></p>

                        <div class="offer-card-foot">
                            <a class="btn btn-sm btn-secondary" href="edit_offer.php?id=<?php echo (int) $offre['id']; ?>">
                                <?php echo e(t('edit')); ?>
                            </a>

                            <form action="delete_offer.php" method="POST">
                                <?php echo nj_csrf_field(); ?>
                                <input type="hidden" name="offre_id" value="<?php echo (int) $offre['id']; ?>">
                                <button
                                    class="btn btn-sm btn-danger"
                                    type="submit"
                                    data-confirm-title="<?php echo e(t('confirm_delete_title')); ?>"
                                    data-confirm-message="<?php echo e(t('confirm_delete_msg')); ?>"
                                    data-confirm-variant="danger"
                                >
                                    <?php echo e(t('delete')); ?>
                                </button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>

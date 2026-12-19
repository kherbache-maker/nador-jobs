<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../config/db.php';

nj_require_role('etudiant');

$stmt = $pdo->prepare('SELECT id FROM profils_etudiants WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$profil = $stmt->fetch();
$studentId = (int) ($profil['id'] ?? 0);

// Map of offers the student already applied to
$appliedMap = [];
if ($studentId > 0) {
    $stmt = $pdo->prepare('SELECT offre_id, statut FROM candidatures WHERE etudiant_id = ?');
    $stmt->execute([$studentId]);
    foreach ($stmt->fetchAll() as $row) {
        $appliedMap[(int) $row['offre_id']] = $row['statut'];
    }
}

$recherche = trim($_GET['recherche'] ?? '');
$ville     = trim($_GET['ville'] ?? '');

$stmt = $pdo->prepare(
    "SELECT o.id, o.titre, o.description, o.ville, o.duree, o.created_at, ent.nom_societe
     FROM offres o
     JOIN profils_entreprises ent ON ent.id = o.entreprise_id
     WHERE (o.titre LIKE ? OR ent.nom_societe LIKE ? OR o.description LIKE ?)
       AND COALESCE(o.ville, '') LIKE ?
     ORDER BY o.created_at DESC"
);
$likeQ = '%' . $recherche . '%';
$stmt->execute([$likeQ, $likeQ, $likeQ, '%' . $ville . '%']);
$offres = $stmt->fetchAll();

// Collect unique cities for quick filter chips
$citiesRows = $pdo->query("SELECT DISTINCT ville FROM offres WHERE ville IS NOT NULL AND TRIM(ville) <> '' ORDER BY ville ASC")->fetchAll(PDO::FETCH_COLUMN);

$statusLabels = [
    'en_attente' => t('status_en_attente'),
    'accepte'    => t('status_accepte'),
    'refuse'     => t('status_refuse'),
];

$pageTitle = t('offers_title');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/navbar.php';
?>

<main class="page-shell">
    <div class="container">
        <div class="page-header reveal">
            <div>
                <div class="eyebrow"><?php echo e(t('student_space')); ?></div>
                <h1><?php echo e(t('offers_title')); ?></h1>
                <p><?php echo e(t('offers_sub')); ?></p>
            </div>
            <a class="btn btn-secondary" href="<?php echo e(nj_url('student/dashboard.php')); ?>">← <?php echo e(t('back')); ?></a>
        </div>

        <!-- Search & Live Filter Toolbar -->
        <div class="toolbar-card reveal">
            <form action="offers.php" method="GET" class="search-row">
                <div class="input-icon-wrap">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input
                        class="form-control"
                        type="text"
                        id="liveOfferSearch"
                        name="recherche"
                        placeholder="<?php echo e(t('search_placeholder')); ?>"
                        value="<?php echo e($recherche); ?>"
                    >
                </div>

                <div class="input-icon-wrap">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    <input
                        class="form-control"
                        type="text"
                        id="liveOfferCity"
                        name="ville"
                        placeholder="<?php echo e(t('city')); ?>"
                        value="<?php echo e($ville); ?>"
                    >
                </div>

                <button class="btn btn-primary" type="submit"><?php echo e(t('search_btn')); ?></button>
                <a class="btn btn-secondary" href="offers.php"><?php echo e(t('reset_filters')); ?></a>
            </form>

            <div class="filter-meta-row">
                <div class="chips-row">
                    <button type="button" class="chip<?php echo $ville === '' ? ' active' : ''; ?>" data-city-chip=""><?php echo e(t('all_cities')); ?></button>
                    <?php foreach ($citiesRows as $cName): ?>
                        <button type="button" class="chip<?php echo strcasecmp($ville, $cName) === 0 ? ' active' : ''; ?>" data-city-chip="<?php echo e($cName); ?>">
                            <?php echo e($cName); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <span class="results-count" id="liveOffersCount"><?php echo count($offres); ?> <?php echo e(t('offers_count_label')); ?></span>
            </div>
        </div>

        <?php if (count($offres) === 0): ?>
            <div class="empty-state reveal">
                <div class="empty-state-icon" aria-hidden="true">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                </div>
                <p><?php echo e(t('no_offers_search')); ?></p>
                <a class="btn btn-secondary" href="offers.php"><?php echo e(t('reset_filters')); ?></a>
            </div>
        <?php else: ?>
            <div class="offers-grid">
                <?php foreach ($offres as $offre): ?>
                    <?php
                        $offerId = (int) $offre['id'];
                        $appliedStatus = $appliedMap[$offerId] ?? null;
                        $initials = strtoupper(mb_substr($offre['nom_societe'] ?: 'NJ', 0, 2));
                        $searchBlob = trim($offre['titre'] . ' ' . $offre['nom_societe'] . ' ' . $offre['description'] . ' ' . ($offre['ville'] ?? ''));
                    ?>
                    <article
                        class="card card-hover offer-card reveal"
                        data-offer-card
                        data-search="<?php echo e($searchBlob); ?>"
                        data-city="<?php echo e($offre['ville'] ?? ''); ?>"
                    >
                        <div class="offer-card-head">
                            <div class="offer-title-group">
                                <div class="offer-avatar"><?php echo e($initials); ?></div>
                                <div>
                                    <h3><?php echo e($offre['titre']); ?></h3>
                                    <div class="offer-company"><?php echo e($offre['nom_societe']); ?></div>
                                </div>
                            </div>
                            <?php if ($appliedStatus !== null): ?>
                                <span class="badge badge-<?php echo e($appliedStatus); ?>">
                                    <?php echo e($statusLabels[$appliedStatus] ?? $appliedStatus); ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="meta-pills">
                            <?php if (!empty($offre['ville'])): ?>
                                <span class="pill">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                    <?php echo e($offre['ville']); ?>
                                </span>
                            <?php endif; ?>
                            <?php if (!empty($offre['duree'])): ?>
                                <span class="pill">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                    <?php echo e($offre['duree']); ?>
                                </span>
                            <?php endif; ?>
                            <span class="pill"><?php echo e(t('published_on')); ?> <?php echo e(nj_format_date($offre['created_at'])); ?></span>
                        </div>

                        <p class="offer-desc"><?php echo e($offre['description']); ?></p>

                        <div class="offer-card-foot">
                            <button
                                type="button"
                                class="btn btn-sm btn-secondary"
                                data-open-details
                                data-title="<?php echo e($offre['titre']); ?>"
                                data-company="<?php echo e($offre['nom_societe']); ?>"
                                data-city="<?php echo e($offre['ville'] ?? ''); ?>"
                                data-duration="<?php echo e($offre['duree'] ?? ''); ?>"
                                data-date="<?php echo e(nj_format_date($offre['created_at'])); ?>"
                                data-desc="<?php echo e($offre['description']); ?>"
                            >
                                <?php echo e(t('view_details')); ?>
                            </button>

                            <?php if ($appliedStatus !== null): ?>
                                <button type="button" class="btn btn-sm btn-applied" disabled>
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span><?php echo e(t('already_applied')); ?></span>
                                </button>
                            <?php else: ?>
                                <form action="apply.php" method="POST">
                                    <?php echo nj_csrf_field(); ?>
                                    <input type="hidden" name="offre_id" value="<?php echo $offerId; ?>">
                                    <button
                                        class="btn btn-sm btn-primary"
                                        type="submit"
                                        data-confirm-title="<?php echo e(t('confirm_apply_title')); ?>"
                                        data-confirm-message="<?php echo e(t('confirm_apply_msg')); ?>"
                                        data-confirm-variant="primary"
                                    >
                                        <?php echo e(t('apply_btn')); ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="empty-state" id="liveEmptyState" hidden style="margin-top: 20px;">
                <p><?php echo e(t('no_offers_search')); ?></p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>

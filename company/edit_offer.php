<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../config/db.php';

nj_require_role('entreprise');

$stmt = $pdo->prepare('SELECT id FROM profils_entreprises WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$profil = $stmt->fetch();
$idEntreprise = (int) ($profil['id'] ?? 0);

$idOffre = (int) ($_GET['id'] ?? $_POST['offre_id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM offres WHERE id = ? AND entreprise_id = ?');
$stmt->execute([$idOffre, $idEntreprise]);
$offre = $stmt->fetch();

if (!$offre) {
    header('Location: ' . nj_url('company/my_offers.php'));
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre       = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $ville       = trim($_POST['ville'] ?? '');
    $duree       = trim($_POST['duree'] ?? '');

    $offre['titre']       = $titre;
    $offre['description'] = $description;
    $offre['ville']       = $ville;
    $offre['duree']       = $duree;

    if (!nj_verify_csrf()) {
        $message = t('csrf_error');
    } elseif ($titre === '' || $description === '') {
        $message = t('offer_err_req');
    } else {
        $stmt = $pdo->prepare(
            'UPDATE offres SET titre = ?, description = ?, ville = ?, duree = ?
             WHERE id = ? AND entreprise_id = ?'
        );
        $stmt->execute([$titre, $description, $ville, $duree, $idOffre, $idEntreprise]);

        nj_set_flash('success', t('offer_updated'));
        header('Location: ' . nj_url('company/my_offers.php'));
        exit;
    }
}

$pageTitle = t('edit_offer_title');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/navbar.php';
?>

<main class="page-shell">
    <div class="container">
        <div class="page-header reveal">
            <div>
                <div class="eyebrow"><?php echo e(t('company_space')); ?></div>
                <h1><?php echo e(t('edit_offer_title')); ?></h1>
            </div>
            <a class="btn btn-secondary" href="<?php echo e(nj_url('company/my_offers.php')); ?>">← <?php echo e(t('back')); ?></a>
        </div>

        <div class="card form-card reveal">
            <?php if ($message !== ''): ?>
                <div class="alert alert-error" role="alert"><?php echo e($message); ?></div>
            <?php endif; ?>

            <form action="edit_offer.php" method="POST">
                <?php echo nj_csrf_field(); ?>
                <input type="hidden" name="offre_id" value="<?php echo (int) $offre['id']; ?>">

                <div class="form-group">
                    <label class="form-label" for="titre"><?php echo e(t('offer_title_lbl')); ?></label>
                    <input class="form-control" type="text" id="titre" name="titre" value="<?php echo e($offre['titre']); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description"><?php echo e(t('offer_desc_lbl')); ?></label>
                    <textarea class="form-control" id="description" name="description" rows="6" required><?php echo e($offre['description']); ?></textarea>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="ville"><?php echo e(t('city')); ?></label>
                        <input class="form-control" type="text" id="ville" name="ville" value="<?php echo e($offre['ville']); ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="duree"><?php echo e(t('offer_duration_lbl')); ?></label>
                        <input class="form-control" type="text" id="duree" name="duree" value="<?php echo e($offre['duree']); ?>">
                    </div>
                </div>

                <div class="form-actions">
                    <button class="btn btn-primary btn-lg" type="submit"><?php echo e(t('save')); ?></button>
                    <a class="btn btn-secondary btn-lg" href="<?php echo e(nj_url('company/my_offers.php')); ?>"><?php echo e(t('cancel')); ?></a>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../config/db.php';

nj_require_role('entreprise');

$stmt = $pdo->prepare('SELECT id FROM profils_entreprises WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$profil = $stmt->fetch();
$idEntreprise = (int) ($profil['id'] ?? 0);

$message = '';
$form = ['titre' => '', 'description' => '', 'ville' => '', 'duree' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['titre']       = trim($_POST['titre'] ?? '');
    $form['description'] = trim($_POST['description'] ?? '');
    $form['ville']       = trim($_POST['ville'] ?? '');
    $form['duree']       = trim($_POST['duree'] ?? '');

    if (!nj_verify_csrf()) {
        $message = t('csrf_error');
    } elseif ($form['titre'] === '' || $form['description'] === '') {
        $message = t('offer_err_req');
    } else {
        $stmt = $pdo->prepare('INSERT INTO offres (entreprise_id, titre, description, ville, duree) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$idEntreprise, $form['titre'], $form['description'], $form['ville'], $form['duree']]);
        nj_set_flash('success', t('offer_published'));
        header('Location: ' . nj_url('company/my_offers.php'));
        exit;
    }
}

$pageTitle = t('add_offer_title');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/navbar.php';
?>

<main class="page-shell">
    <div class="container">
        <div class="page-header reveal">
            <div>
                <div class="eyebrow"><?php echo e(t('company_space')); ?></div>
                <h1><?php echo e(t('add_offer_title')); ?></h1>
                <p><?php echo e(t('add_offer_sub')); ?></p>
            </div>
            <a class="btn btn-secondary" href="<?php echo e(nj_url('company/dashboard.php')); ?>">← <?php echo e(t('back')); ?></a>
        </div>

        <div class="card form-card reveal">
            <?php if ($message !== ''): ?>
                <div class="alert alert-error" role="alert"><?php echo e($message); ?></div>
            <?php endif; ?>

            <form action="add_offer.php" method="POST">
                <?php echo nj_csrf_field(); ?>

                <div class="form-group">
                    <label class="form-label" for="titre"><?php echo e(t('offer_title_lbl')); ?></label>
                    <input class="form-control" type="text" id="titre" name="titre" value="<?php echo e($form['titre']); ?>" placeholder="<?php echo e(t('offer_title_ph')); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description"><?php echo e(t('offer_desc_lbl')); ?></label>
                    <textarea class="form-control" id="description" name="description" rows="6" placeholder="<?php echo e(t('offer_desc_ph')); ?>" required><?php echo e($form['description']); ?></textarea>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="ville"><?php echo e(t('city')); ?></label>
                        <input class="form-control" type="text" id="ville" name="ville" value="<?php echo e($form['ville']); ?>" placeholder="<?php echo e(t('city_ph')); ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="duree"><?php echo e(t('offer_duration_lbl')); ?></label>
                        <input class="form-control" type="text" id="duree" name="duree" value="<?php echo e($form['duree']); ?>" placeholder="<?php echo e(t('offer_duration_ph')); ?>">
                    </div>
                </div>

                <div class="form-actions">
                    <button class="btn btn-primary btn-lg" type="submit"><?php echo e(t('publish_btn')); ?></button>
                    <a class="btn btn-secondary btn-lg" href="<?php echo e(nj_url('company/dashboard.php')); ?>"><?php echo e(t('cancel')); ?></a>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>

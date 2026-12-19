<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../config/db.php';

$message = '';
$form = ['nom_societe' => '', 'secteur' => '', 'ville' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['nom_societe'] = trim($_POST['nom_societe'] ?? '');
    $form['secteur']     = trim($_POST['secteur'] ?? '');
    $form['ville']       = trim($_POST['ville'] ?? '');
    $form['email']       = trim($_POST['email'] ?? '');
    $motDePasse          = $_POST['mot_de_passe'] ?? '';

    if (!nj_verify_csrf()) {
        $message = t('csrf_error');
    } elseif ($form['nom_societe'] === '') {
        $message = t('err_company_req');
    } elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $message = t('err_email_invalid');
    } elseif (strlen($motDePasse) < 8) {
        $message = t('err_pw_short');
    } else {
        $hash = password_hash($motDePasse, PASSWORD_DEFAULT);

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare('INSERT INTO users (email, mot_de_passe, role) VALUES (?, ?, ?)');
            $stmt->execute([$form['email'], $hash, 'entreprise']);
            $userId = (int) $pdo->lastInsertId();

            $stmt = $pdo->prepare('INSERT INTO profils_entreprises (user_id, nom_societe, secteur, ville) VALUES (?, ?, ?, ?)');
            $stmt->execute([$userId, $form['nom_societe'], $form['secteur'], $form['ville']]);

            $pdo->commit();
            nj_set_flash('success', t('account_created'));
            header('Location: ' . nj_url('auth/login.php'));
            exit;
        } catch (PDOException $err) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ((string) $err->getCode() === '23000') {
                $message = t('err_email_exists');
            } else {
                error_log('Company register error: ' . $err->getMessage());
                $message = t('db_error');
            }
        }
    }
}

$pageTitle = t('reg_company_title');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/navbar.php';
?>

<main class="auth-page">
    <div class="container">
        <div class="auth-shell reveal">
            <aside class="auth-aside">
                <div class="auth-aside-body">
                    <span class="brand-icon" style="width:48px;height:48px;border-radius:14px;" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="2" width="16" height="20" rx="2"></rect>
                            <path d="M9 22v-4h6v4"></path>
                        </svg>
                    </span>
                    <h2><?php echo e(t('reg_company_title')); ?></h2>
                    <p><?php echo e(t('reg_company_sub')); ?></p>
                </div>

                <div class="auth-features">
                    <div class="auth-feature">
                        <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></span>
                        <?php echo e(t('preview_card_1')); ?>
                    </div>
                    <div class="auth-feature">
                        <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></span>
                        <?php echo e(t('preview_card_2')); ?>
                    </div>
                    <div class="auth-feature">
                        <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></span>
                        <?php echo e(t('preview_card_3')); ?>
                    </div>
                </div>
            </aside>

            <section class="auth-form-panel">
                <h1><?php echo e(t('reg_company_title')); ?></h1>
                <p class="auth-sub"><?php echo e(t('reg_company_sub')); ?></p>

                <?php if ($message !== ''): ?>
                    <div class="alert alert-error" role="alert"><?php echo e($message); ?></div>
                <?php endif; ?>

                <form action="register_company.php" method="POST">
                    <?php echo nj_csrf_field(); ?>

                    <div class="form-group">
                        <label class="form-label" for="nom_societe"><?php echo e(t('company_name')); ?></label>
                        <input class="form-control" type="text" id="nom_societe" name="nom_societe" value="<?php echo e($form['nom_societe']); ?>" placeholder="<?php echo e(t('company_name_ph')); ?>" required>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="secteur"><?php echo e(t('sector')); ?></label>
                            <input class="form-control" type="text" id="secteur" name="secteur" value="<?php echo e($form['secteur']); ?>" placeholder="<?php echo e(t('sector_ph')); ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="ville"><?php echo e(t('city')); ?></label>
                            <input class="form-control" type="text" id="ville" name="ville" value="<?php echo e($form['ville']); ?>" placeholder="<?php echo e(t('city_ph')); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email"><?php echo e(t('email')); ?></label>
                        <input class="form-control" type="email" id="email" name="email" value="<?php echo e($form['email']); ?>" placeholder="<?php echo e(t('email_ph')); ?>" autocomplete="email" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="mot_de_passe"><?php echo e(t('password')); ?></label>
                        <div class="pw-wrap">
                            <input class="form-control" type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" data-strength="true" placeholder="<?php echo e(t('password_ph')); ?>" autocomplete="new-password" required>
                            <button type="button" class="pw-toggle" aria-label="<?php echo e(t('show_pw')); ?>"></button>
                        </div>
                        <span class="form-hint"><?php echo e(t('pw_hint')); ?></span>
                    </div>

                    <button class="btn btn-primary btn-lg btn-block" type="submit"><?php echo e(t('signup_btn')); ?></button>
                </form>

                <div class="auth-switch">
                    <p><?php echo e(t('have_account')); ?> <a href="<?php echo e(nj_url('auth/login.php')); ?>"><?php echo e(t('login_btn')); ?></a></p>
                    <div class="auth-switch-links">
                        <a href="<?php echo e(nj_url('auth/register_student.php')); ?>"><?php echo e(t('reg_student_title')); ?></a>
                    </div>
                </div>
            </section>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>

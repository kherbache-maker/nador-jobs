<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../config/db.php';

if (isset($_SESSION['user_id'])) {
    if (($_SESSION['role'] ?? '') === 'entreprise') {
        header('Location: ' . nj_url('company/dashboard.php'));
        exit;
    } elseif (($_SESSION['role'] ?? '') === 'etudiant') {
        header('Location: ' . nj_url('student/dashboard.php'));
        exit;
    }
}

$message = '';
$emailValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailValue = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if (!nj_verify_csrf()) {
        $message = t('csrf_error');
    } else {
        $requete = $pdo->prepare('SELECT id, email, mot_de_passe, role FROM users WHERE email = ?');
        $requete->execute([$emailValue]);
        $utilisateur = $requete->fetch();

        if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $utilisateur['id'];
            $_SESSION['role']    = $utilisateur['role'];

            if ($utilisateur['role'] === 'entreprise') {
                header('Location: ' . nj_url('company/dashboard.php'));
                exit;
            } elseif ($utilisateur['role'] === 'etudiant') {
                header('Location: ' . nj_url('student/dashboard.php'));
                exit;
            } else {
                session_unset();
                $message = t('admin_unavailable');
            }
        } else {
            $message = t('login_error');
        }
    }
}

$pageTitle = t('login_title');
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
                            <rect x="2" y="7" width="20" height="14" rx="3"></rect>
                            <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path>
                            <path d="M2 13h20"></path>
                        </svg>
                    </span>
                    <h2><?php echo e(t('auth_aside_title')); ?></h2>
                    <p><?php echo e(t('auth_aside_desc')); ?></p>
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
                <h1><?php echo e(t('login_title')); ?></h1>
                <p class="auth-sub"><?php echo e(t('login_subtitle')); ?></p>

                <?php if ($message !== ''): ?>
                    <div class="alert alert-error" role="alert"><?php echo e($message); ?></div>
                <?php endif; ?>

                <form action="login.php" method="POST" novalidate>
                    <?php echo nj_csrf_field(); ?>

                    <div class="form-group">
                        <label class="form-label" for="email"><?php echo e(t('email')); ?></label>
                        <input
                            class="form-control"
                            type="email"
                            id="email"
                            name="email"
                            value="<?php echo e($emailValue); ?>"
                            placeholder="<?php echo e(t('email_ph')); ?>"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="mot_de_passe"><?php echo e(t('password')); ?></label>
                        <div class="pw-wrap">
                            <input
                                class="form-control"
                                type="password"
                                id="mot_de_passe"
                                name="mot_de_passe"
                                placeholder="<?php echo e(t('password_ph')); ?>"
                                autocomplete="current-password"
                                required
                            >
                            <button type="button" class="pw-toggle" aria-label="<?php echo e(t('show_pw')); ?>"></button>
                        </div>
                    </div>

                    <button class="btn btn-primary btn-lg btn-block" type="submit"><?php echo e(t('login_btn')); ?></button>
                </form>

                <div class="auth-switch">
                    <p><?php echo e(t('no_account')); ?></p>
                    <div class="auth-switch-links">
                        <a href="<?php echo e(nj_url('auth/register_student.php')); ?>"><?php echo e(t('reg_student_title')); ?></a>
                        <span>·</span>
                        <a href="<?php echo e(nj_url('auth/register_company.php')); ?>"><?php echo e(t('reg_company_title')); ?></a>
                    </div>
                </div>
            </section>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>

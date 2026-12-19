<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../config/db.php';

nj_require_role('etudiant');

$stmt = $pdo->prepare('SELECT cv_fichier FROM profils_etudiants WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$profil = $stmt->fetch();
$currentCv = $profil['cv_fichier'] ?? null;

$message = '';
$messageType = 'error';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!nj_verify_csrf()) {
        $message = t('csrf_error');
    } elseif (!isset($_FILES['cv']) || $_FILES['cv']['error'] !== UPLOAD_ERR_OK) {
        $message = t('cv_err_none');
    } elseif ($_FILES['cv']['size'] > 2 * 1024 * 1024) {
        $message = t('cv_err_size');
    } else {
        $info = new finfo(FILEINFO_MIME_TYPE);
        $type = $info->file($_FILES['cv']['tmp_name']);

        if ($type !== 'application/pdf') {
            $message = t('cv_err_type');
        } else {
            $uploadDir = __DIR__ . '/../uploads/cv/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $newFile = bin2hex(random_bytes(16)) . '.pdf';
            $dest = $uploadDir . $newFile;

            if (!move_uploaded_file($_FILES['cv']['tmp_name'], $dest)) {
                $message = t('cv_err_move');
            } else {
                // Remove old CV file safely if it existed
                if ($currentCv) {
                    $oldPath = $uploadDir . basename($currentCv);
                    if (is_file($oldPath) && $oldPath !== $dest) {
                        @unlink($oldPath);
                    }
                }

                $stmt = $pdo->prepare('UPDATE profils_etudiants SET cv_fichier = ? WHERE user_id = ?');
                $stmt->execute([$newFile, $_SESSION['user_id']]);

                nj_set_flash('success', t('cv_success'));
                header('Location: ' . nj_url('student/upload_cv.php'));
                exit;
            }
        }
    }
}

$pageTitle = t('upload_cv_title');
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/navbar.php';
?>

<main class="page-shell">
    <div class="container">
        <div class="page-header reveal">
            <div>
                <div class="eyebrow"><?php echo e(t('student_space')); ?></div>
                <h1><?php echo e(t('upload_cv_title')); ?></h1>
                <p><?php echo e(t('upload_cv_sub')); ?></p>
            </div>
            <a class="btn btn-secondary" href="<?php echo e(nj_url('student/dashboard.php')); ?>">← <?php echo e(t('back')); ?></a>
        </div>

        <div class="card form-card reveal">
            <?php if ($currentCv): ?>
                <div class="cv-current-card">
                    <div class="cv-current-info">
                        <div class="cv-file-icon">PDF</div>
                        <div>
                            <strong><?php echo e(t('current_cv')); ?></strong>
                            <div class="form-hint"><?php echo e(t('cv_uploaded')); ?></div>
                        </div>
                    </div>
                    <a class="btn btn-sm btn-success" href="<?php echo e(nj_url('view_cv.php')); ?>" target="_blank" rel="noopener">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <span><?php echo e(t('view_cv')); ?></span>
                    </a>
                </div>
            <?php endif; ?>

            <?php if ($message !== ''): ?>
                <div class="alert alert-<?php echo e($messageType); ?>" role="alert"><?php echo e($message); ?></div>
            <?php endif; ?>

            <form action="upload_cv.php" method="POST" enctype="multipart/form-data">
                <?php echo nj_csrf_field(); ?>

                <div class="dropzone" id="cvDropzone">
                    <input type="file" id="cv" name="cv" accept="application/pdf,.pdf" required>
                    <div class="dropzone-icon" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                    </div>
                    <h3><?php echo e(t('dropzone_title')); ?></h3>
                    <p><?php echo e(t('dropzone_sub')); ?></p>
                    <div class="dropzone-file" id="cvFilePreview" hidden></div>
                </div>

                <div class="form-actions">
                    <button class="btn btn-primary btn-lg" type="submit"><?php echo e(t('upload_btn')); ?></button>
                    <a class="btn btn-secondary btn-lg" href="<?php echo e(nj_url('student/dashboard.php')); ?>"><?php echo e(t('cancel')); ?></a>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>

<?php
/**
 * Secure CV Viewer (checks authentication and ownership before serving PDF)
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . nj_url('auth/login.php'));
    exit;
}

$role = $_SESSION['role'] ?? '';
$filename = null;

if ($role === 'etudiant') {
    $stmt = $pdo->prepare('SELECT cv_fichier FROM profils_etudiants WHERE user_id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $row = $stmt->fetch();
    $filename = $row['cv_fichier'] ?? null;
} elseif ($role === 'entreprise') {
    $studentId = (int) ($_GET['student_id'] ?? 0);
    if ($studentId <= 0) {
        http_response_code(400);
        exit('Invalid request');
    }

    $stmt = $pdo->prepare(
        'SELECT pe.cv_fichier
         FROM profils_etudiants pe
         JOIN candidatures c ON c.etudiant_id = pe.id
         JOIN offres o ON o.id = c.offre_id
         JOIN profils_entreprises ent ON ent.id = o.entreprise_id
         WHERE pe.id = ? AND ent.user_id = ?
         LIMIT 1'
    );
    $stmt->execute([$studentId, $_SESSION['user_id']]);
    $row = $stmt->fetch();
    $filename = $row['cv_fichier'] ?? null;
} else {
    http_response_code(403);
    exit('Forbidden');
}

if (!$filename) {
    http_response_code(404);
    exit('CV not found');
}

$safeName = basename($filename);
$fullPath = __DIR__ . '/uploads/cv/' . $safeName;

if (!is_file($fullPath)) {
    http_response_code(404);
    exit('File not found');
}

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="cv-' . $safeName . '"');
header('Content-Length: ' . filesize($fullPath));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=0, must-revalidate');
readfile($fullPath);
exit;

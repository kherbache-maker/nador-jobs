<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../config/db.php';

nj_require_role('etudiant');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . nj_url('student/offers.php'));
    exit;
}

if (!nj_verify_csrf()) {
    nj_set_flash('error', t('csrf_error'));
    header('Location: ' . nj_url('student/offers.php'));
    exit;
}

$idOffre = (int) ($_POST['offre_id'] ?? 0);

// Ensure offer exists
$checkOffer = $pdo->prepare('SELECT id FROM offres WHERE id = ?');
$checkOffer->execute([$idOffre]);
if (!$checkOffer->fetch()) {
    nj_set_flash('error', t('apply_not_found'));
    header('Location: ' . nj_url('student/offers.php'));
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM profils_etudiants WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$profil = $stmt->fetch();
$idEtudiant = (int) ($profil['id'] ?? 0);

try {
    $stmt = $pdo->prepare('INSERT INTO candidatures (offre_id, etudiant_id) VALUES (?, ?)');
    $stmt->execute([$idOffre, $idEtudiant]);
    nj_set_flash('success', t('apply_success'));
} catch (PDOException $erreur) {
    if ((string) $erreur->getCode() === '23000') {
        nj_set_flash('warning', t('apply_duplicate'));
    } else {
        error_log('Apply error: ' . $erreur->getMessage());
        nj_set_flash('error', t('db_error'));
    }
}

header('Location: ' . nj_url('student/offers.php'));
exit;

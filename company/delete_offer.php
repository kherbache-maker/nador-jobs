<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../config/db.php';

nj_require_role('entreprise');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . nj_url('company/my_offers.php'));
    exit;
}

if (!nj_verify_csrf()) {
    nj_set_flash('error', t('csrf_error'));
    header('Location: ' . nj_url('company/my_offers.php'));
    exit;
}

$idOffre = (int) ($_POST['offre_id'] ?? 0);

$stmt = $pdo->prepare('SELECT id FROM profils_entreprises WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$profil = $stmt->fetch();
$idEntreprise = (int) ($profil['id'] ?? 0);

$stmt = $pdo->prepare('DELETE FROM offres WHERE id = ? AND entreprise_id = ?');
$stmt->execute([$idOffre, $idEntreprise]);

nj_set_flash('success', t('offer_deleted'));
header('Location: ' . nj_url('company/my_offers.php'));
exit;

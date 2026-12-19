<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../config/db.php';

nj_require_role('entreprise');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . nj_url('company/candidatures.php'));
    exit;
}

if (!nj_verify_csrf()) {
    nj_set_flash('error', t('csrf_error'));
    header('Location: ' . nj_url('company/candidatures.php'));
    exit;
}

$idCandidature = (int) ($_POST['candidature_id'] ?? 0);
$nouveauStatut = $_POST['statut'] ?? '';

if (!in_array($nouveauStatut, ['accepte', 'refuse'], true)) {
    header('Location: ' . nj_url('company/candidatures.php'));
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM profils_entreprises WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$profil = $stmt->fetch();
$idEntreprise = (int) ($profil['id'] ?? 0);

$stmt = $pdo->prepare(
    'UPDATE candidatures
     JOIN offres ON candidatures.offre_id = offres.id
     SET candidatures.statut = ?
     WHERE candidatures.id = ? AND offres.entreprise_id = ?'
);
$stmt->execute([$nouveauStatut, $idCandidature, $idEntreprise]);

nj_set_flash('success', t('status_updated'));
header('Location: ' . nj_url('company/candidatures.php'));
exit;

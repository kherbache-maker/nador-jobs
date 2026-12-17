<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entreprise') {
        header('Location: ../auth/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
   header('Location: candidatures.php');
    exit;
}

$id_candidature = (int) $_POST['candidature_id'];
$nouveau_statut = $_POST['statut'];

if (!in_array($nouveau_statut, ['accepte', 'refuse'])) {
header('Location: candidatures.php');
    exit;
}

$requete = $pdo->prepare('SELECT id FROM profils_entreprises WHERE user_id = ?');
$requete->execute([$_SESSION['user_id']]);
$profil = $requete->fetch();
$id_entreprise = $profil['id'];

$requete = $pdo->prepare(
    'UPDATE candidatures
     JOIN offres ON candidatures.offre_id = offres.id
     SET candidatures.statut = ?
     WHERE candidatures.id = ? AND offres.entreprise_id = ?'
);
$requete->execute([$nouveau_statut, $id_candidature, $id_entreprise]);

header('Location: candidatures.php');
exit;
<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entreprise') {
  header('Location: ../auth/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: my_offers.php');
    exit;
}

$id_offre = (int) $_POST['offre_id'];

$requete = $pdo->prepare('SELECT id FROM profils_entreprises WHERE user_id = ?');
$requete->execute([$_SESSION['user_id']]);
$profil = $requete->fetch();
$id_entreprise = $profil['id'];

$requete = $pdo->prepare('DELETE FROM offres WHERE id = ? AND entreprise_id = ?');
$requete->execute([$id_offre, $id_entreprise]);

header('Location: my_offers.php');
exit;
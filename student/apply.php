<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'etudiant') {
   header('Location: ../auth/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: offers.php');
    exit;
}

$id_offre = (int) $_POST['offre_id'];

$requete = $pdo->prepare('SELECT id FROM profils_etudiants WHERE user_id = ?');
$requete->execute([$_SESSION['user_id']]);
$profil = $requete->fetch();
$id_etudiant = $profil['id'];

try {
    $requete = $pdo->prepare('INSERT INTO candidatures (offre_id, etudiant_id) VALUES (?, ?)');
    $requete->execute([$id_offre, $id_etudiant]);
    header('Location: offers.php?statut=ok');
} catch (PDOException $erreur) {
    if ($erreur->getCode() == 23000) {
        header('Location: offers.php?statut=deja');
    } else {
        throw $erreur;
    }
}
exit;
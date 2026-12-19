<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entreprise') {
    header('Location: ../auth/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace étudiant</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body><?php include '../includes/navbar.php'; ?>
    <h1>Espace entreprise</h1>
    <p>Bienvenue sur votre espace.</p>
    <a href="add_offer.php">Chercher des offres</a>
    <a href="my_offers.php">Mon CV</a>
    <a href="candidatures.php">Mes candidatures</a>
    <a href="../auth/logout.php">Se déconnecter</a>
<script src="../assets/js/app.js"></script></body>
</html>
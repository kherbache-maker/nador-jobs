<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entreprise') {
    header('Location: ../auth/login.php');
    exit;
}
?>

<h1>Espace entreprise</h1>
<p>Bienvenue sur votre espace.</p>
<a href="add_offer.php">Publier une offre</a>
<a href="my_offers.php">Mes offres</a>
<a href="candidatures.php">Voir les candidatures</a>
<a href="../auth/logout.php">Se déconnecter</a>
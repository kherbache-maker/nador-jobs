<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'etudiant') {
   header('Location: ../auth/login.php');
    exit;
}
?>

<h1>Espace étudiant</h1>
<p>Bienvenue sur votre espace.</p>
<a href="offers.php">Chercher des offres</a>
<a href="upload_cv.php">Mon CV</a>
<a href="my_candidatures.php">Mes candidatures</a>
<a href="../auth/logout.php">Se déconnecter</a>
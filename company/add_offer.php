<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entreprise') {
    header('Location: ../auth/login.php');
    exit;
}

$message = '';


$requete = $pdo->prepare('SELECT id FROM profils_entreprises WHERE user_id = ?');
$requete->execute([$_SESSION['user_id']]);
$profil = $requete->fetch();
$id_entreprise = $profil['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $ville = trim($_POST['ville']);
    $duree = trim($_POST['duree']);

    if ($titre === '' || $description === '') {
        $message = 'Le titre et la description sont obligatoires';
    } else {
        $requete = $pdo->prepare('INSERT INTO offres (entreprise_id, titre, description, ville, duree) VALUES (?, ?, ?, ?, ?)');
        $requete->execute([$id_entreprise, $titre, $description, $ville, $duree]);
        $message = 'Offre publiée avec succès';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Publier une offre</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body><?php include '../includes/navbar.php'; ?>
    <h1>Publier une offre</h1>

    <?php if ($message !== ''): ?><div class="alert"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

    <form action="add_offer.php" method="POST">

        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5" required></textarea>

        <label for="ville">Ville</label>
        <input type="text" id="ville" name="ville">

        <label for="duree">Durée</label>
        <input type="text" id="duree" name="duree" placeholder="Ex : 1 mois">

        <button type="submit">Publier</button>

    </form>

   <a href="dashboard.php">Retour</a>
</html>
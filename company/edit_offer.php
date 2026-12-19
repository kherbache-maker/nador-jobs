<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entreprise') {
   header('Location: ../auth/login.php');
    exit;
}

$requete = $pdo->prepare('SELECT id FROM profils_entreprises WHERE user_id = ?');
$requete->execute([$_SESSION['user_id']]);
$profil = $requete->fetch();
$id_entreprise = $profil['id'];

$id_offre = (int) ($_GET['id'] ?? $_POST['offre_id'] ?? 0);

$requete = $pdo->prepare('SELECT * FROM offres WHERE id = ? AND entreprise_id = ?');
$requete->execute([$id_offre, $id_entreprise]);
$offre = $requete->fetch();

if (!$offre) {
    header('Location: my_offers.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $ville = trim($_POST['ville']);
    $duree = trim($_POST['duree']);

    if ($titre === '' || $description === '') {
        $message = 'Le titre et la description sont obligatoires';
    } else {
        $requete = $pdo->prepare(
            'UPDATE offres SET titre = ?, description = ?, ville = ?, duree = ?
             WHERE id = ? AND entreprise_id = ?'
        );
        $requete->execute([$titre, $description, $ville, $duree, $id_offre, $id_entreprise]);

        header('Location: my_offers.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier l'offre</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body><?php include '../includes/navbar.php'; ?>
    <h1>Modifier l'offre</h1>

    <?php if ($message !== ''): ?><div class="alert"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

    <form action="edit_offer.php" method="POST">
        <input type="hidden" name="offre_id" value="<?php echo $offre['id']; ?>">

        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" value="<?php echo htmlspecialchars($offre['titre']); ?>" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5" required><?php echo htmlspecialchars($offre['description']); ?></textarea>

        <label for="ville">Ville</label>
        <input type="text" id="ville" name="ville" value="<?php echo htmlspecialchars($offre['ville']); ?>">

        <label for="duree">Durée</label>
        <input type="text" id="duree" name="duree" value="<?php echo htmlspecialchars($offre['duree']); ?>">

        <button type="submit">Enregistrer</button>
    </form>

    <a href="my_offers.php">Annuler</a>
<script src="../assets/js/app.js"></script></body>
</html>
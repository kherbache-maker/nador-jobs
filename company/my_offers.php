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

$requete = $pdo->prepare('SELECT * FROM offres WHERE entreprise_id = ? ORDER BY created_at DESC');
$requete->execute([$id_entreprise]);
$offres = $requete->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes offres</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body><?php include '../includes/navbar.php'; ?>
    <h1>Mes offres</h1>

    <?php if (count($offres) === 0): ?>
        <p>Vous n'avez publié aucune offre.</p>
    <?php endif; ?>

    <?php foreach ($offres as $offre): ?>
               <div class="card">
            <h3><?php echo htmlspecialchars($offre['titre']); ?></h3>
            <p><?php echo htmlspecialchars($offre['ville']); ?>
               - <?php echo htmlspecialchars($offre['duree']); ?></p>

            <a href="edit_offer.php?id=<?php echo $offre['id']; ?>">Modifier</a>

            <form action="delete_offer.php" method="POST">
                <input type="hidden" name="offre_id" value="<?php echo $offre['id']; ?>">
                <button type="submit" onclick="return confirm('Supprimer cette offre ?');">Supprimer</button>
            </form>
        </div>
        <hr>
    <?php endforeach; ?>

  <a href="dashboard.php">Retour</a>
<script src="../assets/js/app.js"></script></body>
</html>
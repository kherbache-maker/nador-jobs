<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'etudiant') {
    header('Location: ../auth/login.php');
    exit;
}
$recherche = trim($_GET['recherche'] ?? '');
$ville = trim($_GET['ville'] ?? '');
$statut = $_GET['statut'] ?? '';

$requete = $pdo->prepare(
    'SELECT offres.id, offres.titre, offres.description, offres.ville, offres.duree, profils_entreprises.nom_societe
     FROM offres
     JOIN profils_entreprises ON offres.entreprise_id = profils_entreprises.id
     WHERE offres.titre LIKE ? AND offres.ville LIKE ?
     ORDER BY offres.created_at DESC'
);
$requete->execute(['%' . $recherche . '%', '%' . $ville . '%']);
$offres = $requete->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Offres</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body><?php include '../includes/navbar.php'; ?>
    <h1>Offres de stage</h1>

        <?php if ($statut === 'ok'): ?>
        <div class="alert">Candidature envoyée avec succès</div>
    <?php elseif ($statut === 'deja'): ?>
        <div class="alert">Vous avez déjà postulé à cette offre</div>
    <?php endif; ?>

    <form action="offers.php" method="GET">
        <input type="text" name="recherche" placeholder="Titre (ex : web)" value="<?php echo htmlspecialchars($recherche); ?>">
        <input type="text" name="ville" placeholder="Ville" value="<?php echo htmlspecialchars($ville); ?>">
        <button type="submit">Rechercher</button>
    </form>

    <?php if (count($offres) === 0): ?>
        <p>Aucune offre trouvée.</p>
    <?php endif; ?>

    <?php foreach ($offres as $offre): ?>
               <div class="card">
            <h3><?php echo htmlspecialchars($offre['titre']); ?></h3>
            <p><strong><?php echo htmlspecialchars($offre['nom_societe']); ?></strong>
               - <?php echo htmlspecialchars($offre['ville']); ?>
               - <?php echo htmlspecialchars($offre['duree']); ?></p>
            <p><?php echo htmlspecialchars($offre['description']); ?></p>
              <form action="apply.php" method="POST">
                <input type="hidden" name="offre_id" value="<?php echo $offre['id']; ?>">
                <button type="submit">Postuler</button>
            </form>
        </div>
        <hr>
    <?php endforeach; ?>

   <a href="dashboard.php">Retour</a>
<script src="../assets/js/app.js"></script></body>
</html>
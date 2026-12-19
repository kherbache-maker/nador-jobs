<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'etudiant') {
    header('Location: ../auth/login.php');
    exit;
}

$requete = $pdo->prepare('SELECT id FROM profils_etudiants WHERE user_id = ?');
$requete->execute([$_SESSION['user_id']]);
$profil = $requete->fetch();
$id_etudiant = $profil['id'];

$requete = $pdo->prepare(
    'SELECT candidatures.statut, candidatures.created_at,
            offres.titre, offres.ville, offres.duree,
            profils_entreprises.nom_societe
     FROM candidatures
     JOIN offres ON candidatures.offre_id = offres.id
     JOIN profils_entreprises ON offres.entreprise_id = profils_entreprises.id
     WHERE candidatures.etudiant_id = ?
     ORDER BY candidatures.created_at DESC'
);
$requete->execute([$id_etudiant]);
$candidatures = $requete->fetchAll();

$etiquettes = ['en_attente' => 'En attente', 'accepte' => 'Acceptée', 'refuse' => 'Refusée'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes candidatures</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body><?php include '../includes/navbar.php'; ?>
    <h1>Mes candidatures</h1>

    <?php if (count($candidatures) === 0): ?>
        <p>Vous n'avez encore postulé à aucune offre.</p>
    <?php endif; ?>

    <?php foreach ($candidatures as $candidature): ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($candidature['titre']); ?></h3>
            <p><?php echo htmlspecialchars($candidature['nom_societe']); ?>
               - <?php echo htmlspecialchars($candidature['ville']); ?>
               - <?php echo htmlspecialchars($candidature['duree']); ?></p>
            <p>Envoyée le : <?php echo htmlspecialchars($candidature['created_at']); ?></p>
            <p>Statut : <span class="badge badge-<?php echo $candidature['statut']; ?>"><?php echo $etiquettes[$candidature['statut']]; ?></span></p>
        </div>
    <?php endforeach; ?>

    <a href="dashboard.php">Retour</a>
<script src="../assets/js/app.js"></script></body>
</html>
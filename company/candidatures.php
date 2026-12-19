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

$requete = $pdo->prepare(
    'SELECT candidatures.id, candidatures.statut,
            offres.titre,
            profils_etudiants.nom, profils_etudiants.filiere, profils_etudiants.ville, profils_etudiants.cv_fichier
     FROM candidatures
     JOIN offres ON candidatures.offre_id = offres.id
     JOIN profils_etudiants ON candidatures.etudiant_id = profils_etudiants.id
     WHERE offres.entreprise_id = ?
     ORDER BY candidatures.created_at DESC'
);
$requete->execute([$id_entreprise]);
$candidatures = $requete->fetchAll();
$etiquettes = ['en_attente' => 'En attente', 'accepte' => 'Acceptée', 'refuse' => 'Refusée'];
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Candidatures</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body><?php include '../includes/navbar.php'; ?>
    <h1>Candidatures reçues</h1>

    <?php if (count($candidatures) === 0): ?>
        <p>Aucune candidature pour le moment.</p>
    <?php endif; ?>

    <?php foreach ($candidatures as $candidature): ?>
              <div class="card">
            <h3><?php echo htmlspecialchars($candidature['nom']); ?></h3>
            <p>Offre : <?php echo htmlspecialchars($candidature['titre']); ?></p>
            <p>Filière : <?php echo htmlspecialchars($candidature['filiere']); ?>
               - Ville : <?php echo htmlspecialchars($candidature['ville']); ?></p>

            <?php if ($candidature['cv_fichier']): ?>
                <p><a href="../uploads/cv/<?php echo htmlspecialchars($candidature['cv_fichier']); ?>" target="_blank">Voir le CV</a></p>
            <?php else: ?>
                <p>Pas de CV envoyé</p>
            <?php endif; ?>

            <p>Statut : <span class="badge badge-<?php echo $candidature['statut']; ?>"><?php echo $etiquettes[$candidature['statut']]; ?></span></p>

            <?php if ($candidature['statut'] === 'en_attente'): ?>
                <form action="update_status.php" method="POST">
                    <input type="hidden" name="candidature_id" value="<?php echo $candidature['id']; ?>">
                    <button type="submit" name="statut" value="accepte">Accepter</button>
                    <button type="submit" name="statut" value="refuse">Refuser</button>
                </form>
            <?php endif; ?>
        </div>
        <hr>
    <?php endforeach; ?>

  <a href="dashboard.php">Retour</a>
<script src="../assets/js/app.js"></script></body>
</html>
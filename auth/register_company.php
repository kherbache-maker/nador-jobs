<?php
require '../config/db.php';;

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom_societe = trim($_POST['nom_societe']);
    $secteur = trim($_POST['secteur']);
    $ville = trim($_POST['ville']);
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];

       if ($nom_societe === '') {
        $message = 'Le nom de l\'entreprise est obligatoire';
    } elseif (strlen($mot_de_passe) < 8) {
        $message = 'Mot de passe trop court (8 caractères minimum)';
    } else {
        $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

        try {
            $pdo->beginTransaction();

           $requete = $pdo->prepare('INSERT INTO users (email, mot_de_passe, role) VALUES (?, ?, ?)');
               $requete->execute([$email, $mot_de_passe_hash, 'entreprise']);

            $user_id = $pdo->lastInsertId();

                     $requete = $pdo->prepare('INSERT INTO profils_entreprises (user_id, nom_societe, secteur, ville) VALUES (?, ?, ?, ?)');
           $requete->execute([$user_id, $nom_societe, $secteur, $ville]);

            $pdo->commit();
            $message = 'Compte créé avec succès';
        } catch (PDOException $erreure) {
            $pdo->rollBack();
            if ($erreure->getCode() == 23000) {
                $message = 'Cet email existe déjà';
            } else {
                throw $erreure;
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body><?php include '../includes/navbar.php'; ?>
    <h1>Créer un compte</h1>

    <?php if ($message !== ''): ?><div class="alert"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

           <form action="register_company.php" method="POST">

        <label for="nom_societe">Nom de l'entreprise</label>
        <input type="text" id="nom_societe" name="nom_societe" required>

        <label for="secteur">Secteur d'activité</label>
        <input type="text" id="secteur" name="secteur">

        <label for="ville">Ville</label>
        <input type="text" id="ville" name="ville">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>

        <button type="submit">S'inscrire</button>

    </form>
<script src="../assets/js/app.js"></script></body>
</html>

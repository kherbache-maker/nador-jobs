<?php
require '../config/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $filiere = trim($_POST['filiere']);
    $ville = trim($_POST['ville']);
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];

    if ($nom === '') {
        $message = 'Le nom est obligatoire';
    } elseif (strlen($mot_de_passe) < 8) {
        $message = 'Mot de passe trop court (8 caractères minimum)';
    } else {
        $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

        try {
            $pdo->beginTransaction();

            $requete = $pdo->prepare('INSERT INTO users (email, mot_de_passe, role) VALUES (?, ?, ?)');
            $requete->execute([$email, $mot_de_passe_hash, 'etudiant']);

            $user_id = $pdo->lastInsertId();

            $requete = $pdo->prepare('INSERT INTO profils_etudiants (user_id, nom, filiere, ville) VALUES (?, ?, ?, ?)');
            $requete->execute([$user_id, $nom, $filiere, $ville]);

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

        <form action="register_student.php" method="POST">

        <label for="nom">Nom complet</label>
        <input type="text" id="nom" name="nom" required>

        <label for="filiere">Filière</label>
        <input type="text" id="filiere" name="filiere">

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

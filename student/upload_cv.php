<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'etudiant') {
 header('Location: ../auth/login.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_FILES['cv']) || $_FILES['cv']['error'] !== UPLOAD_ERR_OK) {
        $message = 'Aucun fichier reçu';
    } elseif ($_FILES['cv']['size'] > 2 * 1024 * 1024) {
        $message = 'Fichier trop lourd (2 Mo maximum)';
    } else {
                $info = new finfo(FILEINFO_MIME_TYPE);
        $type = $info->file($_FILES['cv']['tmp_name']);

        if ($type !== 'application/pdf') {
            $message = 'Seuls les fichiers PDF sont acceptés';
        } else {
                        $nom_fichier = bin2hex(random_bytes(16)) . '.pdf';
            move_uploaded_file($_FILES['cv']['tmp_name'], '../uploads/cv/' . $nom_fichier);

            $requete = $pdo->prepare('UPDATE profils_etudiants SET cv_fichier = ? WHERE user_id = ?');
            $requete->execute([$nom_fichier, $_SESSION['user_id']]);

            $message = 'CV envoyé avec succès';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon CV</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body><?php include '../includes/navbar.php'; ?>
    <h1>Envoyer mon CV</h1>

    <?php if ($message !== ''): ?><div class="alert"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

    <form action="upload_cv.php" method="POST" enctype="multipart/form-data">
        <label for="cv">Votre CV (PDF, 2 Mo maximum)</label>
        <input type="file" id="cv" name="cv" accept="application/pdf" required>

        <button type="submit">Envoyer</button>
    </form>

    <a href="dashboard.php">Retour</a>
<script src="../assets/js/app.js"></script></body>
</html>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = $_SESSION['role'] ?? '';
$base = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/\\');

if ($role === 'etudiant') {
    $accueil = $base . '/student/dashboard.php';
} elseif ($role === 'entreprise') {
    $accueil = $base . '/company/dashboard.php';
} else {
    $accueil = $base . '/auth/login.php';
}
?>
<nav class="navbar">
    <a class="brand" href="<?php echo $accueil; ?>">Nador Jobs</a>

    <div>
        <?php if ($role === 'etudiant'): ?>
            <a href="<?php echo $base; ?>/student/offers.php">Offres</a>
            <a href="<?php echo $base; ?>/student/upload_cv.php">Mon CV</a>
            <a href="<?php echo $base; ?>/student/my_candidatures.php">Mes candidatures</a>
            <a href="<?php echo $base; ?>/auth/logout.php">Se déconnecter</a>
        <?php elseif ($role === 'entreprise'): ?>
            <a href="<?php echo $base; ?>/company/add_offer.php">Publier une offre</a>
            <a href="<?php echo $base; ?>/company/my_offers.php">Mes offres</a>
            <a href="<?php echo $base; ?>/company/candidatures.php">Candidatures</a>
            <a href="<?php echo $base; ?>/auth/logout.php">Se déconnecter</a>
        <?php else: ?>
            <a href="<?php echo $base; ?>/auth/login.php">Connexion</a>
            <a href="<?php echo $base; ?>/auth/register_student.php">Inscription étudiant</a>
            <a href="<?php echo $base; ?>/auth/register_company.php">Inscription entreprise</a>
        <?php endif; ?>
    </div>
</nav>
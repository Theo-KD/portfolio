<?php
// $title et $view sont fournis par le contrôleur
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?> - Portfolio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/porfo2.css?v=<?= time() ?>">
</head>
<body>

<?php if (!isset($_COOKIE['visited'])): ?>
    <?php include __DIR__ . '/loader.php'; ?>
<?php endif; ?>

<div id="site-content">

<header class="header">
    <div class="logo">
        <a href="?page=home">
    <img src="assets/img/profils/porfo.png" alt="Photo de profil" class="profile-pic">
        </a>

        <a href="?page=home">Portfolio</a>
    </div>

    <!-- Navbar desktop -->
    <nav class="navbar desktop-nav">
        <a href="?page=home">Accueil</a>
        <a href="?page=stage">Stages</a>
        <a href="?page=veille">Veille</a>
        <a href="?page=certifications">Certifications</a>
        <a href="?page=projets">Projets</a>
        <a href="?page=contact">Contact</a>
    </nav>

    <!-- Bouton home / menu mobile -->
    <button class="mobile-home-btn" id="mobileMenuToggle" aria-label="Menu">
        ☰
    </button>

    <!-- Navbar mobile -->
    <nav class="navbar mobile-nav" id="mobileNav">
        <a href="?page=home">Accueil</a>
        <a href="?page=stage">Stages</a>
        <a href="?page=veille">Veille</a>
        <a href="?page=certifications">Certifications</a>
        <a href="?page=projets">Projets</a>
        <a href="?page=contact">Contact</a>
    </nav>

    <!-- Toggle jour/nuit -->
    <button class="theme-toggle" id="themeToggle" aria-label="Changer de thème">
    <img id="themeIcon" src="assets/img/icons/sun.png" alt="Changer de thème">
    </button>

</header>

<main class="main-content page-animated">
    <?php 
        // Rendre les variables visibles dans la vue
        global $cv_path, $fiche_path; 
        require __DIR__ . "/../pages/$view"; 
    ?>
</main>

<footer class="footer">
    <p>© <?= date('Y'); ?> Mon Portfolio</p>
    <div class="social-icons">
        <a href="https://www.linkedin.com/in/kyllan-dampied-024b9834b/?skipRedirect=true" target="_blank" aria-label="LinkedIn">
            <i class="icon-linkedin"></i>
        </a>
        <a href="https://github.com/Theo-KD" target="_blank" aria-label="GitHub">
            <i class="icon-github"></i>
        </a>
    </div>
</footer>

<script src="js/main.js?v=<?= time() ?>"></script>
</div>
</body>
</html>

<?php
// Gabarit des pages légales (publiques, sans connexion requise)
require_once __DIR__ . '/../config/site.php';

function e(string $t): string { return htmlspecialchars($t, ENT_QUOTES, "UTF-8"); }

function page_legale_debut(string $titre, string $description): void { ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($titre); ?> | <?php echo e(SITE_NOM); ?></title>
    <meta name="description" content="<?php echo e($description); ?>">
    <link rel="icon" href="../images/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/fa/all.min.css">
</head>
<body>
    <a class="lien-evitement" href="#contenu">Aller au contenu</a>

    <header class="header">
        <div class="logo">
            <i class="fa-solid fa-book-open" aria-hidden="true"></i>
            <span>HECM</span>
        </div>
        <nav class="menu" id="menu" aria-label="Navigation principale"></nav>
        <div class="connexion">
            <a href="connexion.php">Connexion</a>
            <a href="inscription.php" class="inscrire">Inscription</a>
        </div>
    </header>

    <main id="contenu" class="legal">
        <h1><?php echo e($titre); ?></h1>
        <p class="maj">Dernière mise à jour : <?php echo e(DATE_MAJ_LEGALE); ?></p>
<?php }

function page_legale_fin(): void { ?>
    </main>

    <footer class="footer">
        <div>
            <h2>HECM</h2>
            <p>Banque d'épreuves</p>
        </div>
        <div>
            <h3>Informations légales</h3>
            <a href="confidentialite.php">Politique de confidentialité</a>
            <a href="cgu.php">Conditions d'utilisation</a>
            <a href="cookies.php">Cookies</a>
            <a href="mentions-legales.php">Mentions légales</a>
        </div>
    </footer>
    <div class="bas">
        <p>© 2026 HECM - Banque d'épreuves. Tous droits réservés.</p>
    </div>
</body>
</html>
<?php }

<?php
require_once "../config/auth.php";
$utilisateur = exiger_connexion();
$filieres = $connexion->query("SELECT f.id, f.nom, COUNT(e.id) AS nb FROM filieres f LEFT JOIN epreuves e ON e.filiere_id = f.id GROUP BY f.id, f.nom ORDER BY f.nom")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>HECM - Nos filières</title>

    <link rel="stylesheet" href="../css/style.css">

    <link rel="icon" href="../images/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../css/fa/all.min.css">
</head>

<body>
    <a class="lien-evitement" href="#contenu">Aller au contenu</a>

    <!-- EN-TETE -->

    <header class="header">

        <div class="logo">
            <i class="fa-solid fa-book-open" aria-hidden="true"></i>

            <div>
                <h2>HECM</h2>
                <p>Haute École de Commerce et de Management</p>
            </div>
        </div>

        <nav class="menu" id="menu" aria-label="Navigation principale">
            <a href="../index.php">Accueil</a>
            <a href="filieres.php" class="actif">Filières</a>
            <a href="epreuves.php">Épreuves</a>
            <a href="../index.php#apropos">À propos</a>
        </nav>

        <div class="connexion">
            <span><?php echo htmlspecialchars($utilisateur["nom"], ENT_QUOTES, "UTF-8"); ?></span>
            <?php if ($utilisateur["role"] === "admin") { ?><a href="../admin/index.php">Administration</a><?php } ?>
            <a href="deconnexion.php" class="inscrire">Déconnexion</a>
        </div>

        <button class="ouvrir" id="ouvrir" aria-label="Ouvrir le menu" aria-controls="menu" aria-expanded="false">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>

    </header>

    <main id="contenu">


    <!-- PRESENTATION -->

    <section class="page">

        <div class="page-texte">

            <span>ESPACE ACADÉMIQUE</span>

            <h1>Découvrez nos filières</h1>

            <p>
                Retrouvez les filières de formation et accédez
                aux ressources académiques correspondant à votre parcours.
            </p>

        </div>

    </section>


    <!-- CONTENU -->

    <section class="contenu">

        <div class="titre-page">

            <div>
                <span>PARCOURS ACADÉMIQUES</span>
                <h2>Choisissez votre filière</h2>
            </div>

        </div>


        <div class="recherche-filiere">

            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>

            <input type="search" aria-label="Rechercher une filière"
                placeholder="Rechercher une filière...">

        </div>


        <div class="liste-filiere">

            <?php if (!$filieres) { ?>
            <div class="aucun">
                <i class="fa-solid fa-folder-open" aria-hidden="true"></i>
                <h3>Aucune filière disponible pour le moment</h3>
                <p>Les filières seront publiées par l'administration dès que les informations seront disponibles.</p>
                <a href="../index.php" class="bouton">Retour à l'accueil</a>
            </div>
            <?php } else { ?>
            <div class="cartes">
                <?php foreach ($filieres as $fi) { ?>
                <a class="carte" href="epreuves.php?filiere=<?php echo (int)$fi["id"]; ?>">
                    <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i>
                    <h3><?php echo htmlspecialchars($fi["nom"], ENT_QUOTES, "UTF-8"); ?></h3>
                    <p><?php echo (int)$fi["nb"]; ?> épreuve(s) disponible(s)</p>
                </a>
                <?php } ?>
            </div>
            <?php } ?>

        </div>

    </section>
    </main>


    <!-- PIED DE PAGE -->

    <footer class="footer">

        <div>
            <h2>HECM</h2>
            <p>Banque d'épreuves</p>
        </div>

        <div>
            <h3>Navigation</h3>
            <a href="../index.php">Accueil</a>
            <a href="filieres.php">Filières</a>
            <a href="epreuves.php">Épreuves</a>
        </div>

        <div>
            <h3>Mon espace</h3>
            <a href="deconnexion.php">Déconnexion</a>
        </div>

    </footer>

    <div class="bas">
        <p>© 2026 HECM - Banque d'épreuves. Tous droits réservés.</p>
        <p><a href="confidentialite.php">Politique de confidentialité</a> | <a href="cgu.php">Conditions d'utilisation</a> | <a href="cookies.php">Cookies</a> | <a href="mentions-legales.php">Mentions légales</a></p>
    </div>


    <script src="../js/script.js"></script>

</body>
</html>
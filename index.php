<?php
require_once "config/auth.php";
$utilisateur = exiger_connexion();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>HECM - Banque d'épreuves</title>

    <link rel="stylesheet" href="./css/style.css">

    <link rel="icon" href="images/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="css/fa/all.min.css">
</head>

<body>
    <a class="lien-evitement" href="#contenu">Aller au contenu</a>

    <!-- EN-TÊTE -->
    <header class="header">

        <div class="logo">
            <i class="fa-solid fa-book-open" aria-hidden="true"></i>

            <div>
                <h2>HECM</h2>
                <p>Haute École de Commerce et de Management</p>
            </div>
        </div>

        <nav class="menu" id="menu" aria-label="Navigation principale">
            <a href="index.php" class="actif">Accueil</a>
            <a href="pages/filieres.php">Filières</a>
            <a href="pages/epreuves.php">Épreuves</a>
            <a href="#apropos">À propos</a>
        </nav>

        <div class="connexion">
            <span><?php echo htmlspecialchars($utilisateur["nom"], ENT_QUOTES, "UTF-8"); ?></span>
            <?php if ($utilisateur["role"] === "admin") { ?><a href="admin/index.php">Administration</a><?php } ?>
            <a href="pages/deconnexion.php" class="inscrire">Déconnexion</a>
        </div>

        <button class="ouvrir" id="ouvrir" aria-label="Ouvrir le menu" aria-controls="menu" aria-expanded="false">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>

    </header>

    <main id="contenu">


    <!-- ACCUEIL -->
    <section class="accueil">

        <div class="texte">

            <span class="petit-titre">PLATEFORME ACADÉMIQUE HECM</span>

            <h1>
                Préparez vos examens avec les anciennes épreuves de HECM.
            </h1>

            <p>
                Retrouvez les épreuves des années précédentes,
                consultez les documents et préparez-vous efficacement
                pour vos prochaines évaluations.
            </p>

            <form class="recherche">
                <input type="search" aria-label="Rechercher une matière ou une épreuve" placeholder="Rechercher une matière ou une épreuve...">

                <button type="submit" aria-label="Rechercher">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                </button>
            </form>

            <a href="pages/filieres.php" class="bouton">
                Consulter les épreuves
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>

        </div>

        <div class="image">
            <img src="images/etudiants.jpg" alt="Étudiants en situation de travail" width="500px" height="300px">

            <div class="message">
                <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i>
                <div>
                    <h3>Votre réussite commence ici</h3>
                    <p>Préparez-vous avec les bonnes ressources.</p>
                </div>
            </div>
        </div>

    </section>


    <!-- NOS SERVICES -->
    <section class="services">

        <div class="entete">
            <span>LA PLATEFORME</span>
            <h2>Tout pour mieux préparer vos examens</h2>
            <p>Accédez facilement aux ressources académiques dont vous avez besoin.</p>
        </div>

        <div class="cartes">

            <div class="carte">
                <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i>
                <h3>Nos filières</h3>
                <p>Retrouvez les différentes filières disponibles dans votre établissement.</p>
            </div>

            <div class="carte">
                <i class="fa-solid fa-book" aria-hidden="true"></i>
                <h3>Nos matières</h3>
                <p>Accédez aux matières correspondant à votre niveau et à votre semestre.</p>
            </div>

            <div class="carte">
                <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                <h3>Anciennes épreuves</h3>
                <p>Consultez les sujets des années précédentes pour mieux vous préparer.</p>
            </div>
       <div class="carte">
                <i class="fa-solid fa-chart-line" aria-hidden="true"></i>
                <h3>Votre progression</h3>
                <p>Organisez vos révisions et améliorez votre préparation.</p>
            </div>

        </div>

    </section>


    <!-- FILIÈRES -->
    <section class="filieres">

        <div class="entete">
            <span>ESPACE ACADÉMIQUE</span>
            <h2>Explorez les ressources disponibles</h2>
            <p>Choisissez votre parcours pour retrouver les épreuves correspondantes.</p>
        </div>

        <div class="bloc-filiere">
            <i class="fa-solid fa-folder-open" aria-hidden="true"></i>
            <h3>Les filières seront bientôt disponibles</h3>
            <p>
                Les filières et leurs matières seront ajoutées
                progressivement par l'administration.
            </p>
        </div>

    </section>


    <!-- À PROPOS -->
    <section class="apropos" id="apropos">

        <div>
            <span>À PROPOS DE LA PLATEFORME</span>
            <h2>Une ressource pour accompagner les étudiants</h2>
        </div>

        <p>
            La Banque d'épreuves HECM est une plateforme destinée
            à faciliter l'accès aux anciennes épreuves de l'établissement.
            Elle permet aux étudiants de retrouver leurs documents
            académiques selon leur filière, leur niveau, leur semestre
            et leur matière.
        </p>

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
            <a href="index.php">Accueil</a>
            <a href="pages/filieres.php">Filières</a>
            <a href="pages/epreuves.php">Épreuves</a>
        </div>

        <div>
            <h3>Mon espace</h3>
            <a href="pages/deconnexion.php">Déconnexion</a>
        </div>

    </footer>

    <div class="bas">
        <p>© 2026 HECM - Banque d'épreuves. Tous droits réservés.</p>
        <p><a href="pages/confidentialite.php">Politique de confidentialité</a> | <a href="pages/cgu.php">Conditions d'utilisation</a> | <a href="pages/cookies.php">Cookies</a> | <a href="pages/mentions-legales.php">Mentions légales</a></p>
    </div>


    <script src="js/script.js"></script>

</body>
</html>
         
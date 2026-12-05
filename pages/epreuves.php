<?php
require_once "../config/auth.php";
$utilisateur = exiger_connexion();

$fil = (int)($_GET["filiere"] ?? 0);
$niv = trim($_GET["niveau"] ?? "");
$sem = trim($_GET["semestre"] ?? "");
$mat = trim($_GET["matiere"] ?? "");

$liste_filieres = $connexion->query("SELECT id, nom FROM filieres ORDER BY nom")->fetchAll();
$valeurs = function (string $col) use ($connexion) {
    return $connexion->query("SELECT DISTINCT $col FROM epreuves ORDER BY $col")->fetchAll(PDO::FETCH_COLUMN);
};
$niveaux = $valeurs("niveau"); $semestres = $valeurs("semestre"); $matieres = $valeurs("matiere");

$req = $connexion->prepare(
    "SELECT e.id, e.matiere, e.niveau, e.semestre, e.annee, f.nom AS filiere
     FROM epreuves e JOIN filieres f ON f.id = e.filiere_id
     WHERE (? = 0 OR e.filiere_id = ?) AND (? = '' OR e.niveau = ?)
       AND (? = '' OR e.semestre = ?) AND (? = '' OR e.matiere = ?)
     ORDER BY e.annee DESC, e.matiere"
);
$req->execute([$fil, $fil, $niv, $niv, $sem, $sem, $mat, $mat]);
$epreuves = $req->fetchAll();

function options(array $vals, string $choisi, string $libelle): string {
    $h = '<option value="">' . $libelle . '</option>';
    foreach ($vals as $v) {
        $h .= '<option value="' . htmlspecialchars($v, ENT_QUOTES, "UTF-8") . '"' . ($v === $choisi ? ' selected' : '') . '>' . htmlspecialchars($v, ENT_QUOTES, "UTF-8") . '</option>';
    }
    return $h;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>HECM - Anciennes épreuves</title>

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
            <a href="filieres.php">Filières</a>
            <a href="epreuves.php" class="actif">Épreuves</a>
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

            <span>RESSOURCES ACADÉMIQUES</span>

            <h1>Les anciennes épreuves</h1>

            <p>
                Retrouvez les sujets des années précédentes
                et préparez efficacement vos prochaines évaluations.
            </p>

        </div>

    </section>


    <!-- RECHERCHE DES EPREUVES -->

    <section class="contenu">

        <div class="titre-page">

            <span>BANQUE DE DOCUMENTS</span>

            <h2>Rechercher une épreuve</h2>

            <p>
                Sélectionnez votre parcours académique pour retrouver
                les documents correspondant à votre formation.
            </p>

        </div>


        <!-- FILTRES -->

        <form class="filtres" method="GET">

            <div class="champ">
                <label for="filiere">Filière</label>

                <select id="filiere" name="filiere">
                    <option value="">Choisir une filière</option>
                    <?php foreach ($liste_filieres as $lf) { ?>
                    <option value="<?php echo (int)$lf["id"]; ?>"<?php echo $fil === (int)$lf["id"] ? " selected" : ""; ?>><?php echo htmlspecialchars($lf["nom"], ENT_QUOTES, "UTF-8"); ?></option>
                    <?php } ?>
                </select>
            </div>


            <div class="champ">
                <label for="niveau">Niveau</label>

                <select id="niveau" name="niveau"><?php echo options($niveaux, $niv, "Choisir un niveau"); ?></select>
            </div>


            <div class="champ">
                <label for="semestre">Semestre</label>

                <select id="semestre" name="semestre"><?php echo options($semestres, $sem, "Choisir un semestre"); ?></select>
            </div>


            <div class="champ">
                <label for="matiere">Matière</label>

                <select id="matiere" name="matiere"><?php echo options($matieres, $mat, "Choisir une matière"); ?></select>
            </div>


            <button type="submit" class="chercher">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                Rechercher
            </button>

        </form>


        <!-- RESULTATS -->

        <div class="resultats">

            <div class="resultat-titre">
                <h2>Résultats de recherche</h2>

                <span>Banque d'épreuves HECM</span>
            </div>


            <?php if (!$epreuves) { ?>
            <div class="aucun-document">
                <i class="fa-solid fa-file-circle-question" aria-hidden="true"></i>
                <h3>Aucune épreuve disponible</h3>
                <p>Les épreuves seront affichées ici dès que l'administration aura publié les documents.</p>
            </div>
            <?php } else { ?>
            <table style="width:100%;border-collapse:collapse">
                <tr><th align="left">Matière</th><th align="left">Filière</th><th align="left">Niveau</th><th align="left">Semestre</th><th align="left">Année</th><th></th></tr>
                <?php foreach ($epreuves as $ep) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($ep["matiere"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td><?php echo htmlspecialchars($ep["filiere"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td><?php echo htmlspecialchars($ep["niveau"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td><?php echo htmlspecialchars($ep["semestre"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td><?php echo (int)$ep["annee"]; ?></td>
                    <td><a href="telecharger.php?id=<?php echo (int)$ep["id"]; ?>">Ouvrir le PDF</a></td>
                </tr>
                <?php } ?>
            </table>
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
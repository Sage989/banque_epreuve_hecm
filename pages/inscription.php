<?php
require_once "../config/auth.php";

// Un étudiant déjà connecté n'a rien à faire ici
if (utilisateur_courant()) aller_a('/index.php');

$message = "";
$succes = false;
$matricule = $nom = $email = $filiere = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $matricule = normaliser_matricule($_POST["matricule"] ?? "");
    $nom = trim($_POST["nom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $filiere = $_POST["filiere"] ?? "";
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";
    $confirmation = $_POST["confirmation"] ?? "";
    $conditions = isset($_POST["conditions"]);
    $consent = isset($_POST["confidentialite"]);

    if (!csrf_valide()) {
        $message = "Session expirée, veuillez réessayer.";
    } elseif ($matricule === "" || $nom === "" || $email === "" || $filiere === "" || $mot_de_passe === "" || $confirmation === "") {
        $message = "Veuillez remplir tous les champs obligatoires.";
    } elseif (!preg_match('/^[A-Z0-9\-\/\.]{3,30}$/', $matricule)) {
        $message = "Le matricule HECM est invalide (lettres, chiffres, - / . uniquement).";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Veuillez saisir une adresse email valide.";
    } elseif (!$conditions || !$consent) {
        $message = "Veuillez accepter les conditions d'utilisation et la politique de confidentialité.";
    } elseif ($mot_de_passe !== $confirmation) {
        $message = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($mot_de_passe) < 8) {
        $message = "Le mot de passe doit contenir au moins 8 caractères.";
    } else {

        $f = $connexion->prepare("SELECT id FROM filieres WHERE id = ?");
        $f->execute([$filiere]);

        if (!$f->fetch()) {
            $message = "Veuillez choisir une filière valide.";
        } else {

            // 1 matricule = 1 compte (quel que soit le statut du compte existant)
            $d = $connexion->prepare("SELECT id FROM utilisateurs WHERE matricule = ? OR email = ?");
            $d->execute([$matricule, $email]);

            if ($d->fetch()) {
                $message = "Un compte existe déjà avec ce matricule ou cette adresse email.";
            } else {

                // Vérification dans la liste officielle
                $o = $connexion->prepare("SELECT id FROM matricules_officiels WHERE matricule = ?");
                $o->execute([$matricule]);
                $verifie = $o->fetch() ? 1 : 0;

                // Vérifié -> compte actif ; non vérifié -> en attente de validation par un administrateur
                $statut = $verifie ? "actif" : "en_attente";

                try {
                    $ajout = $connexion->prepare(
                        "INSERT INTO utilisateurs (matricule, nom, email, mot_de_passe, filiere_id, role, statut, verifie, consentement_le, consentement_version)
                         VALUES (?, ?, ?, ?, ?, 'etudiant', ?, ?, NOW(), ?)"
                    );
                    $ajout->execute([
                        $matricule, $nom, $email,
                        password_hash($mot_de_passe, PASSWORD_DEFAULT),
                        $filiere, $statut, $verifie, VERSION_LEGALE
                    ]);

                    $succes = true;
                    $message = $verifie
                        ? "Inscription réussie : votre matricule est vérifié. Vous pouvez vous connecter."
                        : "Inscription enregistrée. Votre matricule n'a pas été reconnu automatiquement : votre compte est en attente de validation par l'administration.";
                    $matricule = $nom = $email = $filiere = "";

                } catch (PDOException $e) {
                    // Course critique : l'index UNIQUE en base garantit l'unicité du matricule
                    $message = ((int)$e->errorInfo[1] === 1062)
                        ? "Un compte existe déjà avec ce matricule ou cette adresse email."
                        : "Une erreur est survenue, veuillez réessayer.";
                    error_log($e->getMessage());
                }
            }
        }
    }
}

$liste_filieres = $connexion->query("SELECT id, nom FROM filieres ORDER BY nom")->fetchAll();
if (!$liste_filieres && $message === "") {
    $message = "Les inscriptions ouvriront dès que l'administration aura publié les filières.";
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Création d'un compte étudiant sur la Banque d'épreuves HECM. Matricule HECM obligatoire.">
    <title>Inscription | HECM</title>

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
            <span>HECM</span>
        </div>

        <button class="ouvrir" id="ouvrir" type="button" aria-label="Ouvrir le menu" aria-controls="menu" aria-expanded="false">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>

        <nav class="menu" id="menu" aria-label="Navigation principale"></nav>

        <div class="connexion">

            <a href="connexion.php">Connexion</a>
            <a href="inscription.php" class="inscrire">Inscription</a>

        </div>

    </header>

    <main id="contenu">


    <!-- PRESENTATION -->

    <section class="auth-hero">

        <div class="auth-texte">

            <h1>Créer un compte étudiant</h1>

            <p>
                Inscrivez-vous pour accéder aux anciennes épreuves
                et mieux préparer vos examens à HECM.
            </p>

        </div>

    </section>


    <!-- FORMULAIRE -->

    <section class="auth-contenu">

        <div class="formulaire">

            <div class="formulaire-icon">
                <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
            </div>

            <h2>Inscription</h2>

            <p>
                Remplissez les informations ci-dessous
                pour créer votre compte.
            </p>


            <?php if ($message !== "") { ?>

                <p class="retour-form <?php echo $succes ? 'succes-form' : 'erreur-form'; ?>" role="<?php echo $succes ? 'status' : 'alert'; ?>">
                    <?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?>
                </p>

            <?php } ?>


            <form action="" method="POST" autocomplete="off">

                <?php echo csrf_champ(); ?>

                <div class="champ-form">

                    <label for="matricule">Matricule HECM</label>

                    <input
                        type="text"
                        id="matricule"
                        name="matricule"
                        placeholder="Votre matricule HECM"
                        maxlength="30"
                        value="<?php echo htmlspecialchars($matricule, ENT_QUOTES, "UTF-8"); ?>"
                        required
                    >

                </div>


                <div class="champ-form">

                    <label for="nom">Nom complet</label>

                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        placeholder="Votre nom complet"
                        value="<?php echo htmlspecialchars($nom, ENT_QUOTES, "UTF-8"); ?>"
                        required
                    >

                </div>


                <div class="champ-form">

                    <label for="email">Adresse email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Votre adresse email"
                        value="<?php echo htmlspecialchars($email, ENT_QUOTES, "UTF-8"); ?>"
                        required
                    >

                </div>


                <div class="champ-form">

                    <label for="filiere">Filière</label>

                    <select id="filiere" name="filiere" required>

                        <option value="">Choisir votre filière</option>

                        <?php foreach ($liste_filieres as $f) { ?>

                            <option
                                value="<?php echo (int) $f["id"]; ?>"
                                <?php echo ((string) $f["id"] === (string) $filiere) ? "selected" : ""; ?>
                            >
                                <?php echo htmlspecialchars($f["nom"], ENT_QUOTES, "UTF-8"); ?>
                            </option>

                        <?php } ?>

                    </select>

                </div>


                <div class="champ-form">

                    <label for="mot_de_passe">Mot de passe</label>

                    <input
                        type="password"
                        id="mot_de_passe"
                        name="mot_de_passe"
                        placeholder="Créer un mot de passe"
                        minlength="8"
                        required
                    >

                </div>


                <div class="champ-form">

                    <label for="confirmation">Confirmer le mot de passe</label>

                    <input
                        type="password"
                        id="confirmation"
                        name="confirmation"
                        placeholder="Confirmer votre mot de passe"
                        minlength="8"
                        required
                    >

                </div>


                <div class="conditions">

                    <input type="checkbox" id="conditions" name="conditions" required>

                    <label for="conditions">
                        J'accepte les <a href="cgu.php" target="_blank" rel="noopener">conditions d'utilisation</a>.
                    </label>

                </div>

                <div class="conditions">

                    <input type="checkbox" id="confidentialite" name="confidentialite" required>

                    <label for="confidentialite">
                        J'ai lu la <a href="confidentialite.php" target="_blank" rel="noopener">politique de confidentialité</a>
                        et j'accepte que mes données (matricule, nom, email, filière) soient traitées pour créer et gérer mon compte.
                    </label>

                </div>


                <button type="submit" class="bouton-form">
                    Créer mon compte
                </button>

            </form>


            <div class="formulaire-bas">

                <p>
                    Vous avez déjà un compte ?
                    <a href="connexion.php">Connectez-vous</a>
                </p>

            </div>

        </div>

    </section>
    </main>


    <!-- PIED DE PAGE -->

    <footer class="footer">

        <div class="bas">

            <p>
                © 2026 HECM - Haute École de Commerce et de Management.
                Tous droits réservés.
            </p>
        <p><a href="confidentialite.php">Politique de confidentialité</a> | <a href="cgu.php">Conditions d'utilisation</a> | <a href="cookies.php">Cookies</a> | <a href="mentions-legales.php">Mentions légales</a></p>

        </div>

    </footer>


    <script src="../js/script.js"></script>

</body>
</html>
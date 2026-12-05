<?php
require_once "../config/auth.php";

if (utilisateur_courant()) aller_a('/index.php');

$message = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";

    if (!csrf_valide()) {
        $message = "Session expirée, veuillez réessayer.";
    } elseif ($email === "" || $mot_de_passe === "") {
        $message = "Veuillez remplir tous les champs.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Adresse email invalide.";
    } else {

        $requete = $connexion->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $requete->execute([$email]);
        $u = $requete->fetch();

        if (!$u || !password_verify($mot_de_passe, $u["mot_de_passe"])) {
            $message = "Adresse email ou mot de passe incorrect.";

        } elseif ($u["statut"] === "suspendu") {
            $message = "Votre compte est suspendu. Contactez l'administration.";

        } elseif ($u["statut"] === "refuse") {
            $message = "Votre inscription a été refusée. Contactez l'administration.";

        } elseif ($u["statut"] === "en_attente") {
            $message = "Votre compte est en attente de validation par l'administration.";

        } else {
            session_regenerate_id(true);
            $_SESSION["utilisateur_id"] = (int) $u["id"];
            aller_a($u["role"] === "admin" ? "/admin/index.php" : "/index.php");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Connexion à la Banque d'épreuves HECM, réservée aux étudiants.">
    <title>Connexion | HECM</title>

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

            <h1>Bienvenue sur HECM</h1>

            <p>
                Connectez-vous à votre compte pour accéder
                à votre espace étudiant et aux anciennes épreuves.
            </p>

        </div>

    </section>


    <!-- FORMULAIRE DE CONNEXION -->

    <section class="auth-contenu">

        <div class="formulaire">

            <div class="formulaire-icon">

                <i class="fa-solid fa-user" aria-hidden="true"></i>

            </div>

            <h2>Connexion</h2>

            <p>
                Entrez vos identifiants pour accéder à votre compte.
            </p>


            <?php if ($message !== "") { ?>

                <p class="retour-form erreur-form" role="alert">
                    <?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?>
                </p>

            <?php } ?>


            <form action="" method="POST">

                <?php echo csrf_champ(); ?>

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

                    <label for="mot_de_passe">Mot de passe</label>

                    <input
                        type="password"
                        id="mot_de_passe"
                        name="mot_de_passe"
                        placeholder="Votre mot de passe"
                        required
                    >

                </div>


                <button type="submit" class="bouton-form">
                    Se connecter
                </button>

            </form>


            <div class="formulaire-bas">

                <p>
                    Vous n'avez pas encore de compte ?
                    <a href="inscription.php">Inscrivez-vous</a>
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
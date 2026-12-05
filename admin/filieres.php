<?php
require_once "../config/auth.php";
$admin = exiger_admin("epreuves");
$titre = "Filières";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && csrf_valide()) {
    if (isset($_POST["ajouter"])) {
        $nom = trim($_POST["nom"] ?? "");
        if ($nom === "") {
            $message = "Le nom de la filière est obligatoire.";
        } else {
            $connexion->prepare("INSERT IGNORE INTO filieres (nom) VALUES (?)")->execute([$nom]);
            $message = "Filière enregistrée.";
        }
    }
    if (isset($_POST["supprimer"])) {
        try {
            $connexion->prepare("DELETE FROM filieres WHERE id = ?")->execute([(int)$_POST["supprimer"]]);
            $message = "Filière supprimée (ses épreuves aussi).";
        } catch (PDOException $e) { $message = "Suppression impossible."; }
    }
}
$liste = $connexion->query("SELECT id, nom FROM filieres ORDER BY nom")->fetchAll();
require "../includes/admin_entete.php";
?>
    <?php if ($message) { echo '<p class="ok">' . htmlspecialchars($message, ENT_QUOTES, "UTF-8") . '</p>'; } ?>
    <form method="POST">
        <?php echo csrf_champ(); ?>
        <input type="text" name="nom" placeholder="Nom de la filière" maxlength="150" required>
        <button type="submit" name="ajouter" value="1">Ajouter</button>
    </form>
    <table>
        <tr><th>Filière</th><th></th></tr>
        <?php foreach ($liste as $l) { ?>
        <tr>
            <td><?php echo htmlspecialchars($l["nom"], ENT_QUOTES, "UTF-8"); ?></td>
            <td>
                <form method="POST" class="inline" onsubmit="return confirm('Supprimer cette filière et ses épreuves ?');">
                    <?php echo csrf_champ(); ?>
                    <button name="supprimer" value="<?php echo (int)$l["id"]; ?>">Supprimer</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</div></body></html>

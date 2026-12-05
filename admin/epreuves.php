<?php
require_once "../config/auth.php";
$admin = exiger_admin("epreuves");
$titre = "Épreuves";
$message = ""; $erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && csrf_valide()) {

    if (isset($_POST["ajouter"])) {
        $filiere = (int)($_POST["filiere"] ?? 0);
        $niveau = trim($_POST["niveau"] ?? "");
        $semestre = trim($_POST["semestre"] ?? "");
        $matiere = trim($_POST["matiere"] ?? "");
        $annee = (int)($_POST["annee"] ?? 0);
        $fic = $_FILES["fichier"] ?? null;

        if (!$filiere || $niveau === "" || $semestre === "" || $matiere === "" || $annee < 1990 || $annee > 2100) {
            $erreur = "Tous les champs sont obligatoires.";
        } elseif (!$fic || $fic["error"] !== UPLOAD_ERR_OK || $fic["size"] > 20 * 1024 * 1024) {
            $erreur = "Fichier PDF manquant ou trop volumineux (20 Mo max).";
        } elseif ((new finfo(FILEINFO_MIME_TYPE))->file($fic["tmp_name"]) !== "application/pdf") {
            $erreur = "Le fichier doit être un PDF.";
        } else {
            $nom_fichier = bin2hex(random_bytes(16)) . ".pdf";
            if (move_uploaded_file($fic["tmp_name"], __DIR__ . "/../uploads/" . $nom_fichier)) {
                $connexion->prepare("INSERT INTO epreuves (filiere_id, niveau, semestre, matiere, annee, fichier) VALUES (?,?,?,?,?,?)")
                          ->execute([$filiere, $niveau, $semestre, $matiere, $annee, $nom_fichier]);
                $message = "Épreuve publiée.";
            } else { $erreur = "Échec de l'enregistrement du fichier."; }
        }
    }

    if (isset($_POST["supprimer"])) {
        $r = $connexion->prepare("SELECT fichier FROM epreuves WHERE id = ?");
        $r->execute([(int)$_POST["supprimer"]]);
        if ($e = $r->fetch()) {
            @unlink(__DIR__ . "/../uploads/" . basename($e["fichier"]));
            $connexion->prepare("DELETE FROM epreuves WHERE id = ?")->execute([(int)$_POST["supprimer"]]);
            $message = "Épreuve supprimée.";
        }
    }
}

$filieres = $connexion->query("SELECT id, nom FROM filieres ORDER BY nom")->fetchAll();
$liste = $connexion->query("SELECT e.id, e.matiere, e.niveau, e.semestre, e.annee, f.nom AS filiere FROM epreuves e JOIN filieres f ON f.id = e.filiere_id ORDER BY e.cree_le DESC LIMIT 200")->fetchAll();
require "../includes/admin_entete.php";
?>
    <?php if ($message) { echo '<p class="ok">' . htmlspecialchars($message, ENT_QUOTES, "UTF-8") . '</p>'; } ?>
    <?php if ($erreur) { echo '<p class="ko">' . htmlspecialchars($erreur, ENT_QUOTES, "UTF-8") . '</p>'; } ?>

    <?php if (!$filieres) { ?>
        <p>Ajoutez d'abord une filière dans l'onglet « Filières ».</p>
    <?php } else { ?>
    <form method="POST" enctype="multipart/form-data">
        <?php echo csrf_champ(); ?>
        <p><select name="filiere" required><option value="">Filière</option>
            <?php foreach ($filieres as $f) { echo '<option value="' . (int)$f["id"] . '">' . htmlspecialchars($f["nom"], ENT_QUOTES, "UTF-8") . '</option>'; } ?>
        </select>
        <input name="niveau" placeholder="Niveau (ex. Licence 1)" required>
        <input name="semestre" placeholder="Semestre (ex. Semestre 1)" required></p>
        <p><input name="matiere" placeholder="Matière" required>
        <input name="annee" type="number" min="1990" max="2100" placeholder="Année" required>
        <input name="fichier" type="file" accept="application/pdf" required>
        <button type="submit" name="ajouter" value="1">Publier</button></p>
    </form>
    <?php } ?>

    <table>
        <tr><th>Matière</th><th>Filière</th><th>Niveau</th><th>Semestre</th><th>Année</th><th></th></tr>
        <?php foreach ($liste as $l) { ?>
        <tr>
            <td><?php echo htmlspecialchars($l["matiere"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?php echo htmlspecialchars($l["filiere"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?php echo htmlspecialchars($l["niveau"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?php echo htmlspecialchars($l["semestre"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?php echo (int)$l["annee"]; ?></td>
            <td>
                <form method="POST" class="inline" onsubmit="return confirm('Supprimer cette épreuve ?');">
                    <?php echo csrf_champ(); ?>
                    <button name="supprimer" value="<?php echo (int)$l["id"]; ?>">Supprimer</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</div></body></html>

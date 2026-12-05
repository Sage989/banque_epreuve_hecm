<?php
require_once "../config/auth.php";
$admin = exiger_admin("matricules");
$titre = "Liste officielle des étudiants";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && csrf_valide()) {

    // Import : une ligne par étudiant -> MATRICULE;Nom (le nom est facultatif)
    if (isset($_POST["import"])) {
        $ajoutes = 0;
        $ins = $connexion->prepare("INSERT IGNORE INTO matricules_officiels (matricule, nom) VALUES (?, ?)");
        foreach (preg_split('/\R/', $_POST["liste"] ?? "") as $ligne) {
            $parts = preg_split('/[;,\t]/', $ligne, 2);
            $m = normaliser_matricule($parts[0] ?? "");
            if ($m === "" || !preg_match('/^[A-Z0-9\-\/\.]{3,30}$/', $m)) continue;
            $ins->execute([$m, trim($parts[1] ?? "") ?: null]);
            $ajoutes += $ins->rowCount();
        }
        $message = "$ajoutes matricule(s) ajouté(s).";
    }

    if (isset($_POST["supprimer"])) {
        $connexion->prepare("DELETE FROM matricules_officiels WHERE id = ?")->execute([(int)$_POST["supprimer"]]);
        $message = "Matricule supprimé de la liste.";
    }
}

$liste = $connexion->query(
    "SELECT m.id, m.matricule, m.nom, u.id AS compte
     FROM matricules_officiels m LEFT JOIN utilisateurs u ON u.matricule = m.matricule
     ORDER BY m.matricule LIMIT 500"
)->fetchAll();

require "../includes/admin_entete.php";
?>
    <?php if ($message) { echo '<p class="ok">' . htmlspecialchars($message, ENT_QUOTES, "UTF-8") . '</p>'; } ?>

    <h2>Importer des matricules</h2>
    <form method="POST">
        <?php echo csrf_champ(); ?>
        <textarea name="liste" placeholder="Un étudiant par ligne : MATRICULE;Nom (nom facultatif)"></textarea>
        <button type="submit" name="import" value="1">Importer</button>
    </form>

    <h2>Liste (500 premiers)</h2>
    <table>
        <tr><th>Matricule</th><th>Nom</th><th>Compte créé</th><th></th></tr>
        <?php foreach ($liste as $l) { ?>
        <tr>
            <td><?php echo htmlspecialchars($l["matricule"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?php echo htmlspecialchars((string)$l["nom"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?php echo $l["compte"] ? "Oui" : "Non"; ?></td>
            <td>
                <form method="POST" class="inline" onsubmit="return confirm('Supprimer ce matricule ?');">
                    <?php echo csrf_champ(); ?>
                    <button name="supprimer" value="<?php echo (int)$l["id"]; ?>">Supprimer</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</div></body></html>

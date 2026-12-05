<?php
require_once "../config/auth.php";
$admin = exiger_admin("comptes");
$titre = "Comptes étudiants";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && csrf_valide()) {
    $id = (int)($_POST["id"] ?? 0);
    $action = $_POST["action"] ?? "";
    if ($action === "suspendre") {
        $connexion->prepare("UPDATE utilisateurs SET statut='suspendu' WHERE id=? AND role='etudiant'")->execute([$id]);
        $message = "Compte suspendu : l'étudiant est bloqué immédiatement.";
    } elseif ($action === "supprimer") {
        // Droit à l'effacement : suppression définitive du compte étudiant
        $connexion->prepare("DELETE FROM utilisateurs WHERE id=? AND role='etudiant'")->execute([$id]);
        $message = "Compte supprimé définitivement.";
    } elseif ($action === "reactiver") {
        $connexion->prepare("UPDATE utilisateurs SET statut='actif' WHERE id=? AND role='etudiant' AND statut='suspendu'")->execute([$id]);
        $message = "Compte réactivé.";
    }
}

$q = trim($_GET["q"] ?? "");
$req = $connexion->prepare(
    "SELECT id, matricule, nom, email, statut, verifie FROM utilisateurs
     WHERE role='etudiant' AND (? = '' OR nom LIKE ? OR email LIKE ? OR matricule LIKE ?)
     ORDER BY cree_le DESC LIMIT 200"
);
$like = "%$q%";
$req->execute([$q, $like, $like, $like]);
$comptes = $req->fetchAll();

require "../includes/admin_entete.php";
?>
    <?php if ($message) { echo '<p class="ok">' . htmlspecialchars($message, ENT_QUOTES, "UTF-8") . '</p>'; } ?>
    <form method="GET"><input type="search" name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, "UTF-8"); ?>" placeholder="Nom, email ou matricule"> <button>Rechercher</button></form>
    <table>
        <tr><th>Matricule</th><th>Nom</th><th>Email</th><th>Vérifié</th><th>Statut</th><th></th></tr>
        <?php foreach ($comptes as $c) { ?>
        <tr>
            <td><?php echo htmlspecialchars($c["matricule"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?php echo htmlspecialchars($c["nom"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?php echo htmlspecialchars($c["email"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?php echo $c["verifie"] ? "Oui" : "Non"; ?></td>
            <td class="<?php echo $c["statut"] === "actif" ? "ok" : "ko"; ?>"><?php echo htmlspecialchars($c["statut"], ENT_QUOTES, "UTF-8"); ?></td>
            <td>
                <form method="POST" class="inline">
                    <?php echo csrf_champ(); ?>
                    <input type="hidden" name="id" value="<?php echo (int)$c["id"]; ?>">
                    <?php if ($c["statut"] === "suspendu") { ?>
                        <button name="action" value="reactiver">Réactiver</button>
                    <?php } elseif ($c["statut"] === "actif") { ?>
                        <button name="action" value="suspendre">Suspendre</button>
                    <?php } ?>
                    <button name="action" value="supprimer" onclick="return confirm('Supprimer définitivement ce compte ?');">Supprimer</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</div></body></html>

<?php
require_once "../config/auth.php";
$admin = exiger_admin("inscriptions");
$titre = "Inscriptions en attente";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && csrf_valide()) {
    $id = (int)($_POST["id"] ?? 0);
    $action = $_POST["action"] ?? "";
    if (in_array($action, ["valider", "refuser"], true)) {
        $statut = $action === "valider" ? "actif" : "refuse";
        $connexion->prepare("UPDATE utilisateurs SET statut = ? WHERE id = ? AND role = 'etudiant' AND statut = 'en_attente'")
                  ->execute([$statut, $id]);
        $message = $action === "valider" ? "Compte validé." : "Inscription refusée.";
    }
}

$attente = $connexion->query(
    "SELECT u.id, u.matricule, u.nom, u.email, f.nom AS filiere, u.cree_le
     FROM utilisateurs u LEFT JOIN filieres f ON f.id = u.filiere_id
     WHERE u.role = 'etudiant' AND u.statut = 'en_attente' ORDER BY u.cree_le"
)->fetchAll();

require "../includes/admin_entete.php";
?>
    <?php if ($message) { echo '<p class="ok">' . htmlspecialchars($message, ENT_QUOTES, "UTF-8") . '</p>'; } ?>
    <?php if (!$attente) { echo "<p>Aucune inscription en attente.</p>"; } else { ?>
    <table>
        <tr><th>Matricule</th><th>Nom</th><th>Email</th><th>Filière</th><th>Date</th><th></th></tr>
        <?php foreach ($attente as $a) { ?>
        <tr>
            <td><?php echo htmlspecialchars($a["matricule"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?php echo htmlspecialchars($a["nom"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?php echo htmlspecialchars($a["email"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?php echo htmlspecialchars((string)$a["filiere"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?php echo htmlspecialchars($a["cree_le"], ENT_QUOTES, "UTF-8"); ?></td>
            <td>
                <form method="POST" class="inline">
                    <?php echo csrf_champ(); ?>
                    <input type="hidden" name="id" value="<?php echo (int)$a["id"]; ?>">
                    <button name="action" value="valider">Valider</button>
                    <button name="action" value="refuser">Refuser</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
    <?php } ?>
</div></body></html>

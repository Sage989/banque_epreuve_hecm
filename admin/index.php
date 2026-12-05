<?php
require_once "../config/auth.php";
$admin = exiger_admin();
$titre = "Tableau de bord";

$stats = $connexion->query(
    "SELECT
       SUM(role='etudiant' AND statut='actif') AS actifs,
       SUM(role='etudiant' AND statut='en_attente') AS attente,
       SUM(role='etudiant' AND statut='suspendu') AS suspendus
     FROM utilisateurs"
)->fetch();
$nb_officiels = (int) $connexion->query("SELECT COUNT(*) FROM matricules_officiels")->fetchColumn();

require "../includes/admin_entete.php";
?>
    <p>Bonjour <?php echo htmlspecialchars($admin["nom"], ENT_QUOTES, "UTF-8"); ?>. Vos accès :
       <strong><?php echo htmlspecialchars($admin["permissions"] ?: "aucune permission", ENT_QUOTES, "UTF-8"); ?></strong></p>
    <table>
        <tr><th>Étudiants actifs</th><td><?php echo (int)$stats["actifs"]; ?></td></tr>
        <tr><th>Inscriptions en attente</th><td><?php echo (int)$stats["attente"]; ?></td></tr>
        <tr><th>Comptes suspendus</th><td><?php echo (int)$stats["suspendus"]; ?></td></tr>
        <tr><th>Matricules dans la liste officielle</th><td><?php echo $nb_officiels; ?></td></tr>
    </table>
</div></body></html>

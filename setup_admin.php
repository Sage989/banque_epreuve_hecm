<?php
// Usage : php setup_admin.php "Nom" email@exemple.com "MotDePasse" ; puis SUPPRIMER ce fichier.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit(); }
require_once __DIR__ . '/config/connexion.php';
[, $nom, $email, $mdp] = $argv + [null, null, null, null];
if (!$nom || !$email || !$mdp || strlen($mdp) < 8) exit("Usage : php setup_admin.php \"Nom\" email \"MotDePasse(8+)\"\n");
$connexion->prepare(
  "INSERT INTO utilisateurs (nom, email, mot_de_passe, role, permissions, statut, verifie)
   VALUES (?, ?, ?, 'admin', 'matricules,inscriptions,comptes,epreuves', 'actif', 1)"
)->execute([$nom, $email, password_hash($mdp, PASSWORD_DEFAULT)]);
echo "Administrateur créé.\n";

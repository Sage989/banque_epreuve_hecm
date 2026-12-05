<?php
// Les PDF ne sont jamais accessibles directement : uniquement via cette page, pour un compte actif
require_once "../config/auth.php";
exiger_connexion();
$r = $connexion->prepare("SELECT fichier, matiere, annee FROM epreuves WHERE id = ?");
$r->execute([(int)($_GET["id"] ?? 0)]);
$e = $r->fetch();
$chemin = $e ? __DIR__ . "/../uploads/" . basename($e["fichier"]) : "";
if (!$e || !is_file($chemin)) { http_response_code(404); exit("Document introuvable."); }
$nom = preg_replace('/[^A-Za-z0-9_-]+/', '_', $e["matiere"] . "_" . $e["annee"]) . ".pdf";
header("Content-Type: application/pdf");
header("Content-Disposition: inline; filename=\"$nom\"");
header("Content-Length: " . filesize($chemin));
header("X-Content-Type-Options: nosniff");
readfile($chemin);

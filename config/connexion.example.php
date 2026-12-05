<?php

$serveur = "localhost";
$base = "hecm_banque";
$utilisateur = "root";
$mot_de_passe = "";   // À CHANGER en production (jamais de root sans mot de passe)

try {

    $connexion = new PDO(
        "mysql:host=$serveur;dbname=$base;charset=utf8mb4",
        $utilisateur,
        $mot_de_passe
    );

    $connexion->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $connexion->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $erreur) {

    error_log($erreur->getMessage());

    die("Impossible de se connecter à la base de données.");

}

?>
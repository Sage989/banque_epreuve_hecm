<?php
// Gabarit commun des pages admin : $admin et $titre doivent être définis avant l'inclusion
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titre, ENT_QUOTES, "UTF-8"); ?> | Administration HECM</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="../images/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .adm{max-width:1000px;margin:30px auto;padding:0 20px}
        .adm nav{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:22px}
        .adm nav a{padding:8px 14px;border-radius:8px;background:#eef2ff}
        .adm table{width:100%;border-collapse:collapse;margin:14px 0;background:#fff}
        .adm th,.adm td{padding:9px 10px;border-bottom:1px solid #e5e7eb;text-align:left;font-size:14px}
        .adm .ok{color:#166534}.adm .ko{color:#b91c1c}
        .adm textarea{width:100%;min-height:140px;padding:10px}
        .adm button{padding:6px 12px;cursor:pointer}
        .adm .inline{display:inline}
    </style>
</head>
<body>
<a class="lien-evitement" href="#contenu">Aller au contenu</a>
<div class="adm" id="contenu">
    <h1><?php echo htmlspecialchars($titre, ENT_QUOTES, "UTF-8"); ?></h1>
    <nav>
        <a href="index.php">Tableau de bord</a>
        <?php if (a_permission($admin, 'inscriptions')) { ?><a href="inscriptions.php">Inscriptions</a><?php } ?>
        <?php if (a_permission($admin, 'matricules')) { ?><a href="matricules.php">Liste officielle</a><?php } ?>
        <?php if (a_permission($admin, 'epreuves')) { ?><a href="filieres.php">Filières</a><a href="epreuves.php">Épreuves</a><?php } ?>
        <?php if (a_permission($admin, 'comptes')) { ?><a href="comptes.php">Comptes</a><?php } ?>
        <a href="../index.php">Retour au site</a>
        <a href="../pages/deconnexion.php">Déconnexion</a>
    </nav>

<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Livre d'or</title>
</head>
<body>

<nav>
    <a href="index.php">Accueil</a>
    <a href="livre-or.php">Livre d’or</a>

    <?php if(isset($_SESSION['id'])): ?>
        <a href="profil.php">Profil</a>
        <a href="commentaire.php">Ajouter un commentaire</a>
        <a href="logout.php">Déconnexion</a>
    <?php else: ?>
        <a href="inscription.php">Inscription</a>
        <a href="connexion.php">Connexion</a>
    <?php endif; ?>
</nav>
<hr>

<?php
// header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($titre) ? $titre . ' — ParcoursIsilC' : 'ParcoursIsilC' ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="navbar">
    <img src="../image/image2.png" class="logo" alt="logo">

    <nav class="information">
        <ul>
            <li><a href="../index.php">Accueil</a></li>
            <li><a href="#">À propos</a></li>
            <li><a href="#">Contact</a></li>
        </ul>
    </nav>

    <div class="connexion">
        <?php if (isset($_SESSION['role'])): ?>
            <span style="font-family:Poppins; font-size:14px;">
                Bonjour, <?= htmlspecialchars($_SESSION['user']['prenom']) ?>
            </span>
            <a href="../php/logout.php">
                <button class="login">Déconnexion</button>
            </a>
        <?php else: ?>
            <a href="../php/login.php">
                <button class="login">Login</button>
            </a>
        <?php endif; ?>
    </div>
</div>
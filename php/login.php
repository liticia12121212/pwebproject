<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

require_once 'connexion.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mdp   = $_POST['password'] ?? '';

    if (empty($email) || empty($mdp)) {
        $erreur = "Veuillez remplir tous les champs.";
    } else {

        $stmt = $pdo->prepare("SELECT * FROM administrateur WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($mdp, $user['mot_de_passe'])) {
            $_SESSION['role'] = 'admin';
            $_SESSION['user'] = $user;
            $_SESSION['id']   = $user['id_admin'];
            header("Location: dashboard_admin.php");
            exit();
        }

        $stmt = $pdo->prepare("SELECT * FROM enseignant WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($mdp, $user['mot_de_passe'])) {
            $_SESSION['role'] = 'enseignant';
            $_SESSION['user'] = $user;
            $_SESSION['id']   = $user['id_enseignant'];
            header("Location: dashboard_enseignant.php");
            exit();
        }

        $stmt = $pdo->prepare("SELECT * FROM etudiant WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($mdp, $user['mot_de_passe'])) {
            $_SESSION['role'] = 'etudiant';
            $_SESSION['user'] = $user;
            $_SESSION['id']   = $user['id_etudiant'];
            header("Location: dashboard_etudiant.php");
            exit();
        }

        $erreur = "Email ou mot de passe incorrect.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="containersign">
        <div class="big-container">
            <div class="top">
                <img src="../image/image3.png" class="logo-sign" alt="logo">
                <p class="pargraphe-explique">Connectez-vous à votre espace personnel</p>
            </div>
            <div class="formulaire">
                <form action="login.php" method="POST" class="formulaire">
                    <div class="input-container">
                        <label for="email">Votre Email *</label>
                        <br>
                        <input type="email" id="email" name="email" placeholder="Entrez votre email" required>
                    </div>

                    <div class="input-container">
                        <label for="password">Mot de passe *</label>
                        <input type="password" id="password" name="password" placeholder="Mot de passe" required>
                    </div>

                    <div class="terms">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Se souvenir de moi</label>
                    </div>
                   <?php if ($erreur): ?>
                   <p style="color:red; font-size:14px;"><?= htmlspecialchars($erreur) ?></p>
                   <?php endif; ?>
                    <button type="submit" class="btn-sub">Se connecter</button>
                </form>
            </div>
        </div>

        <div class="small-container">
            <h2 class="p">Espace de gestion scolaire</h2>
            <p class="ce">Cette plateforme permet aux <span class="clr">étudiants</span>, <span class="clr">enseignants</span> et <span class="clr">administrateurs</span> d’accéder et de gérer les données académiques en toute <span class="clr">sécurité</span>.</p>
            <img src="../image/image4.png" class="logimage" alt="">
        </div>
    </div>
</body>
</html>
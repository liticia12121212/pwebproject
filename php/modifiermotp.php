<?php
session_start();
require_once 'connexion.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'etudiant') {
    header("Location: login.php");
    exit();
}

$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mdp_actuel  = $_POST['current-password']  ?? '';
    $mdp_nouveau = $_POST['new-password']      ?? '';
    $mdp_confirm = $_POST['confirm-password']  ?? '';

    // Fetch current password from DB
    $stmt = $pdo->prepare("SELECT mot_de_passe FROM etudiant WHERE id_etudiant = ?");
    $stmt->execute([$_SESSION['id']]);
    $etu = $stmt->fetch();

    if (empty($mdp_actuel) || empty($mdp_nouveau) || empty($mdp_confirm)) {
        $erreur = "Veuillez remplir tous les champs.";
    } elseif (!password_verify($mdp_actuel, $etu['mot_de_passe'])) {
        $erreur = " mot de passe incorrect.";
    } elseif ($mdp_nouveau !== $mdp_confirm) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($mdp_nouveau) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } elseif ($mdp_nouveau === $mdp_actuel) {
        $erreur = "Le nouveau mot de passe doit être différent de l'ancien.";
    } else {
        $mdp_hash = password_hash($mdp_nouveau, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE etudiant SET mot_de_passe = ? WHERE id_etudiant = ?");
        $stmt->execute([$mdp_hash, $_SESSION['id']]);
        $succes = "Mot de passe modifié avec succès.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mon mot de passe</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="co">
        <div class="options">
            <h4 class="dash-title"><i class="fa-solid fa-user-tie"></i> dashboard etudiant</h4>
            <a href="dashbordetu.php"><p class="select"><i class="fa-solid fa-chart-line"></i> Profil de l'étudiant</p></a>
            <a href="noteetud.php"><p class="select"><i class="fa-solid fa-user-graduate"></i> Notes</p></a>
            <a href="modifiermotp.php"><p class="select"><i class="fa-solid fa-fingerprint"></i> Modifier le mot de passe</p></a>
            <a href="logout.php"><p class="select"><i class="fa-solid fa-fingerprint"></i> Déconnexion</p></a>
        </div>

        <div class="main-content">
            <section class="change-password">
                <h2>Modifier mon mot de passe</h2>

                <?php if ($succes): ?>
                    <p style="color:green; font-weight:600;"><?= $succes ?>
                        <a href="dashbordetu.php">← Retour au profil</a>
                    </p>
                <?php endif; ?>
                <?php if ($erreur): ?>
                    <p style="color:red; font-weight:600;"><?= $erreur ?></p>
                <?php endif; ?>

                <form action="modifiermotp.php" method="POST" class="change-password-form">

                    <div class="input-container">
                        <label for="current-password">Mot de passe actuel *</label>
                        <input type="password" id="current-password" name="current-password"
                               placeholder="Entrez votre mot de passe actuel"
                               required>
                    </div>

                    <div class="input-container">
                        <label for="new-password">Nouveau mot de passe *</label>
                        <input type="password" id="new-password" name="new-password"
                               placeholder="Entrez votre nouveau mot de passe"
                               required>
                    </div>

                    <div class="input-container">
                        <label for="confirm-password">Confirmer le mot de passe *</label>
                        <input type="password" id="confirm-password" name="confirm-password"
                               placeholder="Confirmer votre nouveau mot de passe"
                               required>
                    </div>

                    <button type="submit" class="btn-change">Changer mon mot de passe</button>

                </form>
            </section>
        </div>
    </div>
</body>
</html>
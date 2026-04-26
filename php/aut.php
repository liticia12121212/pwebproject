<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentification</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="co">
        <div class="options">
            <h4 class="dash-title"><i class="fa-solid fa-user-tie"></i> dashboard admin</h4>
            <a href="statistique.php"><p class="select"><i class="fa-solid fa-chart-line"></i> Statistiques</p></a>
            <a href="etudiant.php"><p class="select"><i class="fa-solid fa-user-graduate"></i> Gestion des étudiants</p></a>
            <a href="prof.php"><p class="select"><i class="fa-solid fa-chalkboard-user"></i> Gestion des enseignants</p></a>
            <a href="module.php"><p class="select"><i class="fa-solid fa-book"></i> Gestion des modules</p></a>
            <a href="note.php"><p class="select"><i class="fa-solid fa-graduation-cap"></i> Gestion des notes</p></a>
            <a href="logout.php"><p class="select"><i class="fa-solid fa-fingerprint"></i> Déconnexion</p></a>
        </div>

        <div class="main-content">
            <section class="authentication">
                <h2>Authentification</h2>

                <!-- Show who is logged in -->
                <div style="margin-bottom: 24px;">
                    <p>Connecté en tant que :
                        <strong><?= htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?></strong>
                    </p>
                    <p>Rôle : <strong><?= $_SESSION['role'] ?></strong></p>
                    <p>Email : <strong><?= htmlspecialchars($_SESSION['user']['email']) ?></strong></p>
                </div>

                <div class="logout-section">
                    <a href="logout.php">
                        <button class="logout-btn">Se déconnecter</button>
                    </a>
                </div>

            </section>
        </div>
    </div>
</body>
</html>
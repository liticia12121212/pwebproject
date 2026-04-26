<?php
session_start();
require_once 'connexion.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'etudiant') {
    header("Location: login.php");
    exit();
}

// Fetch fresh student data from DB
$stmt = $pdo->prepare("SELECT * FROM etudiant WHERE id_etudiant = ?");
$stmt->execute([$_SESSION['id']]);
$etu = $stmt->fetch();


// Fetch student's notes + moyenne generale
$stmt2 = $pdo->prepare("
    SELECT 
        COUNT(n.id_note) as total_modules,
        AVG(n.note) as moyenne_simple,
        SUM(n.note * m.coefficient) / SUM(m.coefficient) as moyenne_ponderee
    FROM note n
    JOIN module m ON n.id_module = m.id_module
    WHERE n.id_etudiant = ?
");
$stmt2->execute([$_SESSION['id']]);
$stats = $stmt2->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Étudiant</title>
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
            <section class="student-profile">
                <h2>Mon Profil</h2>

                <div class="profile-info">
                    <div class="info">
                        <p><strong>Nom :</strong>
                            <?= htmlspecialchars($etu['nom'] . ' ' . $etu['prenom']) ?>
                        </p>
                        <p><strong>Matricule :</strong>
                            <?= htmlspecialchars($etu['matricule']) ?>
                        </p>
                        <p><strong>Email :</strong>
                            <?= htmlspecialchars($etu['email']) ?>
                        </p>
                        <p><strong>Date de naissance :</strong>
                            <?= htmlspecialchars($etu['date_naissance']) ?>
                        </p>
                        <p><strong>Groupe :</strong>
                            <?= htmlspecialchars($etu['groupe']) ?>
                        </p>
                    </div>

                    <!-- STATS RAPIDES -->
                    <div class="info" style="margin-top:20px;">
                        <p><strong>Modules notés :</strong>
                            <?= $stats['total_modules'] ?? 0 ?>
                        </p>
                        <p><strong>Moyenne générale :</strong>
                            <?php if ($stats['moyenne_ponderee']): ?>
                                <?= number_format($stats['moyenne_ponderee'], 2) ?>/20
                                — <span style="color:<?= $stats['moyenne_ponderee'] >= 10 ? 'green' : 'red' ?>">
                                    <?= $stats['moyenne_ponderee'] >= 10 ? 'Admis' : 'Ajourné' ?>
                                </span>
                            <?php else: ?>
                                <span style="color:#888;">Aucune note pour le moment</span>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>

                <div class="profile-actions">
                    <a href="noteetud.php">
                        <button class="btn-view">Voir mes notes</button>
                    </a>
                    <a href="modifiermotp.php">
                        <button class="btn-edit">Modifier mon mot de passe</button>
                    </a>
                </div>
            </section>
        </div>
    </div>
</body>
</html>
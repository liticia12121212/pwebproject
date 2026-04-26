<?php
session_start();
require_once 'connexion.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'etudiant') {
    header("Location: login.php");
    exit();
}

// les notes
$stmt = $pdo->prepare("
    SELECT m.intitule, m.coefficient, n.note, n.statut
    FROM note n
    JOIN module m ON n.id_module = m.id_module
    WHERE n.id_etudiant = ?
    ORDER BY m.intitule
");
$stmt->execute([$_SESSION['id']]);
$notes = $stmt->fetchAll();

// calculer moyenne
$moyenne = null;
if ($notes) {
    $total_points = 0;
    $total_coeffs = 0;
    foreach ($notes as $n) {
        $total_points += $n['note'] * $n['coefficient'];
        $total_coeffs += $n['coefficient'];
    }
    $moyenne = $total_coeffs > 0 ? $total_points / $total_coeffs : null;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Notes</title>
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
            <section class="student-grades">
                <h2>Mes Notes</h2>

                <div class="grades-list">
                    <table class="grades-table">
                        <thead>
                            <tr>
                                <th>Module</th>
                                <th>Coefficient</th>
                                <th>Note</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($notes): ?>
                                <?php foreach ($notes as $n): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($n['intitule']) ?></td>
                                        <td><?= $n['coefficient'] ?></td>
                                        <td><?= $n['note'] ?>/20</td>
                                        <td style="color:<?= $n['statut'] === 'Admis' ? 'green' : 'red' ?>">
                                            <?= htmlspecialchars($n['statut']) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align:center; color:#888;">
                                        Aucune note disponible pour le moment.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- MOYENNE GENERALE -->
                <div class="average">
                    <?php if ($moyenne !== null): ?>
                        <h3>Moyenne générale :
                            <span style="color:<?= $moyenne >= 10 ? 'green' : 'red' ?>">
                                <?= number_format($moyenne, 2) ?>/20
                            </span>
                            — <span style="color:<?= $moyenne >= 10 ? 'green' : 'red' ?>">
                                <?= $moyenne >= 10 ? 'Admis' : 'Ajourné' ?>
                            </span>
                        </h3>
                    <?php else: ?>
                        <h3>Moyenne générale : <span style="color:#888;">Non disponible</span></h3>
                    <?php endif; ?>
                </div>

                <div class="actions">
                    <a href="releve_notes.php">
                        <button class="btn-download">Télécharger mon relevé de notes</button>
                    </a>
                </div>
            </section>
        </div>
    </div>
</body>
</html>
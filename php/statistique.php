

<?php
session_start();
require_once 'connexion.php';

// Protection : only admin can access this page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// ── FETCH STATS FROM DATABASE ────────────────────────────
$total_etudiants  = $pdo->query("SELECT COUNT(*) FROM etudiant")->fetchColumn();
$total_enseignants = $pdo->query("SELECT COUNT(*) FROM enseignant")->fetchColumn();
$total_modules    = $pdo->query("SELECT COUNT(*) FROM module")->fetchColumn();

// ── FETCH MODULES LIST ───────────────────────────────────
$modules = $pdo->query("SELECT intitule FROM module")->fetchAll();

// ── FETCH STUDENTS LIST ──────────────────────────────────
$search = trim($_GET['search'] ?? '');
if ($search) {
    $stmt = $pdo->prepare("SELECT nom, prenom, matricule, groupe FROM etudiant 
                           WHERE nom LIKE ? OR prenom LIKE ? OR matricule LIKE ?");
    $stmt->execute(["%$search%", "%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT nom, prenom, matricule, groupe FROM etudiant");
}
$etudiants = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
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
            <a href="login.php"><p class="select"><i class="fa-solid fa-fingerprint"></i> Déconnexion</p></a>
        </div>

        <div class="main-content">
            <div class="stats-container">
                <div class="stat-card" style="background-color: #6f6afe;">
                    <h3>Total Etudiants</h3>
                    <p class="value"><?= $total_etudiants ?></p>
                </div>
                <div class="stat-card" style="background-color: #7a7fea;">
                    <h3>Total Enseignants</h3>
                    <p class="value"><?= $total_enseignants ?></p>
                </div>
                <div class="stat-card" style="background-color: #4d92f2;">
                    <h3>Bienvenue</h3>
                    <p class="value" style="font-size:16px;">
                        <?= htmlspecialchars($_SESSION['user']['prenom']) ?>
                    </p>
                </div>
                <div class="stat-card" style="background-color: #f48fb1;">
                    <h3>Total Modules</h3>
                    <p class="value"><?= $total_modules ?></p>
                </div>
            </div>

            <section>
                <h2 class="listee">Liste des Modules:</h2>
                <ul class="mdl">
                    <?php if ($modules): ?>
                        <?php foreach ($modules as $module): ?>
                            <li><?= htmlspecialchars($module['intitule']) ?></li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li>Aucun module ajouté pour le moment</li>
                    <?php endif; ?>
                </ul>
            </section>

            <section class="cherche">
                <h2 class="title-src">Rechercher un étudiant</h2>
                <form method="GET" action="statistique.php" style="display:flex; gap:10px;">
                    <input type="text" class="src" name="search"
                           placeholder="Rechercher par nom, matricule..."
                           value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" class="btn-src">Rechercher</button>
                </form>
            </section>

            <section>
                <h2 class="title-liste">Liste des Étudiants</h2>
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Matricule</th>
                            <th>Groupe</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($etudiants): ?>
                            <?php foreach ($etudiants as $etu): ?>
                                <tr>
                                    <td><?= htmlspecialchars($etu['nom']) ?></td>
                                    <td><?= htmlspecialchars($etu['prenom']) ?></td>
                                    <td><?= htmlspecialchars($etu['matricule']) ?></td>
                                    <td><?= htmlspecialchars($etu['groupe']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align:center; color:#888;">
                                    <?= $search ? "Aucun résultat pour \"$search\"" : "Aucun étudiant ajouté pour le moment" ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>
        </div>
    </div>
</body>
</html>
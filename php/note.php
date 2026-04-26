<?php
session_start();
require_once 'connexion.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// ── SUPPRIMER UNE NOTE ───────────────────────────────────
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM note WHERE id_note = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: note.php");
    exit();
}

// ── RECHERCHE ────────────────────────────────────────────
$search = trim($_GET['search'] ?? '');
if ($search) {
    $stmt = $pdo->prepare("
        SELECT n.id_note, e.nom, e.prenom, m.intitule, n.note, n.statut
        FROM note n
        JOIN etudiant e ON n.id_etudiant = e.id_etudiant
        JOIN module m ON n.id_module = m.id_module
        WHERE e.nom LIKE ? OR e.prenom LIKE ? OR m.intitule LIKE ?
        ORDER BY e.nom
    ");
    $stmt->execute(["%$search%", "%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("
        SELECT n.id_note, e.nom, e.prenom, m.intitule, n.note, n.statut
        FROM note n
        JOIN etudiant e ON n.id_etudiant = e.id_etudiant
        JOIN module m ON n.id_module = m.id_module
        ORDER BY e.nom
    ");
}
$notes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Notes</title>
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
            <section class="notes-management">
                <h2>Gestion des Notes</h2>

                <!-- RECHERCHE -->
                <div class="search-notes">
                    <h3>Rechercher des notes</h3>
                    <form method="GET" action="note.php" style="display:flex; gap:10px;">
                        <input type="text" name="search"
                               placeholder="Rechercher par étudiant, module..."
                               value="<?= htmlspecialchars($search) ?>">
                        <button type="submit" class="search-btn">Rechercher</button>
                    </form>
                </div>

                <!-- LISTE DES NOTES -->
                <div class="notes-list">
                    <h3>Liste des Notes</h3>
                    <table class="notes-table">
                        <thead>
                            <tr>
                                <th>Nom de l'étudiant</th>
                                <th>Module</th>
                                <th>Note</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($notes): ?>
                                <?php foreach ($notes as $n): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($n['nom'] . ' ' . $n['prenom']) ?></td>
                                        <td><?= htmlspecialchars($n['intitule']) ?></td>
                                        <td><?= $n['note'] ?>/20</td>
                                        <td><?= htmlspecialchars($n['statut']) ?></td>
                                        <td>
                                            <a href="modifier_note.php?id=<?= $n['id_note'] ?>">
                                                <button class="edit-btn">Modifier</button>
                                            </a>
                                            <a href="note.php?delete=<?= $n['id_note'] ?>"
                                               onclick="return confirm('Supprimer cette note ?')">
                                                <button class="delete-btn">Supprimer</button>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align:center; color:#888;">
                                        <?= $search ? "Aucun résultat pour \"" . htmlspecialchars($search) . "\"" : "Aucune note ajoutée pour le moment" ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- AJOUTER UNE NOTE -->
                <div class="add-note">
                    <a href="ajouter_note.php">
                        <button class="add-btn">Ajouter une note</button>
                    </a>
                </div>

            </section>
        </div>
    </div>
</body>
</html>
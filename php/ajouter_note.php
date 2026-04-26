<?php
session_start();
require_once 'connexion.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$erreur  = '';
$succes  = '';

// ── FETCH ETUDIANTS AND MODULES FOR THE DROPDOWNS ───────
$etudiants = $pdo->query("SELECT id_etudiant, nom, prenom, matricule FROM etudiant ORDER BY nom")->fetchAll();
$modules   = $pdo->query("SELECT id_module, intitule, coefficient FROM module ORDER BY intitule")->fetchAll();

// ── TRAITEMENT DU FORMULAIRE ─────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_etudiant = $_POST['id_etudiant'] ?? '';
    $id_module   = $_POST['id_module']   ?? '';
    $note        = $_POST['note']        ?? '';

    // Validation
    if (empty($id_etudiant) || empty($id_module) || $note === '') {
        $erreur = "Veuillez remplir tous les champs.";
    } elseif ($note < 0 || $note > 20) {
        $erreur = "La note doit être entre 0 et 20.";
    } else {
        // Check if note already exists for this student + module
        $check = $pdo->prepare("SELECT id_note FROM note WHERE id_etudiant = ? AND id_module = ?");
        $check->execute([$id_etudiant, $id_module]);

        if ($check->fetch()) {
            $erreur = "Cet étudiant a déjà une note pour ce module. Utilisez Modifier.";
        } else {
            // Calculate statut
            $statut = $note >= 10 ? 'Admis' : 'Ajourné';

            // Insert the note
            $stmt = $pdo->prepare("
                INSERT INTO note (id_etudiant, id_module, note, statut)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$id_etudiant, $id_module, $note, $statut]);

            $succes = "Note ajoutée avec succès.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Note</title>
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
                <h2>Ajouter une Note</h2>

                <!-- SUCCESS / ERROR MESSAGES -->
                <?php if ($succes): ?>
                    <p style="color:green; font-weight:600;"><?= $succes ?></p>
                <?php endif; ?>
                <?php if ($erreur): ?>
                    <p style="color:red; font-weight:600;"><?= $erreur ?></p>
                <?php endif; ?>

                <form method="POST" action="ajouter_note.php">

                    <!-- CHOISIR ETUDIANT -->
                    <div class="form-group">
                        <label for="id_etudiant">Étudiant</label>
                        <select name="id_etudiant" id="id_etudiant" required>
                            <option value="">-- Sélectionner un étudiant --</option>
                            <?php foreach ($etudiants as $etu): ?>
                                <option value="<?= $etu['id_etudiant'] ?>"
                                    <?= (isset($_POST['id_etudiant']) && $_POST['id_etudiant'] == $etu['id_etudiant']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($etu['nom'] . ' ' . $etu['prenom'] . ' — ' . $etu['matricule']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- CHOISIR MODULE -->
                    <div class="form-group">
                        <label for="id_module">Module</label>
                        <select name="id_module" id="id_module" required>
                            <option value="">-- Sélectionner un module --</option>
                            <?php foreach ($modules as $mod): ?>
                                <option value="<?= $mod['id_module'] ?>"
                                    <?= (isset($_POST['id_module']) && $_POST['id_module'] == $mod['id_module']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($mod['intitule'] . ' (coeff. ' . $mod['coefficient'] . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- SAISIR NOTE -->
                    <div class="form-group">
                        <label for="note">Note (0 - 20)</label>
                        <input type="number" name="note" id="note"
                               min="0" max="20" step="0.25"
                               placeholder="Ex: 14.5"
                               value="<?= htmlspecialchars($_POST['note'] ?? '') ?>"
                               required>
                    </div>

                    <div style="display:flex; gap:10px; margin-top:20px;">
                        <button type="submit" class="add-btn">Enregistrer</button>
                        <a href="note.php">
                            <button type="button" class="delete-btn">Annuler</button>
                        </a>
                    </div>

                </form>
            </section>
        </div>
    </div>
</body>
</html>
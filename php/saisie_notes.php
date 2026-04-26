<?php
session_start();
require_once 'connexion.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'enseignant') {
    header("Location: login.php");
    exit();
}

$erreur = '';
$succes = '';

// ── FETCH ONLY THIS PROFESSOR'S MODULES ──────────────────
$stmt = $pdo->prepare("
    SELECT id_module, code_module, intitule
    FROM module
    WHERE id_enseignant = ?
    ORDER BY intitule
");
$stmt->execute([$_SESSION['id']]);
$modules = $stmt->fetchAll();

// ── FETCH STUDENTS ───────────────────────────────────────
$etudiants = $pdo->query("
    SELECT id_etudiant, nom, prenom, matricule
    FROM etudiant
    ORDER BY nom
")->fetchAll();

// ── PRE-SELECT STUDENT IF COMING FROM etudianten.php ─────
$preselect_etudiant = $_GET['id_etudiant'] ?? '';

// ── TRAITEMENT ───────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_etudiant = $_POST['student']     ?? '';
    $id_module   = $_POST['subject']     ?? '';
    $note_exam   = $_POST['exam']        ?? '';
    $note_devoir = $_POST['assignment']  ?? '';
    $note_projet = $_POST['project']     ?? '';

    if (empty($id_etudiant) || empty($id_module) || $note_exam === '' || $note_devoir === '' || $note_projet === '') {
        $erreur = "Veuillez remplir tous les champs.";
    } elseif ($note_exam < 0 || $note_exam > 20 || $note_devoir < 0 || $note_devoir > 20 || $note_projet < 0 || $note_projet > 20) {
        $erreur = "Les notes doivent être entre 0 et 20.";
    } else {
        // Verify this module belongs to this professor
        $check = $pdo->prepare("SELECT id_module FROM module WHERE id_module = ? AND id_enseignant = ?");
        $check->execute([$id_module, $_SESSION['id']]);
        if (!$check->fetch()) {
            $erreur = "Vous n'êtes pas autorisé à saisir des notes pour ce module.";
        } else {
            // Calculate average : exam 50%, assignment 25%, project 25%
            $note_finale = ($note_exam * 0.5) + ($note_devoir * 0.25) + ($note_projet * 0.25);
            $statut      = $note_finale >= 10 ? 'Admis' : 'Ajourné';

            // Check if note already exists
            $exists = $pdo->prepare("SELECT id_note FROM note WHERE id_etudiant = ? AND id_module = ?");
            $exists->execute([$id_etudiant, $id_module]);

            if ($exists->fetch()) {
                // Update existing note
                $stmt = $pdo->prepare("
                    UPDATE note SET note = ?, statut = ?
                    WHERE id_etudiant = ? AND id_module = ?
                ");
                $stmt->execute([$note_finale, $statut, $id_etudiant, $id_module]);
                $succes = "Note mise à jour avec succès — Moyenne : " . number_format($note_finale, 2) . "/20 — " . $statut;
            } else {
                // Insert new note
                $stmt = $pdo->prepare("
                    INSERT INTO note (id_etudiant, id_module, note, statut)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$id_etudiant, $id_module, $note_finale, $statut]);
                $succes = "Note enregistrée avec succès — Moyenne : " . number_format($note_finale, 2) . "/20 — " . $statut;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saisie des Notes</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="co">
        <div class="options">
            <h4 class="dash-title"><i class="fa-solid fa-user-tie"></i> dashboard enseignants</h4>
            <a href="dashprof.php"><p class="select"><i class="fa-solid fa-chart-line"></i> Profil de l'Enseignant</p></a>
            <a href="etudianten.php"><p class="select"><i class="fa-solid fa-chart-line"></i> Liste des Étudiants</p></a>
            <a href="moyenne.php"><p class="select"><i class="fa-solid fa-chalkboard-user"></i> Calcul des Moyennes</p></a>
            <a href="logout.php"><p class="select"><i class="fa-solid fa-fingerprint"></i> Déconnexion</p></a>
        </div>

        <div class="main-content">
            <section class="grade-entry">
                <h2 class="section-title">Saisie des Notes</h2>

                <?php if ($succes): ?>
                    <p style="color:green; font-weight:600;"><?= $succes ?>
                        <a href="etudianten.php">← Voir la liste</a>
                    </p>
                <?php endif; ?>
                <?php if ($erreur): ?>
                    <p style="color:red; font-weight:600;"><?= $erreur ?></p>
                <?php endif; ?>

                <form class="grades-form" method="POST" action="saisie_notes.php">

                    <!-- ETUDIANT -->
                    <div class="form-group">
                        <label for="student">Sélectionner l'Étudiant :</label>
                        <select id="student" name="student" required>
                            <option value="">-- Choisir un étudiant --</option>
                            <?php foreach ($etudiants as $etu): ?>
                                <option value="<?= $etu['id_etudiant'] ?>"
                                    <?= ($preselect_etudiant == $etu['id_etudiant'] || (isset($_POST['student']) && $_POST['student'] == $etu['id_etudiant'])) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($etu['nom'] . ' ' . $etu['prenom'] . ' — ' . $etu['matricule']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- MODULE (only this professor's modules) -->
                    <div class="form-group">
                        <label for="subject">Sélectionner la Matière :</label>
                        <select id="subject" name="subject" required>
                            <option value="">-- Choisir un module --</option>
                            <?php foreach ($modules as $mod): ?>
                                <option value="<?= $mod['id_module'] ?>"
                                    <?= (isset($_POST['subject']) && $_POST['subject'] == $mod['id_module']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($mod['intitule'] . ' (' . $mod['code_module'] . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- NOTES -->
                    <div class="form-group">
                        <label for="exam">Note de l'Examen (60%) :</label>
                        <input type="number" id="exam" name="exam"
                               min="0" max="20" step="0.25"
                               placeholder="Note de l'examen"
                               value="<?= htmlspecialchars($_POST['exam'] ?? '') ?>"
                               oninput="calculerMoyenne()"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="assignment">Note du Devoir (20%) :</label>
                        <input type="number" id="assignment" name="assignment"
                               min="0" max="20" step="0.25"
                               placeholder="Note du devoir"
                               value="<?= htmlspecialchars($_POST['assignment'] ?? '') ?>"
                               oninput="calculerMoyenne()"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="project">Note du Projet (20%) :</label>
                        <input type="number" id="project" name="project"
                               min="0" max="20" step="0.25"
                               placeholder="Note du projet"
                               value="<?= htmlspecialchars($_POST['project'] ?? '') ?>"
                               oninput="calculerMoyenne()"
                               required>
                    </div>

                    <!-- MOYENNE (calculated live in JS) -->
                    <div class="form-group">
                        <label for="average">Moyenne calculée :</label>
                        <input type="text" id="average" name="average"
                               readonly placeholder="Moyenne calculée automatiquement"
                               class="readonly">
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn-submit">Sauvegarder les Notes</button>
                    </div>

                </form>
            </section>
        </div>
    </div>

    <!-- LIVE AVERAGE CALCULATION -->
    <script>
        function calculerMoyenne() {
            const exam       = parseFloat(document.getElementById('exam').value)       || 0;
            const assignment = parseFloat(document.getElementById('assignment').value) || 0;
            const project    = parseFloat(document.getElementById('project').value)    || 0;

            const moyenne = (exam * 0.6) + (assignment * 0.2) + (project * 0.2);
            const field   = document.getElementById('average');

            if (exam || assignment || project) {
                field.value  = moyenne.toFixed(2) + '/20';
                field.style.color = moyenne >= 10 ? 'green' : 'red';
            } else {
                field.value = '';
            }
        }
    </script>
</body>
</html>
<?php
session_start();
require_once 'connexion.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$erreur = '';
$succes = '';

// ── FETCH THE NOTE TO EDIT ───────────────────────────────
$id_note = $_GET['id'] ?? $_POST['id_note'] ?? '';

if (empty($id_note)) {
    header("Location: note.php");
    exit();
}

$stmt = $pdo->prepare("
    SELECT n.id_note, n.note, n.statut, n.id_etudiant, n.id_module,
           e.nom, e.prenom, e.matricule,
           m.intitule, m.coefficient
    FROM note n
    JOIN etudiant e ON n.id_etudiant = e.id_etudiant
    JOIN module m ON n.id_module = m.id_module
    WHERE n.id_note = ?
");
$stmt->execute([$id_note]);
$note_data = $stmt->fetch();

// If note doesn't exist redirect back
if (!$note_data) {
    header("Location: note.php");
    exit();
}

// ── TRAITEMENT DU FORMULAIRE ─────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nouvelle_note = $_POST['note'] ?? '';

    if ($nouvelle_note === '') {
        $erreur = "Veuillez entrer une note.";
    } elseif ($nouvelle_note < 0 || $nouvelle_note > 20) {
        $erreur = "La note doit être entre 0 et 20.";
    } else {
        // Recalculate statut
        $statut = $nouvelle_note >= 10 ? 'Admis' : 'Ajourné';

        $stmt = $pdo->prepare("
            UPDATE note SET note = ?, statut = ?
            WHERE id_note = ?
        ");
        $stmt->execute([$nouvelle_note, $statut, $id_note]);

        $succes = "Note modifiée avec succès.";

        // Refresh note_data to show updated values
        $note_data['note']   = $nouvelle_note;
        $note_data['statut'] = $statut;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une Note</title>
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
                <h2>Modifier une Note</h2>

                <!-- SUCCESS / ERROR MESSAGES -->
                <?php if ($succes): ?>
                    <p style="color:green; font-weight:600;"><?= $succes ?>
                        <a href="note.php">← Retour à la liste</a>
                    </p>
                <?php endif; ?>
                <?php if ($erreur): ?>
                    <p style="color:red; font-weight:600;"><?= $erreur ?></p>
                <?php endif; ?>

                <!-- STUDENT + MODULE INFO (read only) -->
                <div style="background:#f5f5f5; padding:16px; border-radius:8px; margin-bottom:24px;">
                    <p><strong>Étudiant :</strong>
                        <?= htmlspecialchars($note_data['nom'] . ' ' . $note_data['prenom']) ?>
                        (<?= htmlspecialchars($note_data['matricule']) ?>)
                    </p>
                    <p><strong>Module :</strong>
                        <?= htmlspecialchars($note_data['intitule']) ?>
                        (coeff. <?= $note_data['coefficient'] ?>)
                    </p>
                    <p><strong>Note actuelle :</strong>
                        <?= $note_data['note'] ?>/20
                        — <span style="color:<?= $note_data['statut'] === 'Admis' ? 'green' : 'red' ?>">
                            <?= $note_data['statut'] ?>
                          </span>
                    </p>
                </div>

                <!-- FORM -->
                <form method="POST" action="modifier_note.php">
                    <input type="hidden" name="id_note" value="<?= $note_data['id_note'] ?>">

                    <div class="form-group">
                        <label for="note">Nouvelle note (0 - 20)</label>
                        <input type="number" name="note" id="note"
                               min="0" max="20" step="0.25"
                               value="<?= $note_data['note'] ?>"
                               required>
                    </div>

                    <div style="display:flex; gap:10px; margin-top:20px;">
                        <button type="submit" class="edit-btn">Enregistrer</button>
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
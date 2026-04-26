<?php
session_start();
require_once 'connexion.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$erreur = '';
$succes = '';

// ── FETCH THE PROF TO EDIT ───────────────────────────────
$id = $_GET['id'] ?? $_POST['id_enseignant'] ?? '';

if (empty($id)) {
    header("Location: prof.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM enseignant WHERE id_enseignant = ?");
$stmt->execute([$id]);
$prof = $stmt->fetch();

if (!$prof) {
    header("Location: prof.php");
    exit();
}

// ── TRAITEMENT DU FORMULAIRE ─────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom        = trim($_POST['nom']        ?? '');
    $prenom     = trim($_POST['prenom']     ?? '');
    $email      = trim($_POST['email']      ?? '');
    $specialite = trim($_POST['specialite'] ?? '');
    $mdp        = $_POST['mot_de_passe']    ?? '';

    if (empty($nom) || empty($prenom) || empty($email)) {
        $erreur = "Veuillez remplir tous les champs obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email n'est pas valide.";
    } else {
        // Check email not taken by another prof
        $check = $pdo->prepare("
            SELECT id_enseignant FROM enseignant
            WHERE email = ? AND id_enseignant != ?
        ");
        $check->execute([$email, $id]);
        if ($check->fetch()) {
            $erreur = "Cet email est déjà utilisé par un autre enseignant.";
        } else {
            // Update with or without new password
            if (!empty($mdp)) {
                if (strlen($mdp) < 6) {
                    $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
                } else {
                    $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("
                        UPDATE enseignant
                        SET nom = ?, prenom = ?, email = ?, specialite = ?, mot_de_passe = ?
                        WHERE id_enseignant = ?
                    ");
                    $stmt->execute([$nom, $prenom, $email, $specialite, $mdp_hash, $id]);
                }
            } else {
                // No password change
                $stmt = $pdo->prepare("
                    UPDATE enseignant
                    SET nom = ?, prenom = ?, email = ?, specialite = ?
                    WHERE id_enseignant = ?
                ");
                $stmt->execute([$nom, $prenom, $email, $specialite, $id]);
            }

            if (!$erreur) {
                $succes = "Enseignant modifié avec succès.";
                // Refresh prof data
                $prof['nom']        = $nom;
                $prof['prenom']     = $prenom;
                $prof['email']      = $email;
                $prof['specialite'] = $specialite;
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
    <title>Modifier un Enseignant</title>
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
            <section class="student-management">
                <h2>Modifier un Enseignant</h2>

                <?php if ($succes): ?>
                    <p style="color:green; font-weight:600;"><?= $succes ?>
                        <a href="prof.php">← Retour à la liste</a>
                    </p>
                <?php endif; ?>
                <?php if ($erreur): ?>
                    <p style="color:red; font-weight:600;"><?= $erreur ?></p>
                <?php endif; ?>

                <form method="POST" action="modifier_prof.php">
                    <input type="hidden" name="id_enseignant" value="<?= $prof['id_enseignant'] ?>">

                    <div class="form-group">
                        <label for="nom">Nom *</label>
                        <input type="text" name="nom" id="nom"
                               value="<?= htmlspecialchars($prof['nom']) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="prenom">Prénom *</label>
                        <input type="text" name="prenom" id="prenom"
                               value="<?= htmlspecialchars($prof['prenom']) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" name="email" id="email"
                               value="<?= htmlspecialchars($prof['email']) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="specialite">Spécialité</label>
                        <input type="text" name="specialite" id="specialite"
                               value="<?= htmlspecialchars($prof['specialite'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="mot_de_passe">
                            Nouveau mot de passe
                            <span style="color:#888; font-size:12px;">(laisser vide pour ne pas changer)</span>
                        </label>
                        <input type="password" name="mot_de_passe" id="mot_de_passe"
                               placeholder="Minimum 6 caractères">
                    </div>

                    <div style="display:flex; gap:10px; margin-top:20px;">
                        <button type="submit" class="edit-btn">Enregistrer</button>
                        <a href="prof.php">
                            <button type="button" class="delete-btn">Annuler</button>
                        </a>
                    </div>

                </form>
            </section>
        </div>
    </div>
</body>
</html>
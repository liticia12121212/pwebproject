<?php
session_start();
require_once 'connexion.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$erreur = '';
$succes = '';

// ── TRAITEMENT DU FORMULAIRE ─────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom        = trim($_POST['nom']        ?? '');
    $prenom     = trim($_POST['prenom']     ?? '');
    $email      = trim($_POST['email']      ?? '');
    $specialite = trim($_POST['specialite'] ?? '');
    $mdp        = $_POST['mot_de_passe']    ?? '';
    $mdp_confirm = $_POST['mot_de_passe_confirm'] ?? '';

    // Validation
    if (empty($nom) || empty($prenom) || empty($email) || empty($mdp)) {
        $erreur = "Veuillez remplir tous les champs obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email n'est pas valide.";
    } elseif ($mdp !== $mdp_confirm) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($mdp) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        // Check if email already exists
        $check = $pdo->prepare("SELECT id_enseignant FROM enseignant WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $erreur = "Cet email est déjà utilisé.";
        } else {
            // Hash password and insert
            $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("
                INSERT INTO enseignant (nom, prenom, email, mot_de_passe, specialite)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$nom, $prenom, $email, $mdp_hash, $specialite]);
            $succes = "Enseignant ajouté avec succès.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Enseignant</title>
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
                <h2>Ajouter un Enseignant</h2>

                <?php if ($succes): ?>
                    <p style="color:green; font-weight:600;"><?= $succes ?>
                        <a href="prof.php">← Retour à la liste</a>
                    </p>
                <?php endif; ?>
                <?php if ($erreur): ?>
                    <p style="color:red; font-weight:600;"><?= $erreur ?></p>
                <?php endif; ?>

                <form method="POST" action="ajouter_prof.php">

                    <div class="form-group">
                        <label for="nom">Nom *</label>
                        <input type="text" name="nom" id="nom"
                               placeholder="Ex: Benali"
                               value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="prenom">Prénom *</label>
                        <input type="text" name="prenom" id="prenom"
                               placeholder="Ex: Karim"
                               value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" name="email" id="email"
                               placeholder="Ex: k.benali@usthb.dz"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="specialite">Spécialité</label>
                        <input type="text" name="specialite" id="specialite"
                               placeholder="Ex: Bases de données"
                               value="<?= htmlspecialchars($_POST['specialite'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="mot_de_passe">Mot de passe *</label>
                        <input type="password" name="mot_de_passe" id="mot_de_passe"
                               placeholder="Minimum 6 caractères"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="mot_de_passe_confirm">Confirmer le mot de passe *</label>
                        <input type="password" name="mot_de_passe_confirm" id="mot_de_passe_confirm"
                               placeholder="Répéter le mot de passe"
                               required>
                    </div>

                    <div style="display:flex; gap:10px; margin-top:20px;">
                        <button type="submit" class="add-btn">Enregistrer</button>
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
<?php
session_start();
require_once 'connexion.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$erreur = '';
$succes = '';

// ── FETCH THE STUDENT TO EDIT ────────────────────────────
$id = $_GET['id'] ?? $_POST['id_etudiant'] ?? '';

if (empty($id)) {
    header("Location: etudiant.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM etudiant WHERE id_etudiant = ?");
$stmt->execute([$id]);
$etu = $stmt->fetch();

if (!$etu) {
    header("Location: etudiant.php");
    exit();
}

// ── TRAITEMENT DU FORMULAIRE ─────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom            = trim($_POST['nom']            ?? '');
    $prenom         = trim($_POST['prenom']         ?? '');
    $matricule      = trim($_POST['matricule']      ?? '');
    $email          = trim($_POST['email']          ?? '');
    $date_naissance = trim($_POST['date_naissance'] ?? '');
    $groupe         = trim($_POST['groupe']         ?? '');
    $mdp            = $_POST['mot_de_passe']        ?? '';

    if (empty($nom) || empty($prenom) || empty($matricule) || empty($email) || empty($date_naissance) || empty($groupe)) {
        $erreur = "Veuillez remplir tous les champs obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email n'est pas valide.";
    } else {
        // Check matricule not taken by another student
        $check = $pdo->prepare("
            SELECT id_etudiant FROM etudiant
            WHERE matricule = ? AND id_etudiant != ?
        ");
        $check->execute([$matricule, $id]);
        if ($check->fetch()) {
            $erreur = "Ce matricule est déjà utilisé par un autre étudiant.";
        } else {
            // Check email not taken by another student
            $check2 = $pdo->prepare("
                SELECT id_etudiant FROM etudiant
                WHERE email = ? AND id_etudiant != ?
            ");
            $check2->execute([$email, $id]);
            if ($check2->fetch()) {
                $erreur = "Cet email est déjà utilisé par un autre étudiant.";
            } else {
                if (!empty($mdp)) {
                    if (strlen($mdp) < 6) {
                        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
                    } else {
                        $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare("
                            UPDATE etudiant
                            SET nom=?, prenom=?, matricule=?, email=?,
                                date_naissance=?, groupe=?, mot_de_passe=?
                            WHERE id_etudiant=?
                        ");
                        $stmt->execute([
                            $nom, $prenom, $matricule, $email,
                            $date_naissance, $groupe, $mdp_hash, $id
                        ]);
                    }
                } else {
                    $stmt = $pdo->prepare("
                        UPDATE etudiant
                        SET nom=?, prenom=?, matricule=?, email=?,
                            date_naissance=?, groupe=?
                        WHERE id_etudiant=?
                    ");
                    $stmt->execute([
                        $nom, $prenom, $matricule,
                        $email, $date_naissance, $groupe, $id
                    ]);
                }

                if (!$erreur) {
                    $succes = "Étudiant modifié avec succès.";
                    $etu['nom']            = $nom;
                    $etu['prenom']         = $prenom;
                    $etu['matricule']      = $matricule;
                    $etu['email']          = $email;
                    $etu['date_naissance'] = $date_naissance;
                    $etu['groupe']         = $groupe;
                }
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
    <title>Modifier un Étudiant</title>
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
                <h2>Modifier un Étudiant</h2>

                <?php if ($succes): ?>
                    <p style="color:green; font-weight:600;"><?= $succes ?>
                        <a href="etudiant.php">← Retour à la liste</a>
                    </p>
                <?php endif; ?>
                <?php if ($erreur): ?>
                    <p style="color:red; font-weight:600;"><?= $erreur ?></p>
                <?php endif; ?>

                <form method="POST" action="modifier_etudiant.php">
                    <input type="hidden" name="id_etudiant" value="<?= $etu['id_etudiant'] ?>">

                    <div class="form-group">
                        <label for="nom">Nom *</label>
                        <input type="text" name="nom" id="nom"
                               value="<?= htmlspecialchars($etu['nom']) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="prenom">Prénom *</label>
                        <input type="text" name="prenom" id="prenom"
                               value="<?= htmlspecialchars($etu['prenom']) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="matricule">Matricule *</label>
                        <input type="text" name="matricule" id="matricule"
                               value="<?= htmlspecialchars($etu['matricule']) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" name="email" id="email"
                               value="<?= htmlspecialchars($etu['email']) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="date_naissance">Date de naissance *</label>
                        <input type="date" name="date_naissance" id="date_naissance"
                               value="<?= htmlspecialchars($etu['date_naissance']) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="groupe">Groupe *</label>
                        <select name="groupe" id="groupe" required>
                            <?php
                            $groupes = ['G1','G2','G3','G4','G5','G6','G7','G8'];
                            foreach ($groupes as $g):
                            ?>
                                <option value="<?= $g ?>"
                                    <?= $etu['groupe'] === $g ? 'selected' : '' ?>>
                                    <?= $g ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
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
                        <a href="etudiant.php">
                            <button type="button" class="delete-btn">Annuler</button>
                        </a>
                    </div>

                </form>
            </section>
        </div>
    </div>
</body>
</html>
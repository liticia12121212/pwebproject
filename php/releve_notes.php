<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require_once 'connexion.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'etudiant') {
    header("Location: login.php");
    exit();
}

// ── FETCH STUDENT INFO ───────────────────────────────────
$stmt = $pdo->prepare("SELECT * FROM etudiant WHERE id_etudiant = ?");
$stmt->execute([$_SESSION['id']]);
$etu = $stmt->fetch();

// ── FETCH NOTES ──────────────────────────────────────────
$stmt2 = $pdo->prepare("
    SELECT m.code_module, m.intitule, m.coefficient, n.note, n.statut
    FROM note n
    JOIN module m ON n.id_module = m.id_module
    WHERE n.id_etudiant = ?
    ORDER BY m.code_module
");
$stmt2->execute([$_SESSION['id']]);
$notes = $stmt2->fetchAll();

// ── CALCULATE WEIGHTED AVERAGE ───────────────────────────
$moyenne       = null;
$total_points  = 0;
$total_coeffs  = 0;
foreach ($notes as $n) {
    $total_points += $n['note'] * $n['coefficient'];
    $total_coeffs += $n['coefficient'];
}
if ($total_coeffs > 0) {
    $moyenne = $total_points / $total_coeffs;
}

$statut_general = $moyenne !== null ? ($moyenne >= 10 ? 'ADMIS(E)' : 'AJOURNÉ(E)') : 'N/A';
$annee          = date('Y') . '/' . (date('Y') + 1);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Relevé de Notes — <?= htmlspecialchars($etu['nom'] . ' ' . $etu['prenom']) ?></title>
    <style>
        /* ── SCREEN STYLES ── */
        body {
            font-family: 'Times New Roman', serif;
            background: #f0f0f0;
            margin: 0;
            padding: 20px;
        }

        .actions {
            text-align: center;
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .btn-print {
            background: #1a3a6b;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
        }

        .btn-back {
            background: #888;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
        }

        /* ── DOCUMENT STYLES ── */
        .document {
            background: white;
            max-width: 800px;
            margin: 0 auto;
            padding: 40px 50px;
            box-shadow: 0 0 20px rgba(0,0,0,0.15);
            border-top: 6px solid #1a3a6b;
        }

        /* Header */
        .doc-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #1a3a6b;
            padding-bottom: 20px;
        }

        .doc-header .country {
            font-size: 13px;
            letter-spacing: 1px;
            color: #444;
        }

        .doc-header .ministry {
            font-size: 13px;
            color: #444;
            margin: 4px 0;
        }

        .doc-header .university {
            font-size: 16px;
            font-weight: bold;
            margin: 8px 0;
            color: #1a3a6b;
        }

        .doc-header .faculty {
            font-size: 13px;
            color: #444;
        }

        .doc-title {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 2px;
            margin: 24px 0;
            text-transform: uppercase;
            color: #1a3a6b;
            text-decoration: underline;
        }

        /* Student info */
        .student-info {
            border: 1px solid #ccc;
            border-radius: 6px;
            padding: 16px 20px;
            margin-bottom: 24px;
            background: #fafafa;
        }

        .student-info table {
            width: 100%;
            border-collapse: collapse;
        }

        .student-info td {
            padding: 5px 10px;
            font-size: 14px;
        }

        .student-info td:first-child {
            font-weight: bold;
            width: 180px;
            color: #333;
        }

        /* Notes table */
        .notes-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
            font-size: 14px;
        }

        .notes-table thead {
            background: #1a3a6b;
            color: white;
        }

        .notes-table th {
            padding: 10px 12px;
            text-align: left;
        }

        .notes-table td {
            padding: 9px 12px;
            border-bottom: 1px solid #ddd;
        }

        .notes-table tbody tr:nth-child(even) {
            background: #f5f7fa;
        }

        .admis  { color: green; font-weight: bold; }
        .ajourn { color: red;   font-weight: bold; }

        /* Moyenne box */
        .moyenne-box {
            border: 2px solid #1a3a6b;
            border-radius: 6px;
            padding: 14px 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f0f4ff;
        }

        .moyenne-box .label {
            font-size: 16px;
            font-weight: bold;
            color: #1a3a6b;
        }

        .moyenne-box .value {
            font-size: 22px;
            font-weight: bold;
        }

        .moyenne-box .statut {
            font-size: 16px;
            font-weight: bold;
            padding: 6px 16px;
            border-radius: 4px;
            color: white;
            background: <?= $moyenne >= 10 ? '#27ae60' : '#e74c3c' ?>;
        }

        /* Footer */
        .doc-footer {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #555;
        }

        .signature {
            text-align: center;
        }

        .signature .sig-title {
            font-weight: bold;
            margin-bottom: 50px;
        }

        .signature .sig-line {
            border-top: 1px solid #333;
            width: 180px;
            margin: 0 auto;
        }

        /* ── PRINT STYLES ── */
        @media print {
            body { background: white; padding: 0; }
            .actions { display: none; }
            .document {
                box-shadow: none;
                border-top: none;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <!-- BUTTONS (hidden when printing) -->
    <div class="actions">
        <a href="noteetud.php" class="btn-back">← Retour</a>
        <button class="btn-print" onclick="window.print()">
            🖨️ Imprimer / Sauvegarder en PDF
        </button>
    </div>

    <!-- OFFICIAL DOCUMENT -->
    <div class="document">

        <!-- EN-TÊTE OFFICIEL -->
        <div class="doc-header">
            <p class="country">République Algérienne Démocratique et Populaire</p>
            <p class="ministry">Ministère de l'Enseignement Supérieur et de la Recherche Scientifique</p>
            <p class="university">Université des Sciences et de la Technologie Houari Boumediene (USTHB)</p>
            <p class="faculty">Faculté d'Informatique — Département ISIL</p>
        </div>

        <div class="doc-title">Relevé de Notes</div>

        <!-- INFOS ÉTUDIANT -->
        <div class="student-info">
            <table>
                <tr>
                    <td>Nom et Prénom :</td>
                    <td><?= htmlspecialchars($etu['nom'] . ' ' . $etu['prenom']) ?></td>
                </tr>
                <tr>
                    <td>Matricule :</td>
                    <td><?= htmlspecialchars($etu['matricule']) ?></td>
                </tr>
                <tr>
                    <td>Email :</td>
                    <td><?= htmlspecialchars($etu['email']) ?></td>
                </tr>
                <tr>
                    <td>Groupe :</td>
                    <td><?= htmlspecialchars($etu['groupe']) ?></td>
                </tr>
                <tr>
                    <td>Année universitaire :</td>
                    <td><?= $annee ?></td>
                </tr>
                <tr>
                    <td>Date d'édition :</td>
                    <td><?= date('d/m/Y') ?></td>
                </tr>
            </table>
        </div>

        <!-- TABLEAU DES NOTES -->
        <table class="notes-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Module</th>
                    <th>Coefficient</th>
                    <th>Note /20</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($notes): ?>
                    <?php foreach ($notes as $n): ?>
                        <tr>
                            <td><?= htmlspecialchars($n['code_module']) ?></td>
                            <td><?= htmlspecialchars($n['intitule']) ?></td>
                            <td><?= $n['coefficient'] ?></td>
                            <td><?= number_format($n['note'], 2) ?></td>
                            <td class="<?= $n['statut'] === 'Admis' ? 'admis' : 'ajourn' ?>">
                                <?= htmlspecialchars($n['statut']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center; color:#888;">
                            Aucune note disponible.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- MOYENNE GÉNÉRALE -->
        <div class="moyenne-box">
            <span class="label">Moyenne Générale pondérée :</span>
            <span class="value">
                <?= $moyenne !== null ? number_format($moyenne, 2) . ' / 20' : 'N/A' ?>
            </span>
            <span class="statut"><?= $statut_general ?></span>
        </div>

        <!-- PIED DE PAGE OFFICIEL -->
        <div class="doc-footer">
            <div>
                <p>Document généré le <?= date('d/m/Y à H:i') ?></p>
                <p>Plateforme ParcoursIsilC — USTHB</p>
            </div>
            <div class="signature">
                <p class="sig-title">Le Chef de Département</p>
                <div class="sig-line"></div>
                <p>Cachet et Signature</p>
            </div>
        </div>

    </div>

</body>
</html>
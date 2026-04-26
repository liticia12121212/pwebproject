<!-- <?php
/* require_once 'connexion.php';

$groupes = ['G1', 'G2', 'G3', 'G4'];

$prenoms = ['Ali', 'Mohamed', 'Karim', 'Yacine', 'Bilal', 'Rayan', 'Amine', 'Sofiane',
            'Lina', 'Sara', 'Nour', 'Imane', 'Asma', 'Rania', 'Wafa', 'Meriem',
            'Hamza', 'Walid', 'Nassim', 'Adel', 'Fares', 'Mehdi', 'Zakaria', 'Ayoub'];

$noms = ['Benali', 'Meziane', 'Kaci', 'Hamdani', 'Aouad', 'Bouzidi', 'Cherif', 'Dali',
         'Ferhat', 'Ghozali', 'Hamidi','Idjoubar', 'Idir', 'Jaber', 'Kacem', 'Larbi', 'Mansouri','Moussaoui',
         'Moussous','Nouri', 'Oukil', 'Rahmani', 'Saadi', 'Taleb', 'Umar', 'Yazid', 'Zerrouk'];

$inserted = 0;
$errors   = 0;

for ($i = 1; $i <= 100; $i++) {
    // Generate matricule : 2024 + 8 random digits
    $matricule = '2024' . str_pad($i, 8, '0', STR_PAD_LEFT);


    $nom    = $noms[array_rand($noms)];
    $prenom = $prenoms[array_rand($prenoms)];

    $year  = rand(2000, 2004);
    $month = str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT);
    $day   = str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT);
    $ddn   = "$year-$month-$day";

    $mdp_hash = password_hash($ddn, PASSWORD_DEFAULT);
    
    $email = strtolower($prenom . '.' . $nom . $i . '.' . rand(100,999) . '@usthb.dz');

    $groupe = $groupes[array_rand($groupes)];

    try {
        $stmt = $pdo->prepare("
            INSERT INTO etudiant (matricule, nom, prenom, date_naissance, email, mot_de_passe, groupe)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$matricule, $nom, $prenom, $ddn, $email, $mdp_hash, $groupe]);
        $inserted++;
    } catch (PDOException $e) {
        $errors++;
    }
}

echo " $inserted étudiants insérés avec succès.<br>";
if ($errors > 0) {
    echo "⚠️ $errors erreurs (doublons ignorés).";
} */
?> -->
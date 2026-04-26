<?php
$host = 'localhost';
$dbname = 'progress'; // Ta base de données
$user = 'admin_projet';
$pass = '1234'; // Doit correspondre à ce que tu as tapé dans le Shell

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connexion réussie !";
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
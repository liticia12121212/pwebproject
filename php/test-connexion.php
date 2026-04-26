<?php
// On utilise 127.0.0.1 au lieu de localhost
$host = '127.0.0.1'; 
$dbname = 'progress';
$user = 'admin_projet';
$pass = '1234';

try {
    // Connexion avec 127.0.0.1
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<h1>Connexion réussie via 127.0.0.1 !</h1>";
} catch (PDOException $e) {
    echo "<h1>Erreur : " . $e->getMessage() . "</h1>";
    echo "<p>Vérifie bien que le nom de la base est 'progress' dans phpMyAdmin.</p>";
}
?>
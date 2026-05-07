<?php
// Configuration de la base de données
$host = 'localhost';
$dbname = 'portfolio';
$user = 'root';
$password = ''; // À modifier selon votre configuration locale

try {
    // Création de l'instance PDO avec gestion des erreurs
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// L'URL de base est corrigée pour correspondre au dossier exact de votre projet sur XAMPP
define('BASE_URL', '/stu_showcase_2/'); 
?>
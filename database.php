<?php
$host = 'localhost';
$db   = 'portfolio';
$user = 'root';
$pass = '';

define('BASE_URL', '/stu_showcase_2/'); 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}


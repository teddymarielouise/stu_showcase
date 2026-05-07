<?php
session_start();
require_once '../database.php';

// Récupérer la liste des portfolios créés par les utilisateurs
// On joint la table portfolio avec users pour obtenir les informations de base
$stmt = $pdo->prepare("
    SELECT p.portfolio_id as id, p.user_name as name, u.formation 
    FROM portfolio p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.portfolio_id DESC
");
$stmt->execute();
$portfolios = $stmt->fetchAll(PDO::FETCH_ASSOC);

$site_name = "Portfolia";
$layoutTitle = "Accueil - " . $site_name;
$template = 'homePage'; 

require '../layout/layout.phtml';
?>
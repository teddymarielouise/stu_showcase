<?php
session_start();
require_once '../database.php';

// Récupérer l'ID de l'utilisateur pour le portfolio à afficher
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: homePage.php');
    exit();
}

$user_id = (int) $_GET['id'];

// 1. Récupérer les infos de l'utilisateur
$stmtUser = $pdo->prepare("SELECT firstName, lastName, formation, goal FROM users WHERE id = ?");
$stmtUser->execute([$user_id]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: homePage.php');
    exit();
}

// 2. Récupérer les détails du portfolio
$stmtPort = $pdo->prepare("SELECT * FROM portfolio WHERE user_id = ?");
$stmtPort->execute([$user_id]);
$portfolio = $stmtPort->fetch(PDO::FETCH_ASSOC);

// 3. Récupérer l'image de profil
$stmtImg = $pdo->prepare("SELECT image_path FROM image WHERE user_id = ? LIMIT 1");
$stmtImg->execute([$user_id]);
$profile_pic = $stmtImg->fetch();

// 4. Récupérer les liens sociaux
$portfolio_id = $portfolio['portfolio_id'] ?? 0;
$stmtLinks = $pdo->prepare("SELECT * FROM link WHERE portfolio_id = ?");
$stmtLinks->execute([$portfolio_id]);
$links = $stmtLinks->fetchAll(PDO::FETCH_ASSOC);

// 5. Récupérer les projets
$stmtProj = $pdo->prepare("SELECT * FROM projects WHERE user_id = ? ORDER BY project_id DESC");
$stmtProj->execute([$user_id]);
$projects = $stmtProj->fetchAll(PDO::FETCH_ASSOC);

// 6. Récupérer les expériences
$stmtExp = $pdo->prepare("SELECT * FROM experiences WHERE user_id = ? ORDER BY start_date DESC");
$stmtExp->execute([$user_id]);
$experiences = $stmtExp->fetchAll(PDO::FETCH_ASSOC);

$site_name = "Portfolia";
$layoutTitle = "Portfolio de " . htmlspecialchars($user['firstName'] . ' ' . $user['lastName']);
$template = 'portfolioPage';

require '../layout/layout.phtml';
?>
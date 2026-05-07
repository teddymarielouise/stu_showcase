<?php
session_start();
require_once '../database.php';

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: loginPage.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Récupération de l'utilisateur
$stmtUser = $pdo->prepare("SELECT firstName, lastName, formation FROM users WHERE id = ?");
$stmtUser->execute([$user_id]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

// Récupération des projets
$stmtProjects = $pdo->prepare("SELECT * FROM projects WHERE user_id = ? ORDER BY project_id DESC");
$stmtProjects->execute([$user_id]);
$projects = $stmtProjects->fetchAll(PDO::FETCH_ASSOC);

// Récupération des expériences
$stmtExp = $pdo->prepare("SELECT * FROM experiences WHERE user_id = ? ORDER BY start_date DESC");
$stmtExp->execute([$user_id]);
$experiences = $stmtExp->fetchAll(PDO::FETCH_ASSOC);

// Récupération des compétences
$stmtSkills = $pdo->prepare("SELECT * FROM skills WHERE user_id = ? ORDER BY category, competence_name");
$stmtSkills->execute([$user_id]);
$skills = $stmtSkills->fetchAll(PDO::FETCH_ASSOC);

// Récupération des certificats
$stmtCert = $pdo->prepare("SELECT * FROM certificates WHERE user_id = ? ORDER BY cert_id DESC");
$stmtCert->execute([$user_id]);
$certificates = $stmtCert->fetchAll(PDO::FETCH_ASSOC);

$site_name = "Portfolia";
$layoutTitle = "Tableau de bord - " . $site_name;
$template = 'dashboardPage';

require '../layout/layout.phtml';
?>
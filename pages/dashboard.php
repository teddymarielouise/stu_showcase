<?php
session_start();
require_once '../database.php';

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: loginPage.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$stmtUser = $pdo->prepare("SELECT firstName, lastName, formation FROM users WHERE id = ?");
$stmtUser->execute([$user_id]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

$stmtProjects = $pdo->prepare("SELECT * FROM projects WHERE user_id = ? ORDER BY project_id DESC");
$stmtProjects->execute([$user_id]);
$projects = $stmtProjects->fetchAll(PDO::FETCH_ASSOC);

$stmtExp = $pdo->prepare("SELECT * FROM experiences WHERE user_id = ? ORDER BY start_date DESC");
$stmtExp->execute([$user_id]);
$experiences = $stmtExp->fetchAll(PDO::FETCH_ASSOC);

$stmtSkills = $pdo->prepare("SELECT * FROM skills WHERE user_id = ? ORDER BY category, competence_name");
$stmtSkills->execute([$user_id]);
$skills = $stmtSkills->fetchAll(PDO::FETCH_ASSOC);

$stmtCert = $pdo->prepare("SELECT * FROM certificates WHERE user_id = ? ORDER BY cert_id DESC");
$stmtCert->execute([$user_id]);
$certificates = $stmtCert->fetchAll(PDO::FETCH_ASSOC);

$stmtMessages = $pdo->prepare("SELECT * FROM contact WHERE user_id = ? ORDER BY created_at DESC");
$stmtMessages->execute([$user_id]);
$messages = $stmtMessages->fetchAll(PDO::FETCH_ASSOC);

$unreadCount = 0;
foreach ($messages as $msg) {
    if ((int)$msg['is_read'] === 0) {
        $unreadCount++;
    }
}

$site_name = "Portfolia";
$layoutTitle = "Tableau de bord - " . $site_name;
$template = 'dashboardPage';

require '../layout/layout.phtml';
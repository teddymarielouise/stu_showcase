<?php
session_start();
require_once '../database.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: homePage.php');
    exit();
}

$user_id = (int) $_GET['id'];

$stmtUser = $pdo->prepare("SELECT firstName, lastName, formation, goal FROM users WHERE id = ?");
$stmtUser->execute([$user_id]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: homePage.php');
    exit();
}

$stmtPort = $pdo->prepare("SELECT * FROM portfolio WHERE user_id = ?");
$stmtPort->execute([$user_id]);
$portfolioData = $stmtPort->fetch(PDO::FETCH_ASSOC);

if ($portfolioData === false) {
    $portfolioData = [];
}

$portfolio = array_merge($user, $portfolioData);
if (!isset($portfolio['user_id'])) {
    $portfolio['user_id'] = $user_id;
}

$stmtImg = $pdo->prepare("SELECT image_path FROM image WHERE user_id = ? LIMIT 1");
$stmtImg->execute([$user_id]);
$profileImage = $stmtImg->fetch(PDO::FETCH_ASSOC);
if ($profileImage === false) {
    $profileImage = [];
}

$portfolio_id = $portfolioData['portfolio_id'] ?? 0;
$links = [];
if ($portfolio_id) {
    $stmtLinks = $pdo->prepare("SELECT * FROM link WHERE portfolio_id = ?");
    $stmtLinks->execute([$portfolio_id]);
    $links = $stmtLinks->fetchAll(PDO::FETCH_ASSOC);
}

$stmtProj = $pdo->prepare("SELECT * FROM projects WHERE user_id = ? ORDER BY project_id DESC");
$stmtProj->execute([$user_id]);
$projects = $stmtProj->fetchAll(PDO::FETCH_ASSOC);

$stmtExp = $pdo->prepare("SELECT * FROM experiences WHERE user_id = ? ORDER BY start_date DESC");
$stmtExp->execute([$user_id]);
$experiences = $stmtExp->fetchAll(PDO::FETCH_ASSOC);

$stmtSkills = $pdo->prepare("SELECT * FROM skills WHERE user_id = ? ORDER BY category, competence_name");
$stmtSkills->execute([$user_id]);
$skills = $stmtSkills->fetchAll(PDO::FETCH_ASSOC);

$stmtCert = $pdo->prepare("SELECT * FROM certificates WHERE user_id = ? ORDER BY cert_id DESC");
$stmtCert->execute([$user_id]);
$certificates = $stmtCert->fetchAll(PDO::FETCH_ASSOC);

$site_name = "Portfolia";
$layoutTitle = "Portfolio de " . htmlspecialchars($user['firstName'] . ' ' . $user['lastName']);

$template = (!empty($portfolioData['template_theme']))
    ? $portfolioData['template_theme']
    : 'portfolioPage';

require '../layout/layout.phtml';
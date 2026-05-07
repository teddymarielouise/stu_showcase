<?php
session_start();
require_once '../database.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: homePage.php');
    exit();
}

$project_id = (int) $_GET['id'];

// Récupérer les détails du projet et les informations du propriétaire
$stmt = $pdo->prepare("SELECT p.*, u.firstName, u.lastName 
                       FROM projects p 
                       JOIN users u ON p.user_id = u.id 
                       WHERE p.project_id = ?");
$stmt->execute([$project_id]);
$project = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$project) {
    header('Location: homePage.php');
    exit();
}

$site_name = "Portfolia";
$layoutTitle = htmlspecialchars($project['title']) . " - " . $site_name;
$template = 'projectPage'; 

require '../layout/layout.phtml';
?>
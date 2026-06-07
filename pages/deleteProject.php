<?php
session_start();
require_once '../database.php';

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: loginPage.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$project_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$project_id) {
    header('Location: dashboard.php');
    exit();
}

$stmt = $pdo->prepare("SELECT image FROM projects WHERE project_id = ? AND user_id = ?");
$stmt->execute([$project_id, $user_id]);
$project = $stmt->fetch(PDO::FETCH_ASSOC);

if ($project) {
    if (!empty($project['image']) && file_exists('../' . $project['image'])) {
        unlink('../' . $project['image']);
    }

    $deleteStmt = $pdo->prepare("DELETE FROM projects WHERE project_id = ? AND user_id = ?");
    $deleteStmt->execute([$project_id, $user_id]);
}

header('Location: dashboard.php');
exit();
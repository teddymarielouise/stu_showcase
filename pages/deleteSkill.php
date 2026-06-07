<?php
session_start();
require_once '../database.php';

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: loginPage.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$skill_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$skill_id) {
    header('Location: dashboard.php');
    exit();
}

$stmt = $pdo->prepare("DELETE FROM skills WHERE skill_id = ? AND user_id = ?");
$stmt->execute([$skill_id, $user_id]);

header('Location: dashboard.php');
exit();
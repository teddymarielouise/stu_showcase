<?php
session_start();
require_once '../database.php';

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: loginPage.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$experience_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$experience_id) {
    header('Location: dashboard.php');
    exit();
}

// Vérifier la propriété de l'expérience avant la suppression
$stmt = $pdo->prepare("DELETE FROM experiences WHERE experience_id = ? AND user_id = ?");
$stmt->execute([$experience_id, $user_id]);

header('Location: dashboard.php');
exit();
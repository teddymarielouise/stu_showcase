<?php
session_start();
require_once '../database.php';

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: loginPage.php');
    exit();
}

$user_id    = $_SESSION['user_id'];
$contact_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$contact_id) {
    header('Location: dashboard.php');
    exit();
}

$stmt = $pdo->prepare("UPDATE contact SET is_read = 1 WHERE contact_id = ? AND user_id = ?");
$stmt->execute([$contact_id, $user_id]);

header('Location: dashboard.php#messages');
exit();
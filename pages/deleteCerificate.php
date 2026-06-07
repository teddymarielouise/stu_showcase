<?php
session_start();
require_once '../database.php';

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: loginPage.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$cert_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$cert_id) {
    header('Location: dashboard.php');
    exit();
}

$stmt = $pdo->prepare("SELECT image_path FROM certificates WHERE cert_id = ? AND user_id = ?");
$stmt->execute([$cert_id, $user_id]);
$cert = $stmt->fetch(PDO::FETCH_ASSOC);

if ($cert !== false) {
    if (!empty($cert['image_path']) && file_exists('../' . $cert['image_path'])) {
        unlink('../' . $cert['image_path']);
    }

    $deleteStmt = $pdo->prepare("DELETE FROM certificates WHERE cert_id = ? AND user_id = ?");
    $deleteStmt->execute([$cert_id, $user_id]);
}

header('Location: dashboard.php');
exit();
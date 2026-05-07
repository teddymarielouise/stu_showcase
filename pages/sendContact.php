<?php
session_start();
require_once '../database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $target_user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    $sender_email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $message = trim($_POST['message'] ?? '');

    if (!$target_user_id || !$sender_email || empty($message)) {
        $_SESSION['contact_error'] = "Veuillez fournir un email valide et un message.";
        header("Location: portfolio.php?id=" . ($target_user_id ?: ''));
        exit();
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO contact (user_id, email, message, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$target_user_id, $sender_email, $message]);
        
        $_SESSION['contact_success'] = "Votre message a bien été envoyé.";
    } catch (PDOException $e) {
        $_SESSION['contact_error'] = "Désolé, une erreur technique est survenue.";
    }

    header("Location: portfolio.php?id=" . $target_user_id . "#contact");
    exit();
}

header('Location: homePage.php');
exit();
<?php
session_start();
require_once '../database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $target_user_id = filter_input(INPUT_POST, 'target_user_id', FILTER_VALIDATE_INT);
    $portfolio_id   = filter_input(INPUT_POST, 'portfolio_id',   FILTER_VALIDATE_INT);
    $sender_email   = filter_input(INPUT_POST, 'sender_email',   FILTER_VALIDATE_EMAIL);
    $message        = trim($_POST['message'] ?? '');

    if (isset($_SESSION['logged']) && $_SESSION['logged'] === true && (int)$_SESSION['user_id'] === (int)$target_user_id) {
        $_SESSION['contact_error'] = "Vous ne pouvez pas vous envoyer un message à vous-même.";
        header("Location: portfolio.php?id=" . $target_user_id . "#contact");
        exit();
    }

    if (!$target_user_id || !$portfolio_id || !$sender_email || empty($message)) {
        $_SESSION['contact_error'] = "Veuillez remplir tous les champs avec une adresse email valide.";
        $redirect_id = $portfolio_id ?: 1;
        header("Location: portfolio.php?id=" . $redirect_id . "#contact");
        exit();
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO contact (user_id, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$target_user_id, $sender_email, $message]);

        $_SESSION['contact_success'] = "Votre message a été envoyé avec succès !";
    } catch (PDOException $e) {
        $_SESSION['contact_error'] = "Une erreur est survenue lors de l'envoi de votre message.";
    }

    header("Location: portfolio.php?id=" . $portfolio_id . "#contact");
    exit();
} else {
    header("Location: homePage.php");
    exit();
}
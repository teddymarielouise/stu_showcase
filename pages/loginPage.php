<?php
session_start();
require_once '../database.php';

if (isset($_SESSION['logged']) && $_SESSION['logged'] === true) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password']      ?? '';

    // Validation de l'email côté serveur
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Veuillez entrer une adresse email valide.";
    } elseif (empty($password)) {
        $error = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT id, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['logged']  = true;
            $_SESSION['user_id'] = $user['id'];

            header('Location: dashboard.php');
            exit();
        } else {
            $error = "Identifiants invalides.";
        }
    }
}

$site_name   = "Portfolia";
$layoutTitle = "Connexion - " . $site_name;
$template    = 'loginPage';

require '../layout/layout.phtml';
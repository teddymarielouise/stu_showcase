<?php
require_once '../database.php';

if (isset($_SESSION['logged']) && $_SESSION['logged'] === true) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName  = trim($_POST['lastName']  ?? '');
    $email     = trim($_POST['email']     ?? '');
    $password  = $_POST['password']       ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Veuillez entrer une adresse email valide.";
    } elseif (empty($firstName) || empty($lastName) || empty($password)) {
        $error = "Tous les champs sont obligatoires.";
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = "Cet email est déjà utilisé.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (firstName, lastName, email, password, role) VALUES (?, ?, ?, ?, 1)");
            if ($stmt->execute([$firstName, $lastName, $email, $hashedPassword])) {
                header('Location: loginPage.php?registered=1');
                exit();
            } else {
                $error = "Une erreur est survenue lors de l'inscription.";
            }
        }
    }
}

$site_name   = "Portfolia";
$layoutTitle = "Inscription - " . $site_name;
$template    = 'registerPage';

require '../layout/layout.phtml';
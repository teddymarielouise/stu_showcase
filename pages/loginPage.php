<?php
session_start();
require_once '../database.php';

// Si l'utilisateur est déjà connecté, on le redirige vers le dashboard
if (isset($_SESSION['logged']) && $_SESSION['logged'] === true) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT id, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Authentification réussie
            $_SESSION['logged'] = true;
            $_SESSION['user_id'] = $user['id'];
            
            header('Location: dashboard.php');
            exit();
        } else {
            $error = "Identifiants invalides.";
        }
    } else {
        $error = "Veuillez remplir tous les champs.";
    }
}

$site_name = "Portfolia";
$layoutTitle = "Connexion - " . $site_name;
$template = 'loginPage';

require '../layout/layout.phtml';
?>
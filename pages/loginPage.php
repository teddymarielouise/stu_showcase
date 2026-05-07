<?php
session_start();
require_once '../database.php';
require_once '../repository/UserRepository.php';

$site_name = "Portfolia";
$layoutTitle = "Connexion - " . $site_name; 
$template = 'loginPage';

if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $userRepo = new UserRepository($pdo);
    $user = $userRepo->findByEmail($email);

if ($user && password_verify($password, $user['password'])) {
        // --- CORRECTION ICI ---
        session_regenerate_id(true); // Supprime l'ancien ID de session et en crée un nouveau
        
        $_SESSION['logged'] = true;
        $_SESSION['user_id'] = $user['id'];
        
        header('Location: ../index.php');
        exit();
    } else {
        $_SESSION['error'] = "Identifiants incorrects.";
        header('Location: loginPage.php');
        exit();
    }
}

// On définit le template à charger dans le layout
$template = 'loginPage'; 
// On n'inclut QUE le layout qui, lui, appellera loginPage.phtml
include '../layout/layout.phtml'; 
?>
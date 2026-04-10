<?php
session_start();
// require_once '../database.php';
//require_once '../UserRepository.php';

if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 1. On instancie le repository en lui passant la connexion PDO
    $userRepo = new UserRepository($pdo);

    // 2. On cherche l'utilisateur par son email
    $user = $userRepo->findByEmail($email);

    // 3. Vérification : l'utilisateur existe-t-il ET le mot de passe est-il correct ?
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['logged'] = true;
        $_SESSION['user_id'] = $user['id'];
        
        header('Location: page1.php');
        exit();
    } else {
        // En cas d'erreur, on évite de préciser si c'est l'email ou le mot de passe 
        // pour des raisons de sécurité.
        $_SESSION['error'] = "Identifiants incorrects.";
        header('Location: index.phtml');
        exit();
    }
}

include 'loginPage.phtml';
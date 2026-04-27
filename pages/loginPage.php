<?php
session_start();
require_once '../database.php';
require_once '../repository/UserRepository.php';

if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $userRepo = new UserRepository($pdo);

    $user = $userRepo->findByEmail($email);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['logged'] = true;
        $_SESSION['user_id'] = $user['id'];
        
        header('Location: page1.php');
        exit();
    } else {
        $_SESSION['error'] = "Identifiants incorrects.";
        header('Location: loginPage.php');
        exit();
    }
}

include 'loginPage.phtml';
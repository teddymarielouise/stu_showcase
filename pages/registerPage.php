<?php
session_start();
require_once '../database.php';
require_once '../repository/UserRepository.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    $userRepo = new UserRepository($pdo);

    // --- VALIDATIONS ---
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Format d'email invalide.";
    } elseif (strlen($password) < 8) {
        $_SESSION['error'] = "Le mot de passe doit faire au moins 8 caractères.";
    } elseif ($password !== $passwordConfirm) {
        $_SESSION['error'] = "Les mots de passe ne correspondent pas.";
    } elseif ($userRepo->findByEmail($email)) {
        $_SESSION['error'] = "Cet email est déjà utilisé.";
    } else {
        // --- INSCRIPTION ---
        if ($userRepo->create($nom, $prenom, $email, $password)) {
            $_SESSION['success'] = "Compte créé avec succès ! Connectez-vous.";
            header('Location: loginPage.php');
            exit();
        } else {
            $_SESSION['error'] = "Une erreur est survenue lors de l'inscription.";
        }
    }

    header('Location: registerPage.php');
    exit();
}

include 'registerPage.phtml';
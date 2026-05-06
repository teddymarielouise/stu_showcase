<?php
session_start();
require_once '../database.php';
require_once '../repository/UserRepository.php';

$site_name = "Portfolia";
$layoutTitle = "Inscription - " . $site_name;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nettoyage élémentaire des espaces invisibles via trim()
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    $userRepo = new UserRepository($pdo);

    // --- STRATÉGIE DE SÉCURITÉ & VALIDATIONS ---
    
    // 1. Vérification des champs vides
    if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
        $_SESSION['error'] = "Tous les champs sont obligatoires.";
        
    // 2. Validation du format de l'adresse email
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Format d'email invalide.";
        
    // 3. Niveau de sécurité minimum du mot de passe (Regex)
    // Exige : Au moins 8 caractères, 1 Majuscule, 1 Minuscule, 1 Chiffre et 1 Caractère spécial
    } elseif (!preg_match('#^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$#', $password)) {
        $_SESSION['error'] = "Le mot de passe doit contenir au moins 8 caractères, incluant une majuscule, une minuscule, un chiffre et un caractère spécial.";
        
    // 4. Confirmation du mot de passe identique
    } elseif ($password !== $passwordConfirm) {
        $_SESSION['error'] = "Les mots de passe ne correspondent pas.";
        
    // 5. Unicité de l'email (Évite les doublons en BDD)
    } elseif ($userRepo->findByEmail($email)) {
        $_SESSION['error'] = "Cet email est déjà utilisé.";
        
    } else {
        // --- TOUT EST OK -> INSCRIPTION ---
        if ($userRepo->create($nom, $prenom, $email, $password)) {
            $_SESSION['success'] = "Compte créé avec succès ! Connectez-vous.";
            header('Location: loginPage.php');
            exit();
        } else {
            $_SESSION['error'] = "Une erreur technique est survenue lors de l'inscription.";
        }
    }

    // En cas d'erreur de validation, on redirige vers le formulaire
    header('Location: registerPage.php');
    exit();
}

// Chargement harmonisé via le Layout global (Garantit l'affichage du CSS et de la Navbar)
$template = 'registerPage';
include '../layout/layout.phtml';
?>
<?php
session_start(); // Nécessaire pour accéder à la session existante

// 1. Supprime toutes les variables de session
$_SESSION = array();

// 2. Détruit le cookie de session dans le navigateur (Bonne pratique de sécurité)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Détruit complètement la session sur le serveur
session_destroy();

// 4. Redirige l'utilisateur vers la page d'accueil
// Comme logout.php est dans le dossier /pages, on remonte d'un niveau (../) pour atteindre index.php
header('Location: ../index.php');
exit();
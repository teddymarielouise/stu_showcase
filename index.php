<?php
session_start();
require_once 'database.php'; // Connexion BDD globale

$site_name = "Portfolia";
$layoutTitle = "Accueil - " . $site_name;
$template = 'pages/homePage'; // Le chemin vers le contenu

require 'layout/layout.phtml'; // On appelle le layout qui inclura homePage.phtml
?>
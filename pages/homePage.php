<?php 
session_start();
require_once '../database.php';
require_once '../repository/UserRepository.php';

$site_name = "Portfolia";
$layoutTitle = "Accueil - " . $site_name;

$userRepo = new UserRepository($pdo);

// 1. Récupérer la formation choisie dans le filtre (via l'URL en GET)
$selected_formation = $_GET['formation'] ?? '';

// 2. Récupérer les options uniques pour alimenter le menu déroulant du filtre
$formations = $userRepo->getDistinctFormations();

// 3. Récupérer la liste des utilisateurs correspondants au filtre
$users = $userRepo->findAllWithPortfolio($selected_formation);

$template = 'homePage';
require '../layout/layout.phtml'; // Le layout est appelé en DERNIER une fois les données prêtes
?>
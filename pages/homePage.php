<?php
session_start();
require_once '../database.php';
require_once '../repository/UserRepository.php';

$userRepo = new UserRepository($pdo);

$selected_formation = trim($_GET['formation'] ?? '');

$formations = $userRepo->getDistinctFormations();
$users      = $userRepo->findAllWithPortfolio($selected_formation);

$site_name   = "Portfolia";
$layoutTitle = "Accueil - " . $site_name;
$template    = 'homePage';

require '../layout/layout.phtml';
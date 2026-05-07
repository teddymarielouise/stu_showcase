<?php
session_start();
require_once '../database.php';

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: loginPage.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name = trim($_POST['company_name'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $start_date = $_POST['start_date'] ?? null;
    $end_date = $_POST['end_date'] ?? null;

    if (!empty($company_name) && !empty($position) && !empty($start_date)) {
        $stmt = $pdo->prepare("INSERT INTO experiences (user_id, company_name, position, description, start_date, end_date) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$user_id, $company_name, $position, $description, $start_date, $end_date])) {
            header('Location: dashboard.php');
            exit();
        } else {
            $error = "Erreur lors de l'enregistrement de l'expérience.";
        }
    } else {
        $error = "Le nom de l'entreprise, le poste et la date de début sont obligatoires.";
    }
}

$site_name = "Portfolia";
$layoutTitle = "Ajouter une expérience - " . $site_name;
$template = 'addExperiencePage';

require '../layout/layout.phtml';
?>
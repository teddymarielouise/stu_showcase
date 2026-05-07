<?php
session_start();
require_once '../database.php';

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: loginPage.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$experience_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$experience_id) {
    header('Location: dashboard.php');
    exit();
}

// Vérifier que l'expérience appartient bien à l'utilisateur
$stmt = $pdo->prepare("SELECT * FROM experiences WHERE experience_id = ? AND user_id = ?");
$stmt->execute([$experience_id, $user_id]);
$experience = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$experience) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name = trim($_POST['company_name'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $start_date = $_POST['start_date'] ?? null;
    $end_date = $_POST['end_date'] ?? null;

    if (!empty($company_name) && !empty($position) && !empty($start_date)) {
        $updateStmt = $pdo->prepare("UPDATE experiences SET company_name = ?, position = ?, description = ?, start_date = ?, end_date = ? WHERE experience_id = ? AND user_id = ?");
        if ($updateStmt->execute([$company_name, $position, $description, $start_date, $end_date, $experience_id, $user_id])) {
            header('Location: dashboard.php');
            exit();
        } else {
            $error = "Erreur lors de la mise à jour de l'expérience.";
        }
    } else {
        $error = "Le nom de l'entreprise, le poste et la date de début sont obligatoires.";
    }
}

$site_name = "Portfolia";
$layoutTitle = "Modifier l'expérience - " . $site_name;
$template = 'editExperiencePage';

require '../layout/layout.phtml';
?>
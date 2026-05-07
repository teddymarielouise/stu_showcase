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
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $constraints = trim($_POST['constraints'] ?? '');
    $technologies = trim($_POST['technologies'] ?? '');
    $project_link = trim($_POST['project_link'] ?? ''); // ✅ ADD THIS
    $imagePath = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", basename($_FILES['image']['name']));
        $targetFilePath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
            $imagePath = 'uploads/' . $fileName;
        } else {
            $error = "Erreur lors du téléchargement de l'image.";
        }
    }

    if (empty($error) && !empty($title) && !empty($description)) {
        $stmt = $pdo->prepare("
            INSERT INTO projects 
            (user_id, title, description, image, constraints, technologies, project_link)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        if ($stmt->execute([
            $user_id,
            $title,
            $description,
            $imagePath,
            $constraints,
            $technologies,
            $project_link
        ])) {
            header('Location: dashboard.php');
            exit();
        } else {
            $error = "Erreur lors de l'enregistrement du projet.";
        }
    } elseif (empty($error)) {
        $error = "Le titre et la description sont obligatoires.";
    }
}

$site_name = "Portfolia";
$layoutTitle = "Ajouter un projet - " . $site_name;
$template = 'addProjectPage';

require '../layout/layout.phtml';
?>
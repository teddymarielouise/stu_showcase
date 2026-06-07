<?php
session_start();
require_once '../database.php';

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: loginPage.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$project_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$project_id) {
    header('Location: dashboard.php');
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM projects WHERE project_id = ? AND user_id = ?");
$stmt->execute([$project_id, $user_id]);
$project = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$project) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $technologies = trim($_POST['technologies'] ?? '');
    $constraints = trim($_POST['constraints'] ?? '');
    $project_link = trim($_POST['project_link'] ?? '');
    $imagePath = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", basename($_FILES['image']['name']));
        $targetFilePath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
            if (!empty($project['image']) && file_exists('../' . $project['image'])) {
                unlink('../' . $project['image']);
            }
            $imagePath = 'uploads/' . $fileName;
        } else {
            $error = "Erreur lors du téléchargement de l'image.";
        }
    }

    if (empty($error) && !empty($title) && !empty($description)) {
        if ($imagePath) {
            $updateStmt = $pdo->prepare("UPDATE projects SET title = ?, description = ?, image = ?, technologies = ?, constraints = ?, project_link = ? WHERE project_id = ? AND user_id = ?");
            $updateStmt->execute([$title, $description, $imagePath, $technologies, $constraints, $project_link, $project_id, $user_id]);
        } else {
            $updateStmt = $pdo->prepare("UPDATE projects SET title = ?, description = ?, technologies = ?, constraints = ?, project_link = ? WHERE project_id = ? AND user_id = ?");
            $updateStmt->execute([$title, $description, $technologies, $constraints, $project_link, $project_id, $user_id]);
        }
        header('Location: dashboard.php');
        exit();
    } elseif (empty($error)) {
        $error = "Le titre et la description sont obligatoires.";
    }
}

$site_name = "Portfolia";
$layoutTitle = "Modifier le projet - " . $site_name;
$template = 'editProjectPage';

require '../layout/layout.phtml';
<?php
session_start();
require_once '../database.php';

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: loginPage.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $user_id = $_SESSION['user_id'];
    $imagePath = null;

    if (!empty($title)) {
        // Gestion de l'image du certificat (obligatoire)
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/certificates/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            $fileName = time() . '_' . basename($_FILES['image']['name']);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
                $imagePath = 'uploads/certificates/' . $fileName;
                
                $stmt = $pdo->prepare("INSERT INTO certificates (user_id, title, description, image_path) VALUES (?, ?, ?, ?)");
                $stmt->execute([$user_id, $title, $description, $imagePath]);

                header('Location: dashboard.php');
                exit();
            } else {
                $error = "Erreur lors de l'upload de l'image.";
            }
        } else {
            $error = "L'image du certificat est obligatoire.";
        }
    } else {
        $error = "Le titre est obligatoire.";
    }
}

$site_name = "Portfolia";
$layoutTitle = "Ajouter un certificat - " . $site_name;
$template = 'addCertificatePage';

require '../layout/layout.phtml';
?>
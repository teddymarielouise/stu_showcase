<?php
session_start();
require_once '../database.php';

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: loginPage.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = trim($_POST['category'] ?? 'Général');
    $competence_name = trim($_POST['competence_name'] ?? '');
    
    // Si vous avez ajouté les colonnes pour les icônes (optionnel)
    $icon_class = trim($_POST['icon_class'] ?? '');
    $icon_color = trim($_POST['icon_color'] ?? '');
    $imagePath = null;

    $user_id = $_SESSION['user_id'];

    if (!empty($competence_name)) {
        
        // Gestion d'une image personnalisée (ex: logo Cisco) si fournie
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/skills/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $fileName = time() . '_' . basename($_FILES['image']['name']);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
                $imagePath = 'uploads/skills/' . $fileName;
            }
        }

        // On vérifie si les colonnes icon_class existent (requête adaptée selon votre choix)
        try {
            $stmt = $pdo->prepare("INSERT INTO skills (user_id, category, competence_name, icon_class, icon_color, image_path) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $category, $competence_name, $icon_class, $icon_color, $imagePath]);
        } catch (PDOException $e) {
            // Fallback si vous n'avez pas ajouté les colonnes d'icônes
            $stmt = $pdo->prepare("INSERT INTO skills (user_id, category, competence_name) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $category, $competence_name]);
        }

        header('Location: dashboard.php');
        exit();
    } else {
        $error = "Le nom de la compétence est obligatoire.";
    }
}

$site_name = "Portfolia";
$layoutTitle = "Ajouter une compétence - " . $site_name;
$template = 'addSkillPage';

require '../layout/layout.phtml';
?>
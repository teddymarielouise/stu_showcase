<?php
session_start();
require_once '../database.php';

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: loginPage.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Récupération des données actuelles
$stmtUser = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmtUser->execute([$user_id]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

$stmtPort = $pdo->prepare("SELECT * FROM portfolio WHERE user_id = ?");
$stmtPort->execute([$user_id]);
$portfolio = $stmtPort->fetch(PDO::FETCH_ASSOC);

$stmtLinks = $pdo->prepare("SELECT * FROM link WHERE portfolio_id = ?");
$stmtLinks->execute([$portfolio['portfolio_id'] ?? 0]);
$links = $stmtLinks->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $formation = trim($_POST['formation'] ?? '');
    $goal = trim($_POST['goal'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $short_description = trim($_POST['short_description'] ?? '');   
    $template_theme = $_POST['template_theme'] ?? 'portfolioPage';

    try {
        $pdo->beginTransaction();

        // 1. Mise à jour de la table users
        $updUser = $pdo->prepare("UPDATE users SET firstName = ?, lastName = ?, formation = ?, goal = ? WHERE id = ?");
        $updUser->execute([$firstName, $lastName, $formation, $goal, $user_id]);

        // 2. Mise à jour ou création du portfolio
        if ($portfolio) {
        $updPort = $pdo->prepare("UPDATE portfolio SET user_name = ?, short_description = ?, description = ?, template_theme = ? WHERE user_id = ?");
        $updPort->execute([$firstName . ' ' . $lastName, $short_description, $description, $template_theme, $user_id]);            $portfolio_id = $portfolio['portfolio_id'];
        } else {
            $insPort = $pdo->prepare("INSERT INTO portfolio (user_id, user_name, short_description, description, template_theme) VALUES (?, ?, ?, ?, ?)");
            $insPort->execute([$user_id, $firstName . ' ' . $lastName, $short_description, $description, $template_theme]);
            $portfolio_id = $pdo->lastInsertId();
        }

        // 3. Gestion de la photo de profil
        if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/profiles/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $fileName = $user_id . '_' . time() . '_' . basename($_FILES['profile_pic']['name']);
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $targetPath)) {
                $dbPath = 'uploads/profiles/' . $fileName;
                $checkImg = $pdo->prepare("SELECT image_id, image_path FROM image WHERE user_id = ?");
                $checkImg->execute([$user_id]);
                $existingImg = $checkImg->fetch();

                if ($existingImg) {
                    if (file_exists('../' . $existingImg['image_path'])) {
                        unlink('../' . $existingImg['image_path']);
                    }
                    $updImg = $pdo->prepare("UPDATE image SET image_path = ? WHERE user_id = ?");
                    $updImg->execute([$dbPath, $user_id]);
                } else {
                    $insImg = $pdo->prepare("INSERT INTO image (user_id, image_path) VALUES (?, ?)");
                    $insImg->execute([$user_id, $dbPath]);
                }
            }
        }

        // 4. Gestion des liens (Simple : on supprime et on recrée pour cet exemple)
        $pdo->prepare("DELETE FROM link WHERE portfolio_id = ?")->execute([$portfolio_id]);
        if (isset($_POST['links']) && is_array($_POST['links'])) {
            $insLink = $pdo->prepare("INSERT INTO link (portfolio_id, url, type) VALUES (?, ?, ?)");
            foreach ($_POST['links'] as $linkData) {
                if (!empty($linkData['url'])) {
                    $insLink->execute([$portfolio_id, $linkData['url'], $linkData['type']]);
                }
            }
        }

        $pdo->commit();
        header('Location: dashboard.php');
        exit();
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Erreur lors de la mise à jour : " . $e->getMessage();
    }
}

$site_name = "Portfolia";
$layoutTitle = "Modifier mon profil - " . $site_name;
$template = 'editProfilePage';

require '../layout/layout.phtml';
?>
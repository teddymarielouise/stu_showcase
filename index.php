
<?php
session_start();

$site_name = "Portfolia";
$page_title = "Accueil - " . $site_name;

require 'index.phtml';
?>

include 'pages/homePage.php';
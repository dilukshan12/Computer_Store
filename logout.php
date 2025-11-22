<?php
require_once 'config.php';

// Destroy session
session_destroy();

// Redirect to homepage
$baseUrl = getBaseUrl();
header('Location: ' . $baseUrl . 'index.php');
exit();
?>


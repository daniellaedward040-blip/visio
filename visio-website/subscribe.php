<?php
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = htmlspecialchars(trim($_POST['news_email']));
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // In production, save to database or send to email service
        $_SESSION['subscribe_success'] = "Successfully subscribed!";
    } else {
        $_SESSION['subscribe_error'] = "Invalid email address";
    }
    
    header("Location: " . SITE_URL . "#contact");
    exit();
} else {
    header("Location: " . SITE_URL);
    exit();
}
?>
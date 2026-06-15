<?php
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));
    
    $errors = [];
    
    if (empty($name)) $errors[] = "Name is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
    if (empty($message)) $errors[] = "Message is required";
    
    if (empty($errors)) {
        // Save to file for demo (or send email)
        $logEntry = date('Y-m-d H:i:s') . " | Name: $name | Email: $email | Message: $message\n";
        file_put_contents('contacts.log', $logEntry, FILE_APPEND);
        
        $_SESSION['contact_success'] = "Thank you! We'll get back to you soon.";
        header("Location: " . SITE_URL . "#contact");
        exit();
    } else {
        $_SESSION['contact_errors'] = $errors;
        header("Location: " . SITE_URL . "#contact");
        exit();
    }
} else {
    header("Location: " . SITE_URL);
    exit();
}
?>
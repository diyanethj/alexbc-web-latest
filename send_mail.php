<?php
// Start output buffering to prevent header issues
ob_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $name = htmlspecialchars(strip_tags(trim($_POST['name'])));
    $phone = htmlspecialchars(strip_tags(trim($_POST['phone_no'])));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars(strip_tags(trim($_POST['message'])));

    // Validate required fields
    if (empty($name) || empty($phone) || empty($email) || empty($message)) {
        header("Location: contact.php?status=error");
        ob_end_flush();
        exit;
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: contact.php?status=error");
        ob_end_flush();
        exit;
    }

    // Configure SMTP settings for Hostinger
    ini_set("SMTP", "smtp.hostinger.com");
    ini_set("smtp_port", "465");
    ini_set("sendmail_from", "contact@alexbc.lk");
    ini_set("auth_username", "contact@alexbc.lk");
    ini_set("auth_password", "Contact@4424");

    // Email details
    $to = "alex@alexbc.lk";
    $subject = "New Contact Form Submission from $name";
    $body = "Name: $name\n";
    $body .= "Phone: $phone\n";
    $body .= "Email: $email\n";
    $body .= "Message:\n$message\n";
    $headers = "From: contact@alexbc.lk\r\n";
    $headers .= "Reply-To: $email\r\n";

    // Send email
    if (mail($to, $subject, $body, $headers)) {
        header("Location: contact.php?status=success");
    } else {
        header("Location: contact.php?status=error");
    }

    ob_end_flush();
    exit;
} else {
    header("Location: contact.php?status=error");
    ob_end_flush();
    exit;
}
?>
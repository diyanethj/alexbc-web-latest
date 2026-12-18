<?php
// Copy this file to config.php and enter the database credentials from your hosting panel.
$admin_config = [
    'dsn' => 'mysql:host=localhost;dbname=alexbc_site;charset=utf8mb4',
    'username' => 'YOUR_DATABASE_USER',
    'password' => 'REPLACE_WITH_A_LONG_RANDOM_PASSWORD',
    'smtp_host' => 'smtp.hostinger.com',
    'smtp_port' => 465,
    'smtp_username' => 'info@alexbc.lk',
    'smtp_from' => 'info@alexbc.lk',
    // Set ALEXBC_SMTP_PASSWORD in the server environment. Do not commit mailbox passwords.
];

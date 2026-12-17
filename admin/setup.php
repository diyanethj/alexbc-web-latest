<?php
require __DIR__ . '/bootstrap.php';
secure_session();
$count = (int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
if ($count > 0) { header('Location: login.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim((string)($_POST['name'] ?? ''));
    $email = filter_var(trim((string)($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
    $password = (string)($_POST['password'] ?? '');
    if (!$email || $name === '' || strlen($password) < 14) $error = 'Enter your name and a valid email. Use a password with at least 14 characters.';
    else {
        $q = db()->prepare('INSERT INTO admins(name,email,password_hash,role) VALUES(?,?,?,?)');
        $q->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),'owner']);
        flash('Initial administrator created. Sign in to continue.'); header('Location: login.php'); exit;
    }
}
?><!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin setup</title><link rel="stylesheet" href="admin.css"><body><main class="login"><h1>Set up the first administrator</h1><p class="muted">This one-time setup closes automatically after the first account is created.</p><?php if($error):?><p class="flash"><?=e($error)?></p><?php endif?><form class="panel" method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label class="field">Name<input name="name" required maxlength="120"></label><label class="field">Email<input name="email" type="email" required maxlength="190"></label><label class="field">Password (14+ characters)<input name="password" type="password" minlength="14" required autocomplete="new-password"></label><button>Create administrator</button></form></main></body></html>

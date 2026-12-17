<?php
require __DIR__ . '/bootstrap.php'; secure_session();
if (!empty($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim((string)($_POST['email'] ?? ''))); $password = (string)($_POST['password'] ?? '');
    $key = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . $email);
    $_SESSION['login_attempts'] ??= [];
    $attempts = array_filter($_SESSION['login_attempts'][$key] ?? [], fn($t) => $t > time()-900);
    if (count($attempts) >= 8) { http_response_code(429); $error = 'Too many attempts. Try again in 15 minutes.'; }
    else {
        $q=db()->prepare('SELECT id,name,email,password_hash,role,is_active FROM admins WHERE email=? LIMIT 1'); $q->execute([$email]); $admin=$q->fetch();
        if ($admin && (int)$admin['is_active'] === 1 && password_verify($password,$admin['password_hash'])) {
            session_regenerate_id(true); $_SESSION=['admin_id'=>(int)$admin['id'],'admin_name'=>$admin['name'],'admin_role'=>$admin['role'],'last_seen'=>time(),'csrf'=>bin2hex(random_bytes(32))];
            db()->prepare('UPDATE admins SET last_login_at=NOW() WHERE id=?')->execute([$admin['id']]); header('Location: index.php'); exit;
        }
        $attempts[] = time(); $_SESSION['login_attempts'][$key]=$attempts; $error='Email or password is incorrect.';
    }
}
?><!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin sign in</title><link rel="stylesheet" href="admin.css"><body><main class="login"><h1>AlexBC Admin</h1><?php if(isset($_GET['expired'])):?><p class="flash">Your session expired. Please sign in again.</p><?php endif?><?php if($error):?><p class="flash"><?=e($error)?></p><?php endif?><form class="panel" method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label class="field">Email<input name="email" type="email" required autocomplete="username"></label><label class="field">Password<input name="password" type="password" required autocomplete="current-password"></label><button>Sign in</button></form><p class="muted">First time? <a href="setup.php">Create the initial administrator</a></p></main></body></html>

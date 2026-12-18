<?php
require __DIR__ . '/bootstrap.php'; secure_session();
if (!empty($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
$error = '';
$loginSuccess = false;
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
            db()->prepare('UPDATE admins SET last_login_at=NOW() WHERE id=?')->execute([$admin['id']]); $loginSuccess = true;
        } else {
            $attempts[] = time(); $_SESSION['login_attempts'][$key]=$attempts; $error='Email or password is incorrect.';
        }
    }
}
?><!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#0b1f30"><title>Sign in · AlexBC Admin</title><link rel="stylesheet" href="admin.css?v=20261218-login-mobile-2"></head>
<body class="auth-page<?= $error ? ' auth-has-error' : '' ?><?= $loginSuccess ? ' auth-is-success' : '' ?>">
<main class="auth-layout">
    <section class="auth-story" aria-label="AlexBC Admin Portal">
        <a class="auth-brand" href="../index.php"><span class="auth-brand-mark">A</span><span>AlexBC<small>BUSINESS CONSULTANCY</small></span></a>
        <div class="auth-orbit auth-orbit-one"></div><div class="auth-orbit auth-orbit-two"></div>
        <div class="auth-story-copy"><span class="auth-eyebrow"><i></i> SECURE WORKSPACE</span><h1>Good work<br>starts <em>here.</em></h1><p>Your control room for the details that keep AlexBC moving forward.</p></div>
        <div class="auth-story-foot"><span>01 / ADMIN PORTAL</span><span>COLOMBO · SRI LANKA</span></div>
    </section>
    <section class="auth-side">
        <div class="auth-card<?= $error ? ' is-error' : '' ?><?= $loginSuccess ? ' is-success' : '' ?>">
            <?php if($loginSuccess): ?>
            <div class="auth-success-view" role="status" aria-live="polite"><div class="success-mark"><svg viewBox="0 0 52 52" aria-hidden="true"><path d="M14 27l8 8 17-19"/></svg></div><span class="auth-eyebrow">ACCESS GRANTED</span><h2>Welcome back.</h2><p>Your workspace is ready. Taking you in now.</p><div class="success-progress"><i></i></div><a href="index.php">Continue to dashboard</a></div>
            <?php else: ?>
            <div class="auth-card-heading"><span class="auth-mobile-mark">A</span><span class="auth-eyebrow">ADMINISTRATOR ACCESS</span><h2>Sign in to<br>your workspace.</h2><p>Enter your account details to continue.</p></div>
            <?php if(isset($_GET['expired'])): ?><div class="auth-notice" role="status"><span>↻</span><p>Your session expired. Please sign in again.</p></div><?php endif ?>
            <?php if($error): ?><div class="auth-error" role="alert"><span class="error-symbol">!</span><div><strong><?=str_contains($error,'Too many')?'Pause for a moment':'That didn’t match'?></strong><p><?=e($error)?></p></div></div><?php endif ?>
            <form class="auth-form" method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label class="auth-field">Email address<input name="email" type="email" required autocomplete="username" placeholder="you@alexbc.lk" value="<?=e($_POST['email']??'')?>"></label><label class="auth-field">Password<input name="password" type="password" required autocomplete="current-password" placeholder="Enter your password"></label><button class="auth-submit" type="submit"><span>Sign in securely</span><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10h11m-4-4 4 4-4 4"/></svg></button></form>
            <div class="auth-card-foot"><span><i></i> Protected admin access</span><a href="setup.php">Initial setup</a></div>
            <?php endif ?>
        </div>
        <footer class="auth-footer"><span>© <?=date('Y')?> Alex Business Consultancy</span><span>Private and secure</span></footer>
    </section>
</main>
<?php if($loginSuccess): ?><script>window.setTimeout(function(){window.location.replace('index.php');},1500);</script><?php endif ?>
</body></html>

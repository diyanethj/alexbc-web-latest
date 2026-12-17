<?php
require __DIR__ . '/bootstrap.php'; secure_session();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { ?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><button>Confirm sign out</button></form><?php exit; }
csrf_check(); $_SESSION=[]; if (ini_get('session.use_cookies')) { $p=session_get_cookie_params(); setcookie(session_name(),'',time()-42000,$p['path'],$p['domain'],$p['secure'],$p['httponly']); } session_destroy(); header('Location: login.php');

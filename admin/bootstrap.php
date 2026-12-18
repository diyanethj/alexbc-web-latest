<?php
declare(strict_types=1);

// Copy config.example.php to config.php and set unique database credentials.
if (is_file(__DIR__ . '/config.php')) {
    require_once __DIR__ . '/config.php';
}

function db(): PDO
{
    static $pdo;
    if ($pdo instanceof PDO) return $pdo;
    $cfg = $GLOBALS['admin_config'] ?? [];
    if (empty($cfg['dsn']) || !isset($cfg['username'], $cfg['password'])) {
        throw new RuntimeException('Admin database is not configured. Copy admin/config.example.php to admin/config.php and configure it.');
    }
    $pdo = new PDO($cfg['dsn'], $cfg['username'], $cfg['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

function secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params(['httponly' => true, 'secure' => $https, 'samesite' => 'Strict', 'path' => '/']);
    session_name('alexbc_admin');
    session_start();
}

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf_token(): string { secure_session(); return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_check(): void
{
    secure_session();
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        http_response_code(403); exit('Invalid request token. Refresh the page and try again.');
    }
}
function require_admin(): void
{
    secure_session();
    if (empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
    if (!empty($_SESSION['last_seen']) && time() - (int)$_SESSION['last_seen'] > 1800) {
        session_regenerate_id(true); $_SESSION = []; header('Location: login.php?expired=1'); exit;
    }
    $_SESSION['last_seen'] = time();
    $q = db()->prepare('SELECT is_active,role,name FROM admins WHERE id=?'); $q->execute([(int)$_SESSION['admin_id']]); $current=$q->fetch();
    if (!$current || !(int)$current['is_active']) { $_SESSION=[]; session_regenerate_id(true); header('Location: login.php'); exit; }
    $_SESSION['admin_role']=$current['role']; $_SESSION['admin_name']=$current['name'];
}
function flash(string $message): void { secure_session(); $_SESSION['flash'] = $message; }
function take_flash(): string { secure_session(); $m = (string)($_SESSION['flash'] ?? ''); unset($_SESSION['flash']); return $m; }
function admin_header(string $title): void
{
    $user = e($_SESSION['admin_name'] ?? 'Admin');
    header('X-Content-Type-Options: nosniff'); header('Referrer-Policy: strict-origin-when-cross-origin'); header('X-Frame-Options: DENY');
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' · AlexBC Admin</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="admin.css?v=homepage-counters-3"></head><body class="admin-body"><div class="admin-shell" id="adminShell"><aside class="sidebar" id="adminSidebar"><a href="index.php" class="brand"><span class="brand-mark">A</span><span>AlexBC <small>ADMIN PORTAL</small></span></a><div class="nav-caption">WORKSPACE</div><nav class="side-nav" aria-label="Admin navigation"><a href="index.php"><span class="nav-icon">⌂</span><span>Dashboard</span></a><a href="manage.php?type=site_pages"><span class="nav-icon">▤</span><span>Public pages</span></a><a href="manage.php?type=products"><span class="nav-icon">◈</span><span>Products</span></a><a href="manage.php?type=categories"><span class="nav-icon">▦</span><span>Shop categories</span></a><a href="manage.php?type=clients"><span class="nav-icon">♧</span><span>Clients</span></a><a href="manage.php?type=industries"><span class="nav-icon">⌗</span><span>Client industries</span></a><a href="manage.php?type=team"><span class="nav-icon">♙</span><span>Team members</span></a><a href="manage.php?type=orders"><span class="nav-icon">▣</span><span>Orders</span></a><a href="manage.php?type=messages"><span class="nav-icon">✉</span><span>Messages</span></a></nav><nav class="side-nav" aria-label="Services"><a href="homepage_counters.php"><span class="nav-icon">◉</span><span>Homepage counters</span></a><a href="manage.php?type=services"><span class="nav-icon">✦</span><span>Consultancy services</span></a></nav><div class="nav-caption nav-caption-bottom">ADMINISTRATION</div><nav class="side-nav"><a href="manage.php?type=settings"><span class="nav-icon">⚙</span><span>Site settings</span></a><a href="appearance.php"><span class="nav-icon">✦</span><span>Site effects</span></a><a href="manage.php?type=admins"><span class="nav-icon">♧</span><span>Administrators</span></a></nav><div class="sidebar-foot"><span class="online-dot"></span> Site management</div></aside><button class="sidebar-scrim" id="sidebarScrim" type="button" aria-label="Close menu"></button><div class="admin-main"><header class="topbar"><button class="menu-toggle" id="adminMenuToggle" type="button" aria-label="Open navigation" aria-expanded="false">☰</button><div class="topbar-title"><span class="topbar-kicker">ALEXBC / ADMIN</span><span class="topbar-page">'.e($title).'</span></div><div class="topbar-user"><span class="avatar">'.e(mb_strtoupper(mb_substr($user,0,1))).'</span><span class="user-name">'.$user.'</span><form method="post" action="logout.php"><input type="hidden" name="csrf" value="'.e(csrf_token()).'"><button class="signout" type="submit">Sign out</button></form></div></header><main class="admin-content"><div class="page-heading"><div><span class="eyebrow">MANAGE YOUR WEBSITE</span><h1>'.e($title).'</h1></div></div>';
    $message = take_flash(); if ($message !== '') echo '<p class="flash">'.e($message).'</p>';
}
function admin_footer(): void { echo '</main></div></div><script>(function(){var shell=document.getElementById("adminShell"),toggle=document.getElementById("adminMenuToggle"),scrim=document.getElementById("sidebarScrim");if(!shell||!toggle||!scrim)return;function setOpen(open){shell.classList.toggle("sidebar-open",open);toggle.setAttribute("aria-expanded",open?"true":"false");toggle.setAttribute("aria-label",open?"Close navigation":"Open navigation");}toggle.addEventListener("click",function(){setOpen(!shell.classList.contains("sidebar-open"));});scrim.addEventListener("click",function(){setOpen(false);});document.addEventListener("keydown",function(event){if(event.key==="Escape")setOpen(false);});})();</script></body></html>'; }

<?php
declare(strict_types=1);
require_once __DIR__ . '/site-db.php';

if (!headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    session_name('alexbc_order_track');
    session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','samesite'=>'Lax','path'=>'/']);
    session_start();
}
$_SESSION['track_csrf'] ??= bin2hex(random_bytes(32));

function track_e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function track_limited(): bool {
    $file = sys_get_temp_dir() . '/alexbc_track_' . hash('sha256', __DIR__ . ($_SERVER['REMOTE_ADDR'] ?? ''));
    $handle = @fopen($file, 'c+');
    if (!$handle) return true;
    flock($handle, LOCK_EX);
    $times = array_filter(explode(',', (string)stream_get_contents($handle)), static fn($time) => (int)$time > time() - 900);
    if (count($times) >= 10) { flock($handle, LOCK_UN); fclose($handle); return true; }
    $times[] = time();
    rewind($handle); ftruncate($handle, 0); fwrite($handle, implode(',', $times)); fflush($handle);
    flock($handle, LOCK_UN); fclose($handle);
    return false;
}

$db = alex_site_db();
if (!$db) { http_response_code(503); exit('Order tracking is temporarily unavailable.'); }
$email = '';
$orders = [];
$selectedOrder = null;
$error = '';
$message = '';
$directTracking = array_key_exists('token',$_GET);
if ($directTracking) {
    $trackingToken=is_string($_GET['token']??null)?$_GET['token']:'';
    if (!preg_match('/^[a-f0-9]{64}$/i',$trackingToken)) $error='This tracking link is not valid.';
    else {
        $lookup=$db->prepare('SELECT reference,status,created_at,items_json,total,email FROM orders WHERE tracking_token=? LIMIT 1');
        $lookup->execute([hash('sha256',strtolower($trackingToken))]);
        $selectedOrder=$lookup->fetch()?:null;
        if (!$selectedOrder) $error='This tracking link is invalid or no longer available.';
        else { $email=(string)$selectedOrder['email']; $orders=[$selectedOrder]; }
    }
}
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $sentToken = $_POST['csrf'] ?? '';
    if (!is_string($sentToken) || !hash_equals($_SESSION['track_csrf'], $sentToken)) {
        http_response_code(403); exit('Invalid request. Refresh the page and try again.');
    }
    $email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
    if (strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter the email address used when placing the order.';
    } elseif (track_limited()) {
        http_response_code(429);
        $error = 'Too many lookup attempts. Please wait 15 minutes and try again.';
    } else {
        $query = $db->prepare('SELECT reference,status,created_at,items_json,total,email FROM orders WHERE email=? ORDER BY created_at DESC,id DESC LIMIT 50');
        $query->execute([$email]);
        $orders = $query->fetchAll();
        if (!$orders) {
            $message = 'No orders were found for that email address.';
        } elseif (($_POST['action'] ?? '') === 'select') {
            $reference = trim(is_string($_POST['reference'] ?? null) ? $_POST['reference'] : '');
            foreach ($orders as $order) {
                if (hash_equals((string)$order['reference'], $reference)) { $selectedOrder = $order; break; }
            }
            if (!$selectedOrder) $error = 'Select an order from the list to view its status.';
        }
    }
}
$items = $selectedOrder ? json_decode((string)$selectedOrder['items_json'], true) : [];
if (!is_array($items)) $items = [];
$hasUnpricedItems=false;foreach($items as $item)if(is_array($item)&&array_key_exists('unit_price',$item)&&$item['unit_price']===null)$hasUnpricedItems=true;
$statusLabels = ['pending'=>'Received','processing'=>'Being processed','completed'=>'Completed','cancelled'=>'Cancelled'];
$statusClass = $selectedOrder ? (string)$selectedOrder['status'] : '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Track an Order | AlexBC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f4f8fb;color:#14253b;font:16px/1.6 'Plus Jakarta Sans',system-ui,sans-serif}a{color:#075b8f}.wrap{width:min(820px,calc(100% - 32px));margin:0 auto}.top{background:#071c33;color:#fff;padding:18px 0}.top a{color:#fff;text-decoration:none;font-weight:800}.main{padding:48px 0 80px}.panel{background:#fff;border:1px solid #dce6ee;border-radius:20px;padding:clamp(22px,5vw,38px);box-shadow:0 16px 45px #071c3310;margin-bottom:22px}h1{font-size:clamp(30px,5vw,44px);line-height:1.15;margin:0 0 12px}h2{font-size:22px;margin:0 0 14px}.muted{color:#607287}.field{display:grid;gap:7px;margin:22px 0 14px}input,select{width:100%;padding:13px 14px;border:1px solid #c8d5df;border-radius:10px;font:inherit;background:#fff;color:#14253b}button,.button{display:inline-flex;align-items:center;justify-content:center;gap:8px;border:0;border-radius:10px;padding:12px 18px;background:#087d79;color:white;font:700 15px inherit;text-decoration:none;cursor:pointer}.button.secondary{background:#edf3f7;color:#14253b}.error,.notice{border-radius:10px;padding:12px 15px;margin:16px 0}.error{background:#fff0ef;color:#8f251e}.notice{background:#edf8f3;color:#155c3b}.order-meta{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;border-bottom:1px solid #e6edf2;padding-bottom:15px;margin-bottom:14px}.status{font-weight:800;color:#075b8f}.status.completed{color:#187344}.status.cancelled{color:#a12b24}.items{padding-left:22px}.items li{padding:4px 0}.total{font-weight:800;margin-top:14px}.actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap}.foot{padding:18px 0;color:#64748b;font-size:13px}@media(max-width:520px){.main{padding-top:28px}.actions>*{width:100%}}
        button,.button{font:700 15px 'Plus Jakarta Sans',system-ui,sans-serif}
    </style>
</head>
<body>
<header class="top"><div class="wrap"><a href="commodities.php">AlexBC <span style="color:#4fd1c5">Shop</span></a></div></header>
<main class="wrap main">
    <section class="panel">
        <h1><?= $directTracking?'Your order status':'Track your order' ?></h1>
        <p class="muted"><?= $directTracking?'This private link shows the latest status for this order.':'Enter the email address used for your order. You can then choose an order to see its latest status.' ?></p>
        <?php if ($error): ?><p class="error" role="alert"><?= track_e($error) ?></p><?php endif; ?>
        <?php if (!$directTracking): ?>
        <form method="post" action="track-order.php">
            <input type="hidden" name="csrf" value="<?= track_e($_SESSION['track_csrf']) ?>">
            <input type="hidden" name="action" value="lookup">
            <label class="field">Email address
                <input type="email" name="email" maxlength="190" autocomplete="email" required value="<?= track_e($email) ?>">
            </label>
            <button type="submit">Find my orders</button>
        </form>
        <?php endif; ?>
        <?php if ($message): ?><p class="notice" role="status"><?= track_e($message) ?></p><?php endif; ?>
    </section>

    <?php if ($orders && !$directTracking): ?>
    <section class="panel">
        <h2>Your orders</h2>
        <form method="post" action="track-order.php">
            <input type="hidden" name="csrf" value="<?= track_e($_SESSION['track_csrf']) ?>">
            <input type="hidden" name="action" value="select">
            <input type="hidden" name="email" value="<?= track_e($email) ?>">
            <label class="field">Select an order
                <select name="reference" required>
                    <option value="">Choose an order</option>
                    <?php foreach ($orders as $order): ?>
                    <option value="<?= track_e($order['reference']) ?>" <?= $selectedOrder && $selectedOrder['reference']===$order['reference']?'selected':'' ?>><?= track_e($order['reference']) ?> · <?= track_e(date('M j, Y',strtotime($order['created_at']))) ?> · <?= track_e($statusLabels[$order['status']]??$order['status']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="submit">View order</button>
        </form>
    </section>
    <?php endif; ?>

    <?php if ($selectedOrder): ?>
    <section class="panel" aria-live="polite">
        <div class="order-meta"><div><strong><?= track_e($selectedOrder['reference']) ?></strong><div class="muted">Placed <?= track_e(date('F j, Y',strtotime($selectedOrder['created_at']))) ?></div></div><div class="status <?= track_e($statusClass) ?>"><?= track_e($statusLabels[$selectedOrder['status']]??$selectedOrder['status']) ?></div></div>
        <h2>Order items</h2>
        <?php if ($items): ?><ul class="items"><?php foreach ($items as $item): if (!is_array($item)) continue; ?><li><?= (int)($item['quantity']??1) ?> × <?= track_e($item['name']??$item['sku']??'Item') ?><?php if (!empty($item['size'])): ?> · <?= track_e($item['size']) ?><?php endif; ?></li><?php endforeach; ?></ul><?php else: ?><p class="muted">Item details are unavailable.</p><?php endif; ?>
        <?php if((float)$selectedOrder['total']>0): ?><p class="total">Estimated total: Rs <?= number_format((float)$selectedOrder['total'],2) ?></p><?php else: ?><p class="total">Price will be confirmed by AlexBC.</p><?php endif; ?>
        <?php if($hasUnpricedItems&&(float)$selectedOrder['total']>0): ?><p class="muted">The estimate excludes items marked price on request. Our team will confirm the complete price by email.</p><?php endif; ?>
        <p class="muted">This is an inquiry order. Our team will confirm availability and delivery with you.</p>
    </section>
    <?php endif; ?>
    <p class="foot"><a href="commodities.php">Return to the shop</a> · Need help? <a href="contact.php">Contact us</a></p>
</main>
</body>
</html>

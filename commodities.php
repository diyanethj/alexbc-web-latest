<?php
// commodities.php - Online shop (inquiry only, no payment) - Alex Business Consultancy (Pvt) Ltd
require_once __DIR__ . '/site-db.php';
// All public shop content is loaded from the configured database.
$db = alex_site_db();
if (!$db) { http_response_code(503); exit('Shop database is unavailable.'); }
try {
    $settings = $db->query('SELECT setting_key,setting_value FROM site_settings')->fetchAll(PDO::FETCH_KEY_PAIR);
    $site = ['name'=>$settings['site_name']??'', 'url'=>$settings['site_url']??'', 'email'=>$settings['contact_email']??'', 'phone'=>$settings['contact_phone']??'', 'phone_raw'=>preg_replace('/\\D+/','',$settings['contact_phone']??''), 'wa'=>$settings['whatsapp_number']??'', 'city'=>$settings['city']??'', 'logo'=>$settings['site_logo']??'', 'social'=>['facebook-f'=>alex_site_social('social_facebook'),'x-twitter'=>alex_site_social('social_x'),'linkedin-in'=>alex_site_social('social_linkedin'),'instagram'=>alex_site_social('social_instagram'),'youtube'=>alex_site_social('social_youtube')]];
    $lines = ['tea'=>['label'=>'Tea','phone'=>$settings['tea_contact_phone']??'', 'raw'=>$settings['tea_contact_phone_raw']??'', 'wa'=>$settings['tea_whatsapp_number']??''], 'main'=>['label'=>'Other items','phone'=>$site['phone'],'raw'=>$site['phone_raw'],'wa'=>$site['wa']]];
    // Admin numbers may be entered in local Sri Lankan format (e.g. 0771234567).
    // WhatsApp requires country code digits without a leading plus sign.
    $toWhatsAppDigits = static function ($number): string {
        $digits = preg_replace('/\D+/', '', (string)$number);
        if ($digits === '') return '';
        if (str_starts_with($digits, '00')) $digits = substr($digits, 2);
        if (str_starts_with($digits, '0')) return '94' . substr($digits, 1);
        return str_starts_with($digits, '94') ? $digits : '94' . $digits;
    };
    $toLocalDisplay = static function ($number): string {
        $digits = preg_replace('/\D+/', '', (string)$number);
        if (str_starts_with($digits, '0094')) return '0' . substr($digits, 4);
        if (str_starts_with($digits, '94')) return '0' . substr($digits, 2);
        return (string)$number;
    };
    $site['phone'] = $toLocalDisplay($site['phone']);
    foreach ($lines as &$line) $line['phone'] = $toLocalDisplay($line['phone']);
    unset($line);
    $site['wa'] = $toWhatsAppDigits($site['wa']);
    foreach ($lines as &$line) $line['wa'] = $toWhatsAppDigits($line['wa']);
    unset($line);
    $showSamples = ($settings['show_sample_products']??'1') !== '0';
    $categories = [];
    foreach ($db->query('SELECT * FROM categories WHERE is_active=1 ORDER BY sort_order,id')->fetchAll() as $c) {
        $categories[$c['slug']] = ['line'=>$c['phone_line'],'name'=>$c['name'],'icon'=>$c['icon'] ?: 'fa-box','text'=>$c['description'] ?: '', 'img'=>$c['image'] ?: ''];
    }
    $products = [];
    $productRows = $db->query('SELECT p.*,c.slug AS category_slug FROM products p INNER JOIN categories c ON c.id=p.category_id WHERE p.is_active=1 AND c.is_active=1 ORDER BY p.sort_order,p.id')->fetchAll();
    foreach ($productRows as $p) {
        $products[] = ['id'=>$p['sku'],'cat'=>$p['category_slug'],'type'=>$p['type'] ?: '', 'name'=>$p['name'], 'full'=>$p['full_name'] ?: '', 'label'=>$p['label'] ?: ($p['type'] ?: ''), 'img'=>$p['image'] ?: '', 'icon'=>$p['icon'] ?: 'fa-box', 'packs'=>json_decode($p['packs_json'],true) ?: [], 'text'=>$p['description'] ?: $p['short_description'], 'points'=>json_decode($p['points_json'],true) ?: [], 'sample'=>(bool)$p['is_sample']];
    }
} catch (Throwable $e) {
    error_log('AlexBC shop database load failed: '.$e->getMessage());
    http_response_code(503); exit('Shop data is unavailable. Check the database configuration and import admin/schema.sql.');
}
if (!$showSamples) $products = array_values(array_filter($products, function ($p) { return empty($p['sample']); }));
foreach ($products as $i => $p) {
    $products[$i] += ['full'=>'','label'=>$p['type'],'points'=>[],'sample'=>false];
    if (!$p['packs']) $products[$i]['packs'] = [''=>null];
}
// =====================================================================
// 3. SENDING AN INQUIRY AND SAVING STAR RATINGS (called by the cart on this page)
// =====================================================================
function rupees($n) { return 'Rs ' . number_format($n, fmod($n, 1) ? 2 : 0); }
function clean($v, $max, $lines = false) {
    $v = is_string($v) ? $v : '';
    if (!preg_match('//u', $v)) $v = '';                                   // reject broken text
    $v = preg_replace($lines ? '/[^\P{C}\n]/u' : '/\p{C}+/u', $lines ? '' : ' ', str_replace("\r\n", "\n", $v));
    return trim(preg_match('/^.{0,' . $max . '}/us', $v, $m) ? $m[0] : '');
}
function reply($code, $data) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data);
    exit;
}
function tooMany($what, $seconds, $limit) {                                // stops one visitor sending too many
    $file = sys_get_temp_dir() . '/alexbc_' . $what . '_' . hash('sha256', __DIR__ . ($_SERVER['REMOTE_ADDR'] ?? ''));
    $times = array_filter(explode(',', (string) @file_get_contents($file)), function ($t) use ($seconds) { return (int) $t > time() - $seconds; });
    if (count($times) >= $limit) return true;
    $times[] = time();
    @file_put_contents($file, implode(',', $times), LOCK_EX);
    return false;
}
// Ratings are real votes from visitors, kept in shop-ratings.php next to this page (created by itself).
// Each visitor has one vote per product; voting again changes it. Delete that file to start again.
$ratingsFile = __DIR__ . '/shop-ratings.php';
$guard = "<?php exit; ?>\n";                                              // keeps the file private
function readRatings($file, $guard) {
    $raw = (string) @file_get_contents($file);
    $data = json_decode(substr($raw, strlen($guard)), true);
    return is_array($data) ? $data : [];
}
function ratingOf($ratings, $id) {
    $v = $ratings[$id] ?? [];
    return ['avg' => $v ? round(array_sum($v) / count($v), 1) : 0, 'count' => count($v)];
}
function saveRating($file, $guard, $id, $stars) {
    $fh = @fopen($file, 'c+');
    if (!$fh) return null;
    flock($fh, LOCK_EX);
    $data = json_decode(substr((string) stream_get_contents($fh), strlen($guard)), true);
    if (!is_array($data)) $data = [];
    $who = substr(hash('sha256', __DIR__ . ($_SERVER['REMOTE_ADDR'] ?? '') . ($_SERVER['HTTP_USER_AGENT'] ?? '')), 0, 20);
    $data[$id][$who] = $stars;
    $out = $guard . json_encode($data);
    rewind($fh); ftruncate($fh, 0);
    $ok = fwrite($fh, $out) === strlen($out);
    fflush($fh); flock($fh, LOCK_UN); fclose($fh);
    return $ok ? ratingOf($data, $id) : null;
}
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $origin = parse_url($_SERVER['HTTP_ORIGIN'] ?? '', PHP_URL_HOST);
    $host   = preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? '');
    if ($origin && strcasecmp($origin, $host) !== 0) reply(403, ['ok' => false, 'error' => 'Please send the inquiry from our website.']);
    if (!empty($_POST['website'])) reply(200, ['ok' => true, 'ref' => 'ALX']);   // hidden field: only robots fill it in

    if (($_POST['action'] ?? '') === 'rate') {
        $id = clean($_POST['id'] ?? '', 40);
        $stars = filter_var($_POST['stars'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
        $real = array_column(array_filter($products, function ($p) { return !$p['sample']; }), 'id');
        if (!$stars || !in_array($id, $real, true)) reply(422, ['ok' => false, 'error' => 'Please choose 1 to 5 stars.']);
        if (tooMany('rate', 3600, 30)) reply(429, ['ok' => false, 'error' => 'Too many ratings. Please try again later.']);
        $r = saveRating($ratingsFile, $guard, $id, $stars);
        if (!$r) reply(500, ['ok' => false, 'error' => 'Sorry, your rating could not be saved.']);
        reply(200, ['ok' => true] + $r);
    }

    $name    = clean($_POST['name'] ?? '', 80);
    $phone   = clean($_POST['phone'] ?? '', 30);
    $email   = clean($_POST['email'] ?? '', 190);
    $place   = clean($_POST['place'] ?? '', 120);
    $message = clean($_POST['message'] ?? '', 1500, true);
    $errors  = [];
    if ($name === '') $errors['name'] = 'Please enter your name.';
    if (strlen(preg_replace('/\D/', '', $phone)) < 7) $errors['phone'] = 'Please enter a valid phone number.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Please enter a valid email address so you can track the order.';

    // Names and prices come from the list above, never from the visitor's browser
    $byId = array_column($products, null, 'id');
    $rows = []; $orderItems = []; $total = 0; $unpriced = false;
    $cart = json_decode(is_string($_POST['cart'] ?? null) ? $_POST['cart'] : '', true);
    foreach (is_array($cart) ? array_slice($cart, 0, 100) : [] as $line) {
        $id  = is_array($line) && is_string($line['id'] ?? null) ? $line['id'] : '';
        $qty = is_array($line) && is_numeric($line['qty'] ?? null) ? max(1, min(9999, (int) $line['qty'])) : 0;
        $size = is_array($line) && is_string($line['size'] ?? null) ? $line['size'] : '';
        if (!isset($byId[$id]) || !$qty || !array_key_exists($size, $byId[$id]['packs']) || isset($rows["$id|$size"])) continue;
        $p = $byId[$id]; $price = $p['packs'][$size];
        $orderItems[] = ['sku'=>$id,'name'=>$p['name'],'size'=>$size,'quantity'=>$qty,'unit_price'=>$price];
        $rows["$id|$size"] = '  ' . $qty . ' x ' . $p['name'] . ($size !== '' ? " $size" : '') . " [$id]" . ($p['sample'] ? ' (SAMPLE ITEM)' : '')
            . ($price !== null ? ' @ ' . rupees($price) . ' = ' . rupees($price * $qty) : ' - price on request');
        if ($price !== null) $total += $price * $qty; else $unpriced = true;
    }
    $customTeaRequested = ($_POST['custom_tea'] ?? '0') === '1';
    if ($customTeaRequested) {
        $teaSku=clean($_POST['custom_tea_sku']??'',40);
        $teaWeight=trim(is_string($_POST['custom_tea_weight']??null)?$_POST['custom_tea_weight']:'');
        $teaUnit=(string)($_POST['custom_tea_unit']??'');
        $teaPack=(string)($_POST['custom_tea_pack']??'');
        $bagCount=filter_var($_POST['custom_tea_bag_count']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>10000]]);
        $packCount=filter_var($_POST['custom_tea_pack_count']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>9999]]);
        $teaProduct=$byId[$teaSku]??null;
        if (!$teaProduct || $teaProduct['cat']!=='tea' || $teaProduct['sample']) $errors['custom_tea']='Choose a listed Ceylon tea product.';
        if (!is_numeric($teaWeight)||(float)$teaWeight<=0||(float)$teaWeight>1000000) $errors['custom_tea']='Enter a valid custom weight.';
        if (!in_array($teaUnit,['g','kg'],true)) $errors['custom_tea']='Choose grams or kilograms.';
        if (!in_array($teaPack,['packet','tea_bags'],true)) $errors['custom_tea']='Choose packet or tea bag packing.';
        if ($teaPack==='tea_bags'&&$bagCount===false) $errors['custom_tea']='Enter the number of tea bags in each pack.';
        if ($packCount===false) $errors['custom_tea']='Enter how many packs you need.';
        if (!$errors) {
            $weightText=rtrim(rtrim(number_format((float)$teaWeight,3,'.',''),'0'),'.').' '.$teaUnit;
            $packText=$teaPack==='tea_bags'?'Tea bags, '.$bagCount.' bags per pack':'Loose tea packet';
            $size='Custom '.$weightText.'; '.$packText;
            $customTeaDetails=['product_sku'=>$teaSku,'weight'=>(float)$teaWeight,'weight_unit'=>$teaUnit,'packing'=>$teaPack,'bags_per_pack'=>$teaPack==='tea_bags'?(int)$bagCount:null,'pack_count'=>(int)$packCount];
            $orderItems[]=['sku'=>'CUSTOM-'.$teaSku,'name'=>$teaProduct['name'],'size'=>$size,'quantity'=>(int)$packCount,'unit_price'=>null,'custom_tea'=>$customTeaDetails];
            $rows['custom-tea']='  Custom tea: '.$packCount.' x '.$teaProduct['name'].'; '.$weightText.' per pack; '.$packText.' - price to be confirmed';
            $unpriced=true;
        }
    }
    if (!$rows && !$customTeaRequested) $errors['cart'] = 'Your cart is empty. Please add at least one product or a custom tea order.';
    if ($errors) reply(422, ['ok' => false, 'errors' => $errors, 'error' => reset($errors)]);
    if (tooMany('inq', 600, 5)) reply(429, ['ok' => false, 'error' => 'You have sent several inquiries already. Please wait a few minutes, or send this one on WhatsApp.']);

    $ref  = 'ALX-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
    $trackingToken=bin2hex(random_bytes(32));
    $trackingUrl=rtrim((string)($site['url']?:'https://www.alexbc.lk'),'/').'/track-order.php?token='.$trackingToken;
    // Save a durable order/inquiry before attempting email delivery. Cart prices above
    // are recalculated from the server-side catalogue, never trusted from the browser.
    if ($db = alex_site_db()) {
        try {
            $q = $db->prepare("INSERT INTO orders(reference,customer_name,email,phone,address,items_json,total,customer_note,ip_hash,tracking_token) VALUES(?,?,?,?,?,?,?,?,?,?)");
            $q->execute([$ref,$name,$email,$phone,$place,json_encode($orderItems,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),$total,$message,hash('sha256',($_SERVER['REMOTE_ADDR']??'').'|'.($_SERVER['HTTP_USER_AGENT']??'')),hash('sha256',$trackingToken)]);
        } catch (Throwable $e) { error_log('AlexBC order save failed: '.$e->getMessage()); reply(500,['ok'=>false,'error'=>'Your request could not be recorded. Please try again or contact us by phone.']); }
    }
    $orderDetails = "Order reference: $ref\n\nITEMS\n" . implode("\n", $rows) . "\n"
        . ($total ? "\n  Estimated total: " . rupees($total) . ($unpriced ? ' (items without a price are not included)' : '') . "\n" : '')
        . "\nCUSTOMER\n  Name: $name\n  Phone: $phone\n  Email: " . ($email ?: '-') . "\n  Company / city: " . ($place ?: '-') . "\n"
        . "\nMESSAGE\n" . ($message ?: '-') . "\n\nTrack your order: $trackingUrl\n";
    $customerBody="Thank you for your order inquiry with AlexBC. Our team will confirm availability, final pricing and delivery.\n\n".$orderDetails;
    $customerSent=alex_site_send_email($email,'We received your AlexBC order inquiry '.$ref,$customerBody,'info@alexbc.lk');
    $businessSent=alex_site_send_email('info@alexbc.lk','New shop order inquiry '.$ref,$orderDetails,$email);
    if(!$customerSent||!$businessSent)error_log('AlexBC inquiry email delivery incomplete for '.$ref.' (customer='.($customerSent?'yes':'no').', business='.($businessSent?'yes':'no').')');
    reply(200,['ok'=>true,'ref'=>$ref,'tracking_url'=>$trackingUrl,'emails_sent'=>(bool)($customerSent&&$businessSent)]);
}

// =====================================================================
// 4. THE PAGE
// =====================================================================
$year = date('Y');
function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
function priceText($n) { return $n === null ? 'Price on request' : rupees($n); }
$ratings = readRatings($ratingsFile, $guard);
$waText  = rawurlencode('Hi, I would like to know more about your products.');
$pageUrl = $site['url'] . '/commodities.php';
$counts  = array_count_values(array_column($products, 'cat'));
$shopJson = json_encode([
    'products' => array_map(function ($p) use ($categories, $ratings) {
        $packs = [];
        foreach ($p['packs'] as $size => $price) $packs[] = ['size' => (string) $size, 'price' => $price];
        return ['id' => $p['id'], 'name' => $p['name'], 'full' => $p['full'], 'label' => $p['label'], 'img' => $p['img'], 'icon' => $p['icon'], 'packs' => $packs, 'text' => $p['text'],
                'points' => $p['points'], 'cat' => $categories[$p['cat']]['name'], 'line' => $categories[$p['cat']]['line'], 'type' => $p['type'], 'sample' => $p['sample'], 'rating' => ratingOf($ratings, $p['id'])];
    }, $products),
    'lines' => $lines,
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shop Ceylon Tea, Cakes &amp; Gifts | Alex Business Consultancy</title>
    <meta name="description" content="Browse Ceylon tea, cakes and savoury items, gifts and ornaments from Alex Business Consultancy. Add products to your cart and send us an inquiry.">
    <meta name="keywords" content="Ceylon tea, BOP tea, BOPF tea, chai tea, green tea, cakes, savoury, gifts, ornaments, Alex Business Consultancy, AlexBC, Sri Lanka">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Alex Business Consultancy">
    <meta name="theme-color" content="#04418C">
    <link rel="canonical" href="<?= e($pageUrl) ?>">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($site['name']) ?>">
    <meta property="og:title" content="Shop Ceylon Tea, Cakes &amp; Gifts | AlexBC">
    <meta property="og:description" content="Add products to your cart and send us an inquiry.">
    <meta property="og:url" content="<?= e($pageUrl) ?>">
    <meta property="og:image" content="<?= e($site['url']) ?>/images/uploads/Logo/Alexbc%20Logo.png">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="<?= e($site['logo']) ?>">
    <link rel="apple-touch-icon" href="<?= e($site['logo']) ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://images.pexels.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" referrerpolicy="no-referrer">

    <style>
        /* =========================================================
           TOKENS
           ========================================================= */
        :root {
            --primary: #0DB3A4;
            --primary-600: #0a9a8d;
            --secondary: #04418C;
            --deep: #071C33;
            --deep-2: #0b2744;
            --accent: #4fd1c5;
            --tea: #1f5f3a;
            --tea-soft: #e8f3ea;
            --gold: #d9a441;
            --sand: #fbf7ef;
            --ink: #0f1f33;
            --text: #334155;
            --muted: #64748b;
            --line: rgba(15, 31, 51, .09);
            --bg: #f6f9fc;
            --white: #fff;
            --grad: linear-gradient(135deg, var(--primary), var(--secondary));
            --shadow-sm: 0 4px 14px rgba(7, 28, 51, .06);
            --shadow: 0 18px 50px rgba(7, 28, 51, .10);
            --shadow-lg: 0 30px 80px rgba(7, 28, 51, .18);
            --r-sm: 12px;
            --r: 20px;
            --r-lg: 28px;
            --container: 1280px;
            --font: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            --display: 'Fraunces', Georgia, serif;
            --header-h: 72px;
        }

        /* =========================================================
           BASE
           ========================================================= */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; scroll-padding-top: calc(var(--header-h) + 12px); }
        html, body { overflow-x: clip; }
        body {
            font-family: var(--font);
            font-size: 16px;
            line-height: 1.65;
            color: var(--text);
            background: var(--bg);
            -webkit-font-smoothing: antialiased;
        }
        img { max-width: 100%; display: block; }
        a { color: inherit; text-decoration: none; transition: color .2s, background .2s, transform .2s, box-shadow .2s; }
        ul { list-style: none; }
        button { font: inherit; cursor: pointer; border: 0; background: none; }
        h1, h2, h3, h4 { color: var(--ink); line-height: 1.15; letter-spacing: -.02em; }
        .container { width: 100%; max-width: var(--container); margin: 0 auto; padding: 0 24px; }
        .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
        .skip-link {
            position: absolute; left: 16px; top: -60px; z-index: 100000;
            background: var(--deep); color: #fff; padding: 10px 16px; border-radius: 10px; font-weight: 700;
        }
        .skip-link:focus { top: 12px; }
        :focus-visible { outline: 3px solid var(--accent); outline-offset: 3px; border-radius: 6px; }

        /* =========================================================
           BUTTONS & SHARED
           ========================================================= */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            padding: 14px 26px; border-radius: 999px; font-weight: 700; font-size: 15px;
            border: 1.5px solid transparent; white-space: nowrap;
        }
        .btn-primary { background: var(--grad); color: #fff; box-shadow: 0 14px 30px rgba(13, 179, 164, .28); }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 20px 40px rgba(13, 179, 164, .35); }
        .btn-ghost { background: rgba(255,255,255,.1); color: #fff; border-color: rgba(255,255,255,.35); backdrop-filter: blur(10px); }
        .btn-ghost:hover { background: #fff; color: var(--secondary); }
        .btn-light { background: #fff; color: var(--secondary); }
        .btn-light:hover { transform: translateY(-2px); box-shadow: var(--shadow); }
        .btn-tea { background: var(--tea); color: #fff; }
        .btn-tea:hover { background: #174a2d; transform: translateY(-2px); }
        .btn-outline { border-color: var(--line); color: var(--ink); background: #fff; }
        .btn-outline:hover { border-color: var(--primary); color: var(--primary); }

        .eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 12.5px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase;
            color: var(--primary);
        }
        .eyebrow::before { content: ''; width: 22px; height: 2px; background: currentColor; border-radius: 2px; }
        .section { padding: 110px 0; }
        .section-head { max-width: 720px; margin: 0 auto 56px; text-align: center; }
        .section-head h2 { font-size: clamp(30px, 4vw, 46px); font-weight: 800; margin: 12px 0 14px; }
        .section-head h2 em { font-family: var(--display); font-style: italic; font-weight: 600; color: var(--secondary); }
        .section-head p { color: var(--muted); font-size: 17px; }

        /* =========================================================
           SECTION LOADING ANIMATIONS (a different one for each section)
           Hero   : headline lines slide up (see "hero entrance")
           Categories: tiles flip up, pictures pop
           Products: tea rises like steam, cakes puff up, gifts open like a box
           Order  : steps arrive one by one
           CTA    : banner sweeps across from the left, text and buttons follow
           Footer : columns come into focus from a blur
           --d is the start delay, set by the script
           ========================================================= */
        .reveal { --ease: cubic-bezier(.22,1,.36,1); }

        /* 01 Categories: tiles flip up one after another, pictures pop */
        .cat-tile.reveal:not(.is-visible) { opacity: 0; transform: perspective(900px) translateY(60px) rotateX(-50deg); }
        .cat-tile.reveal:not(.done) { transition: opacity .6s ease var(--d, 0s), transform 1.1s var(--ease) var(--d, 0s); }
        .cat-tile .cat-pic { transition: transform .8s cubic-bezier(.34,1.56,.64,1) calc(var(--d, 0s) + .35s); }
        .cat-tile.reveal:not(.is-visible) .cat-pic { transform: scale(0) rotate(-40deg); }

        /* 02 Products: headings slide in; every category has its own card entrance */
        .group-head.reveal { opacity: 0; transform: translateX(-60px); transition: opacity .7s ease var(--d, 0s), transform 1s var(--ease) var(--d, 0s); }
        .group-head.reveal.is-visible { opacity: 1; transform: none; }
        .card.reveal:not(.done) { transition: opacity .7s ease var(--d, 0s), transform 1.1s cubic-bezier(.2,1.15,.35,1) var(--d, 0s), filter .9s ease var(--d, 0s); }
        .group-tea .card.reveal:not(.is-visible)   { opacity: 0; transform: translateY(70px); filter: blur(14px); }              /* Tea: rises like steam */
        .group-cakes .card.reveal:not(.is-visible) { opacity: 0; transform: translateY(30px) scale(.6); }                        /* Cakes: puffs up like baking */
        .group-gifts .card.reveal:not(.is-visible) { opacity: 0; transform: perspective(900px) rotateY(80deg); transform-origin: 0 50%; } /* Gifts: opens like a box lid */
        .card.swap { animation: swap .45s cubic-bezier(.22,1,.36,1) backwards; }
        @keyframes swap { from { opacity: 0; transform: translateY(18px) scale(.96); } }

        /* 03 How it works: heading opens from the centre, steps arrive in order from the left */
        .how .section-head > * { clip-path: inset(0 50% -20% 50%); transition: clip-path 1.1s cubic-bezier(.77,0,.18,1) var(--d, 0s); }
        .how .section-head.is-visible > * { clip-path: inset(0 -5% -20% -5%); }
        .steps li.reveal { opacity: 0; transform: translateX(-90px); transition: opacity .7s ease calc(var(--d, 0s) * 1.6), transform 1.1s var(--ease) calc(var(--d, 0s) * 1.6); }
        .steps li.reveal.is-visible { opacity: 1; transform: none; }

        /* 04 Call to action */
        .cta-reveal .page-cta { clip-path: inset(0 100% 0 0 round 36px); transition: clip-path 1.3s cubic-bezier(.77,0,.18,1) var(--d, 0s); }
        .cta-reveal.is-visible .page-cta { clip-path: inset(-110px -110px -110px -110px round 36px); }
        .cta-reveal .page-cta h2, .cta-reveal .page-cta p, .cta-reveal .cta-actions .btn { opacity: 0; transform: translateY(34px); }
        .cta-reveal:not(.done) .page-cta h2, .cta-reveal:not(.done) .page-cta p, .cta-reveal:not(.done) .cta-actions .btn { transition: opacity .7s ease, transform .9s cubic-bezier(.34,1.4,.64,1); transition-delay: calc(var(--d, 0s) + .7s); }
        .cta-reveal:not(.done) .page-cta p { transition-delay: calc(var(--d, 0s) + .82s); }
        .cta-reveal:not(.done) .cta-actions .btn { transition-delay: calc(var(--d, 0s) + .94s); }
        .cta-reveal:not(.done) .cta-actions .btn + .btn { transition-delay: calc(var(--d, 0s) + 1.06s); }
        .cta-reveal.is-visible .page-cta h2, .cta-reveal.is-visible .page-cta p, .cta-reveal.is-visible .cta-actions .btn { opacity: 1; transform: none; }
        .cta-reveal.done .cta-actions .btn-light:hover { transform: translateY(-2px); }

        /* 05 Footer */
        .footer .reveal { opacity: 0; filter: blur(14px); transition: opacity 1.1s ease var(--d, 0s), filter 1.2s ease var(--d, 0s); }
        .footer .reveal.is-visible { opacity: 1; filter: blur(0); }
        .footer-bottom.reveal { border-top-color: transparent; position: relative; }
        .footer-bottom.reveal::before { content: ''; position: absolute; left: 0; right: 0; top: -1px; height: 1px; background: rgba(255,255,255,.14); transform: scaleX(0); transform-origin: 0 50%; transition: transform 1.6s var(--ease) var(--d, 0s); }
        .footer-bottom.is-visible::before { transform: none; }

        /* =========================================================
           SCROLL PROGRESS
           ========================================================= */
        #scroll-progress {
            position: fixed; top: 0; left: 0; height: 3px; width: 100%;
            transform-origin: 0 50%; transform: scaleX(0);
            background: var(--grad); z-index: 100001;
        }

        /* =========================================================
           TOP BAR
           ========================================================= */
        .top-bar { background: var(--deep); color: rgba(255,255,255,.72); font-size: 13px; }
        .top-bar .container { display: flex; justify-content: space-between; align-items: center; gap: 12px; min-height: 40px; flex-wrap: wrap; }
        .top-bar .info { display: flex; gap: 22px; flex-wrap: wrap; align-items: center; }
        .top-bar .info a, .top-bar .info span { display: inline-flex; align-items: center; gap: 8px; }
        .top-bar .info i { color: var(--accent); font-size: 12px; }
        .top-bar a:hover { color: #fff; }
        .social { display: flex; gap: 6px; }
        .social a {
            width: 30px; height: 30px; display: grid; place-items: center; border-radius: 50%;
            color: rgba(255,255,255,.65); font-size: 13px;
        }
        .social a:hover { background: rgba(255,255,255,.1); color: #fff; }

        /* =========================================================
           HEADER
           ========================================================= */
        .site-header {
            position: sticky; top: 0; z-index: 1000;
            background: rgba(255,255,255,.88);
            backdrop-filter: saturate(1.6) blur(16px); -webkit-backdrop-filter: saturate(1.6) blur(16px);
            border-bottom: 1px solid transparent;
            transition: box-shadow .3s, border-color .3s;
        }
        .site-header.scrolled { box-shadow: 0 10px 30px rgba(7,28,51,.07); border-color: var(--line); }
        .site-header .container { display: flex; align-items: center; justify-content: space-between; height: var(--header-h); gap: 20px; }
        .brand { display: flex; align-items: center; gap: 12px; font-weight: 800; font-size: 21px; color: var(--deep); letter-spacing: -.02em; }
        .brand img { height: 44px; width: auto; border-radius: 10px; }
        .brand b { color: var(--primary); font-weight: 800; }
        .brand small { display: block; font-size: 10.5px; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; color: var(--muted); line-height: 1; margin-top: 3px; }

        .nav { display: flex; align-items: center; gap: 4px; }
        .nav > li { position: relative; }
        .nav > li > a, .nav > li > button {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 10px 14px; border-radius: 999px;
            font-size: 14px; font-weight: 600; color: var(--ink);
        }
        .nav > li > a:hover, .nav > li > button:hover, .nav > li > a.active { color: var(--secondary); background: rgba(13,179,164,.09); }
        .nav .chev { font-size: 10px; transition: transform .25s; }
        .dropdown {
            position: absolute; top: calc(100% + 8px); left: 0; min-width: 320px;
            background: #fff; border: 1px solid var(--line); border-radius: var(--r);
            box-shadow: var(--shadow-lg); padding: 10px;
            opacity: 0; visibility: hidden; transform: translateY(8px); transition: .22s ease;
        }
        .dropdown::before { content: ''; position: absolute; left: 0; right: 0; top: -12px; height: 12px; }
        .has-dropdown:hover .dropdown, .has-dropdown:focus-within .dropdown, .has-dropdown.open .dropdown { opacity: 1; visibility: visible; transform: none; }
        .has-dropdown:hover .chev, .has-dropdown.open .chev { transform: rotate(180deg); }
        .dropdown a { display: flex; gap: 12px; align-items: flex-start; padding: 12px; border-radius: 14px; }
        .dropdown a:hover { background: var(--bg); }
        .dropdown .ico { flex: 0 0 38px; height: 38px; border-radius: 12px; display: grid; place-items: center; background: rgba(13,179,164,.1); color: var(--primary); }
        .dropdown strong { display: block; color: var(--ink); font-size: 14px; line-height: 1.3; }
        .dropdown span { display: block; color: var(--muted); font-size: 12.5px; line-height: 1.4; margin-top: 2px; }
        .nav-cta { margin-left: 8px; padding: 11px 20px !important; font-size: 14px !important; }
        .nav > li > a.nav-cta, .nav > li > a.nav-cta:hover { color: #fff; background: var(--grad); }
        .menu-toggle { display: none; width: 44px; height: 44px; border-radius: 12px; font-size: 20px; color: var(--deep); }
        .menu-toggle:hover { background: var(--bg); }

        /* =========================================================
           TICKER
           ========================================================= */
        .ticker { background: var(--grad); color: #fff; overflow: hidden; padding: 14px 0; }
        .ticker-track { display: flex; width: max-content; animation: ticker 36s linear infinite; }
        .ticker:hover .ticker-track { animation-play-state: paused; }
        .ticker-item { display: flex; align-items: center; gap: 12px; padding: 0 34px; font-weight: 700; font-size: 14.5px; white-space: nowrap; }
        .ticker-item i { color: #ffe08a; }
        @keyframes ticker { to { transform: translateX(-50%); } }

        /* =========================================================
           FOOTER
           ========================================================= */
        .footer { background: var(--deep); color: rgba(255,255,255,.65); padding-top: 76px; font-size: 14.5px; position: relative; }
        .footer-grid { display: grid; grid-template-columns: 1.6fr 1fr 1fr 1.2fr; gap: 40px; padding-bottom: 50px; }
        .footer .brand { color: #fff; }
        .footer .brand small { color: rgba(255,255,255,.5); }
        .footer-about { margin: 18px 0 22px; max-width: 340px; }
        .footer h4 { color: #fff; font-size: 15px; font-weight: 700; margin-bottom: 18px; }
        .footer ul li { margin-bottom: 10px; }
        .footer ul a:hover { color: #fff; padding-left: 4px; }
        .footer-contact li { display: flex; gap: 12px; align-items: flex-start; }
        .footer-contact i { color: var(--accent); margin-top: 5px; width: 16px; }
        .footer .social a { width: 38px; height: 38px; background: rgba(255,255,255,.06); }
        .footer .social a:hover { background: var(--primary); }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,.08); padding: 22px 0; display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; font-size: 13px; }
        .footer-bottom a { text-decoration: underline; text-underline-offset: 3px; }
        .footer-bottom a:hover { color: #fff; }

        /* =========================================================
           FLOATING: WHATSAPP, BACK TO TOP, COOKIE
           ========================================================= */
        .wa-float {
            position: fixed; right: 20px; bottom: 20px; z-index: 9999;
            display: inline-flex; align-items: center; gap: 10px; padding: 12px 20px 12px 14px;
            border-radius: 999px; background: #25D366; color: #fff; font-weight: 700; font-size: 15px;
            box-shadow: 0 14px 34px rgba(37,211,102,.4);
        }
        .wa-float i { font-size: 26px; }
        .wa-float:hover { transform: translateY(-3px); background: #1ebe5b; }
        .wa-float::before { content: ''; position: absolute; inset: 0; border-radius: inherit; box-shadow: 0 0 0 0 rgba(37,211,102,.55); animation: waPing 2.4s infinite; }
        @keyframes waPing { 70% { box-shadow: 0 0 0 16px rgba(37,211,102,0); } 100% { box-shadow: 0 0 0 0 rgba(37,211,102,0); } }
        .to-top {
            position: fixed; right: 24px; bottom: 92px; z-index: 9998; width: 46px; height: 46px; border-radius: 50%;
            background: #fff; color: var(--secondary); box-shadow: var(--shadow); display: grid; place-items: center;
            opacity: 0; visibility: hidden; transform: translateY(10px); transition: .3s;
        }
        .to-top.show { opacity: 1; visibility: visible; transform: none; }
        .to-top:hover { background: var(--secondary); color: #fff; }


        /* =========================================================
           PRELOADER
           ========================================================= */
        .preloader {
            position: fixed; inset: 0; z-index: 100002; display: flex; flex-direction: column; align-items: center; justify-content: center;
            background: radial-gradient(circle at 25% 20%, rgba(79,209,197,.35), transparent 35%), var(--grad);
            transition: opacity .5s ease, visibility .5s ease;
        }
        .preloader.hidden { opacity: 0; visibility: hidden; pointer-events: none; }
        .loader-logo { width: 100px; height: 100px; border-radius: 26px; background: #fff url('images/uploads/Logo/Alexbc Logo.png') no-repeat center/76%; box-shadow: 0 20px 55px rgba(0,0,0,.25); animation: logoFloat 1.6s ease-in-out infinite; }
        .loader-text { margin-top: 18px; color: #fff; font-weight: 600; letter-spacing: .04em; }
        @keyframes logoFloat { 50% { transform: translateY(-8px) scale(1.04); } }

        /* Custom cursor (mouse only) */
        .c-dot, .c-ring { position: fixed; top: 0; left: 0; z-index: 100003; pointer-events: none; border-radius: 50%; transform: translate(-50%, -50%); opacity: 0; }
        body.has-cursor .c-dot, body.has-cursor .c-ring { opacity: 1; }
        body.has-cursor, body.has-cursor a, body.has-cursor button { cursor: none; }
        .c-dot { width: 7px; height: 7px; background: var(--primary); }
        .c-ring { width: 38px; height: 38px; border: 1.5px solid rgba(13,179,164,.55); display: grid; place-items: center; font-size: 12px; font-weight: 800; color: #fff; transition: width .35s cubic-bezier(.16,.84,.44,1), height .35s cubic-bezier(.16,.84,.44,1), background .35s, border-color .35s; }
        .c-ring span { opacity: 0; transition: opacity .2s; white-space: nowrap; }
        .c-ring.big { width: 88px; height: 88px; background: var(--primary); border-color: var(--primary); }
        .c-ring.big span { opacity: 1; }

        /* Header shrinks on scroll */
        .site-header .container { transition: height .35s ease; }
        .site-header.scrolled .container { height: 62px; }
        .site-header .brand img { transition: height .35s ease; }
        .site-header.scrolled .brand img { height: 38px; }

        /* =========================================================
           PAGE HERO
           ========================================================= */
        .page-hero { position: relative; overflow: hidden; isolation: isolate; color: #fff; background: var(--deep); display: flex; flex-direction: column; justify-content: center; min-height: min(80vh, 720px); }
        .page-hero-bg {
            position: absolute; inset: 0; z-index: -2;
            background: url('https://images.pexels.com/photos/7580849/pexels-photo-7580849.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1920&h=1080') center 40% / cover no-repeat;
            transform: scale(1.12); transition: transform 7s ease-out;
        }
        body.ready .page-hero-bg { transform: scale(1); }
        .page-hero::after {
            content: ''; position: absolute; inset: 0; z-index: -1;
            background:
                linear-gradient(100deg, rgba(7,28,51,.95) 0%, rgba(7,28,51,.82) 40%, rgba(4,65,140,.5) 72%, rgba(13,179,164,.18) 100%),
                linear-gradient(to top, rgba(7,28,51,.55), transparent 45%);
        }
        .page-hero .container { display: grid; grid-template-columns: 1.4fr .8fr; gap: 48px; align-items: center; padding-top: 80px; padding-bottom: 130px; }
        .hero-chip {
            display: inline-flex; align-items: center; gap: 10px; padding: 8px 16px 8px 8px;
            border-radius: 999px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.18);
            font-size: 13px; font-weight: 600; backdrop-filter: blur(10px);
        }
        .hero-chip span { background: var(--grad); padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
        .page-hero h1 { color: #fff; font-size: clamp(36px, 5.2vw, 68px); font-weight: 800; line-height: 1.04; letter-spacing: -.035em; margin: 22px 0 18px; }
        .page-hero h1 em { font-family: var(--display); font-style: italic; font-weight: 600; letter-spacing: -.01em; background: linear-gradient(90deg, #7ff6ea, #e9fffc); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .page-hero-text { font-size: 18px; color: rgba(255,255,255,.82); max-width: 640px; margin-bottom: 28px; }
        .breadcrumb {
            display: inline-flex; flex-wrap: wrap; align-items: center; gap: 10px; padding: 9px 18px; border-radius: 999px;
            background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.18); backdrop-filter: blur(10px);
            font-size: 13px; font-weight: 600; color: rgba(255,255,255,.65);
        }
        .breadcrumb a { display: inline-flex; align-items: center; gap: 6px; color: rgba(255,255,255,.88); }
        .breadcrumb a:hover { color: var(--accent); }
        .breadcrumb .sep { font-size: 9px; color: var(--accent); }
        .breadcrumb .current { color: #fff; }
        .page-hero-badge {
            justify-self: end; width: 250px; padding: 32px 26px; text-align: center; border-radius: 32px;
            background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2);
            backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); box-shadow: var(--shadow-lg);
        }
        .page-hero-badge .ico { width: 58px; height: 58px; margin: 0 auto 14px; border-radius: 18px; display: grid; place-items: center; background: var(--grad); font-size: 22px; }
        .page-hero-badge strong { display: block; font-size: 22px; line-height: 1.2; color: #fff; margin-bottom: 6px; }
        .page-hero-badge span { display: block; font-size: 14px; color: rgba(255,255,255,.8); line-height: 1.5; }

        /* hero entrance: line-by-line headline, then the rest */
        .page-hero h1 .hl { display: block; overflow: hidden; padding: 0 .12em .08em 0; }
        .page-hero h1 .hl > span { display: block; transform: translateY(112%); transition: transform 1.1s cubic-bezier(.19,1,.22,1); }
        .page-hero h1 .hl:nth-child(2) > span { transition-delay: .12s; }
        body.ready .page-hero h1 .hl > span { transform: none; }
        .hero-fade { opacity: 0; transform: translateY(16px); transition: opacity .9s cubic-bezier(.16,.84,.44,1), transform .9s cubic-bezier(.16,.84,.44,1); }
        .hero-fade.d0 { transition-delay: .05s; } .hero-fade.d1 { transition-delay: .6s; } .hero-fade.d2 { transition-delay: .75s; } .hero-fade.d3 { transition-delay: .9s; }
        body.ready .hero-fade { opacity: 1; transform: none; }


        /* =========================================================
           CALL TO ACTION
           ========================================================= */
        .cta-section { padding: 0 0 110px; background: #fff; }
        .page-cta {
            position: relative; overflow: hidden; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 26px 40px;
            padding: 60px 64px; border-radius: 36px; color: #fff; box-shadow: var(--shadow-lg);
            background: linear-gradient(120deg, var(--secondary), var(--primary));
        }
        .page-cta::before { content: ''; position: absolute; width: 320px; height: 320px; border-radius: 50%; right: -100px; top: -140px; background: rgba(255,255,255,.12); }
        .page-cta > * { position: relative; }
        .page-cta h2 { color: #fff; font-size: clamp(28px, 3vw, 42px); font-weight: 800; margin-bottom: 10px; }
        .page-cta p { color: rgba(255,255,255,.88); font-size: 17px; }
        .page-cta .cta-actions { display: flex; flex-wrap: wrap; gap: 12px; }

        /* =========================================================
           RESPONSIVE
           ========================================================= */
        @media (max-width: 1100px) {
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 992px) {
            :root { --header-h: 66px; }
            /* toggle sits in the right corner */
            .site-header .container { justify-content: flex-start; gap: 0; }
            .menu-toggle { display: grid; place-items: center; margin: 0 -8px 0 auto; flex: 0 0 44px; }
            /* menu opens directly below the header and fills the rest of the screen */
            .nav {
                position: absolute; top: 100%; left: 0; right: 0;
                height: calc(100vh - var(--menu-top, 106px)); height: calc(100dvh - var(--menu-top, 106px));
                flex-direction: column; align-items: stretch; gap: 2px;
                background: #fff; padding: 16px 20px 40px; overflow-y: auto;
                opacity: 0; transform: translateY(-8px); transition: opacity .25s ease, transform .25s ease, visibility .25s; visibility: hidden;
            }
            .nav.open { opacity: 1; transform: none; visibility: visible; }
            .nav > li > a, .nav > li > button { width: 100%; justify-content: space-between; padding: 14px 16px; font-size: 16px; border-radius: 14px; }
            .dropdown { position: static; opacity: 1; visibility: visible; transform: none; box-shadow: none; border: 0; padding: 0 0 8px 8px; min-width: 0; display: none; }
            .has-dropdown:hover .dropdown { display: none; }
            .has-dropdown.open .dropdown { display: block; }
            .has-dropdown:hover .chev { transform: none; }
            .has-dropdown.open .chev { transform: rotate(180deg); }
            .nav-cta { margin: 14px 0 0; justify-content: center !important; color: #fff !important; }
            html.nav-lock { overflow: hidden; }
            body.nav-open .wa-float, body.nav-open .to-top { opacity: 0; visibility: hidden; }
            .nav > li { flex: 0 0 auto; }

            .page-hero .container { grid-template-columns: 1fr; padding-top: 60px; }
            .page-hero-badge { display: none; }
        }
        @media (max-width: 768px) {
            .top-bar .container { justify-content: center; padding-top: 6px; padding-bottom: 6px; }
            .top-bar .info { justify-content: center; gap: 6px 16px; font-size: 12px; }
            .top-bar .info .loc, .top-bar .social { display: none; }
            .page-hero { min-height: auto; }
            .page-hero .container { padding-bottom: 110px; }
            .page-hero-text { font-size: 16px; }
            .cta-section { padding-bottom: 80px; }
            .page-cta { padding: 36px 26px; border-radius: 28px; }
            .page-cta .cta-actions, .page-cta .btn { width: 100%; }
            .footer-grid { grid-template-columns: 1fr; gap: 32px; }
            .footer-bottom { justify-content: center; text-align: center; }
            .wa-float { padding: 14px; }
            .wa-float .label { display: none; }
            .to-top { bottom: 86px; right: 26px; }
        }
        @media (max-width: 480px) { .container { padding: 0 18px; } }
        /* =========================================================
           SHOP: hero, categories
           ========================================================= */
        .page-hero { min-height: min(62vh, 560px); }
        /* banner photo: tea set, cakes and flowers (Pexels 31333909) */
        .page-hero-bg { background: var(--deep) url('https://images.pexels.com/photos/31333909/pexels-photo-31333909.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=2400&h=1125') 0 70% / 125% auto no-repeat; }
        .page-hero::after { background: linear-gradient(95deg, rgba(7,28,51,.95) 0%, rgba(7,28,51,.8) 36%, rgba(7,28,51,.2) 66%, rgba(7,28,51,.05) 100%), linear-gradient(to top, rgba(7,28,51,.45), transparent 35%); }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; }
        .cats { position: relative; z-index: 3; margin: -70px 0 40px; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 22px; }
        .cat-tile { display: flex; align-items: center; gap: 18px; width: 100%; padding: 18px; text-align: left; background: #fff; border: 1px solid var(--line); border-radius: var(--r-lg); box-shadow: var(--shadow-lg); transition: transform .3s, border-color .3s; }
        .cat-tile:hover { transform: translateY(-5px); border-color: rgba(13,179,164,.4); }
        .cat-pic { position: relative; flex: 0 0 92px; width: 92px; height: 92px; border-radius: 20px; overflow: hidden; display: grid; place-items: center; color: #fff; font-size: 32px; background: var(--grad); }
        .cat-pic img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; background: #fff; }
        .cat-tile strong { display: block; color: var(--ink); font-size: 18px; line-height: 1.25; }
        .cat-tile span { display: block; font-size: 13.5px; line-height: 1.45; color: var(--muted); margin-top: 4px; }
        .cat-tile small { display: inline-flex; gap: 7px; align-items: center; margin-top: 8px; font-size: 13px; font-weight: 700; color: var(--secondary); }

        /* =========================================================
           SHOP: search and filters (stays under the header)
           ========================================================= */
        .shop { padding: 0 0 40px; background: linear-gradient(180deg, #f5f9fe 0%, #eef7f4 100%); scroll-margin-top: 40px; }
        .shop-bar { position: sticky; top: 72px; z-index: 50; display: flex; align-items: center; gap: 12px; padding: 12px; margin-bottom: 14px; background: #fff; border: 1px solid var(--line); border-radius: 22px; box-shadow: var(--shadow); }
        .tabs { display: flex; gap: 4px; flex: 1; min-width: 0; overflow-x: auto; scrollbar-width: none; }
        .tabs::-webkit-scrollbar { display: none; }
        .tab { flex: none; display: inline-flex; align-items: center; gap: 8px; padding: 11px 16px; border-radius: 14px; font-size: 14px; font-weight: 700; color: var(--ink); white-space: nowrap; transition: background .2s, color .2s; }
        .tab:hover { background: rgba(13,179,164,.09); }
        .tab[aria-pressed="true"] { background: var(--secondary); color: #fff; }
        .tab small { font-size: 12px; opacity: .7; }
        .search { position: relative; flex: 0 1 260px; }
        .search i { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 14px; pointer-events: none; }
        .search input { width: 100%; padding: 11px 14px 11px 40px; border-radius: 14px; border: 1px solid var(--line); background: var(--bg); font: inherit; font-size: 15px; color: var(--ink); }
        .types { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; }
        .types:empty { margin: 0; }
        .type { padding: 7px 15px; border-radius: 999px; border: 1px solid var(--line); background: #fff; font-size: 13px; font-weight: 700; color: var(--text); }
        .type[aria-pressed="true"] { border-color: var(--primary); background: rgba(13,179,164,.1); color: var(--secondary); }

        /* =========================================================
           SHOP: products
           ========================================================= */
        .group { padding: 22px 0 46px; }
        .group[hidden], .card[hidden], .type[hidden] { display: none; }
        .group-head { display: flex; align-items: center; gap: 16px; margin-bottom: 24px; }
        .group-head i { flex: 0 0 48px; height: 48px; border-radius: 16px; display: grid; place-items: center; color: #fff; font-size: 19px; background: var(--grad); }
        .group-head h2 { font-size: clamp(24px, 2.6vw, 34px); font-weight: 800; }
        .grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 22px; }
        .card { position: relative; display: flex; flex-direction: column; background: #fff; border: 1px solid var(--line); border-radius: 24px; overflow: hidden; box-shadow: var(--shadow-sm); transition: box-shadow .3s, border-color .3s; }
        .card:hover { box-shadow: var(--shadow); border-color: rgba(13,179,164,.35); }
        .pic { position: relative; display: grid; place-items: center; width: 100%; aspect-ratio: 1 / 1; overflow: hidden; background: linear-gradient(145deg, #e9f6f4, #e6eef8); color: var(--secondary); }
        .pic > i { font-size: clamp(38px, 5vw, 64px); opacity: .5; }
        .pic img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; background: #fff; transition: transform .5s ease; }
        .card:hover .pic img { transform: scale(1.05); }
        .quick { position: absolute; left: 50%; bottom: 14px; transform: translate(-50%, 12px); padding: 9px 18px; border-radius: 999px; background: rgba(7,28,51,.88); color: #fff; font-size: 13px; font-weight: 700; white-space: nowrap; opacity: 0; transition: .25s; }
        .card:hover .quick, .pic:focus-visible .quick { opacity: 1; transform: translate(-50%, 0); }
        .sample { position: absolute; z-index: 1; left: 12px; top: 12px; padding: 4px 11px; border-radius: 999px; background: #fff3d6; color: #7a5200; font-size: 12px; font-weight: 700; }
        .card-body { flex: 1; display: flex; flex-direction: column; padding: 16px 18px 18px; }
        .card .kind { font-size: 12.5px; font-weight: 600; color: var(--muted); }
        .card h3 { font-size: 17px; font-weight: 800; margin: 3px 0 6px; line-height: 1.3; }
        .price { font-size: 22px; font-weight: 800; color: var(--tone, var(--secondary)); line-height: 1.2; margin-bottom: 14px; }
        .price.ask { font-size: 14.5px; font-weight: 700; }
        .buy { margin-top: auto; }
        /* colours follow the tea packs */
        .card, .qv { --tone: #04418C; --tint: #eaf1fa; }
        [data-tone="bop"]   { --tone: #14295c; --tint: #e7edf8; }
        [data-tone="bopf"]  { --tone: #0b5a56; --tint: #e2f3f0; }
        [data-tone="green"] { --tone: #1c6130; --tint: #e7f4e2; }
        [data-tone="chai"]  { --tone: #6b3a17; --tint: #f8ecdf; }
        .card { border-top: 4px solid var(--tone); }
        .packs { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; }
        .packs:empty, .rate-line[hidden] { display: none; }
        .pack { flex: 1 0 auto; min-height: 36px; padding: 6px 9px; border-radius: 10px; border: 1.5px solid rgba(15,31,51,.16); background: #fff; font-size: 13.5px; font-weight: 700; color: var(--ink); white-space: nowrap; transition: background .2s, color .2s; }
        .pack:hover { background: var(--tint); }
        .pack[aria-pressed="true"] { background: var(--tone); border-color: var(--tone); color: #fff; }
        .rate-line { display: flex; flex-wrap: wrap; align-items: center; gap: 2px 8px; margin-bottom: 12px; font-size: 13px; font-weight: 600; color: var(--muted); text-align: left; }
        .stars { --r: 0; font-family: Arial, sans-serif; font-size: 18px; line-height: 1; letter-spacing: 1px; background: linear-gradient(90deg, #e09a12 calc(var(--r) * 20%), #cfd6df calc(var(--r) * 20%)); -webkit-background-clip: text; background-clip: text; color: transparent; }
        button.rate-line:hover { color: var(--secondary); text-decoration: underline; }
        .add { width: 100%; min-height: 46px; display: flex; align-items: center; justify-content: center; gap: 9px; border-radius: 14px; background: var(--tone, var(--secondary)); color: #fff; font-size: 14.5px; font-weight: 700; transition: background .2s; }
        .add:hover { background: var(--deep); }
        .stepper { display: flex; align-items: center; justify-content: space-between; min-height: 46px; border-radius: 14px; border: 1.5px solid var(--primary); background: rgba(13,179,164,.07); overflow: hidden; }
        .stepper button { flex: 0 0 44px; height: 43px; color: var(--secondary); font-size: 14px; }
        .stepper button:hover { background: rgba(13,179,164,.16); }
        .stepper input { flex: 1; width: 100%; min-width: 0; border: 0; background: none; text-align: center; font: inherit; font-size: 16px; font-weight: 800; color: var(--ink); -moz-appearance: textfield; appearance: textfield; }
        .stepper input::-webkit-inner-spin-button, .stepper input::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
        .none { padding: 60px 20px 80px; text-align: center; }
        .none h3 { font-size: 22px; margin-bottom: 8px; }
        .none .btn { margin-top: 18px; }
        .soon { grid-column: 1 / -1; padding: 40px 24px; border-radius: 24px; border: 1.5px dashed rgba(4,65,140,.25); text-align: center; background: rgba(255,255,255,.6); }

        /* =========================================================
           HOW IT WORKS
           ========================================================= */
        .how { padding: 90px 0; background: #fff; }
        .how .section-head { margin-bottom: 44px; }
        .steps { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 22px; counter-reset: s; }
        .steps li { counter-increment: s; padding: 28px; border-radius: var(--r-lg); background: var(--bg); }
        .steps li::before { content: counter(s); display: grid; place-items: center; width: 42px; height: 42px; margin-bottom: 16px; border-radius: 50%; background: var(--secondary); color: #fff; font-weight: 800; }
        .steps strong { display: block; color: var(--ink); font-size: 18px; margin-bottom: 4px; }
        .cta-section { padding-top: 0; }

        /* =========================================================
           CART BUTTON, CART PANEL, QUICK VIEW
           ========================================================= */
        .cart-btn { order: 3; position: relative; flex: 0 0 46px; height: 46px; border-radius: 14px; display: grid; place-items: center; font-size: 18px; color: var(--secondary); background: rgba(13,179,164,.1); }
        .cart-btn:hover { background: rgba(13,179,164,.2); }
        .cart-count { position: absolute; right: -5px; top: -5px; min-width: 22px; height: 22px; padding: 0 6px; border-radius: 999px; display: grid; place-items: center; background: #c8372d; color: #fff; font-size: 12px; font-weight: 800; line-height: 1; border: 2px solid #fff; box-sizing: content-box; height: 18px; min-width: 10px; }
        .cart-count[hidden] { display: none; }
        .cart-btn.bump { animation: bump .45s ease; }
        @keyframes bump { 40% { transform: scale(1.22) rotate(-8deg); } }

        dialog { border: 0; color: var(--text); background: #fff; max-width: none; max-height: none; }
        dialog::backdrop { background: rgba(7,28,51,.55); animation: fadeIn .25s ease; }
        body.has-cursor dialog, body.has-cursor dialog * { cursor: auto; }
        body.has-cursor dialog a, body.has-cursor dialog button { cursor: pointer; }
        html.lock { overflow: hidden; }
        html.lock .wa-float { display: none; }
        @keyframes fadeIn { from { opacity: 0; } }
        .x { flex: 0 0 44px; height: 44px; border-radius: 12px; font-size: 19px; color: var(--deep); }
        .x:hover { background: var(--bg); }

        .cart { position: fixed; inset: 0 0 0 auto; width: min(460px, 100vw); height: 100vh; height: 100dvh; overflow: hidden; animation: slideIn .38s cubic-bezier(.22,1,.36,1); }
        .cart[open] { display: flex; flex-direction: column; }
        @keyframes slideIn { from { transform: translateX(100%); } }
        .cart-head { display: flex; align-items: center; gap: 8px; padding: 14px 14px 14px 22px; border-bottom: 1px solid var(--line); }
        .cart-head h2 { flex: 1; font-size: 21px; font-weight: 800; }
        .view { flex: 1; min-height: 0; display: flex; flex-direction: column; }
        .view[hidden] { display: none; }
        .scroll { flex: 1; min-height: 0; overflow-y: auto; overscroll-behavior: contain; padding: 18px 22px; }
        .cart-foot { padding: 16px 22px calc(18px + env(safe-area-inset-bottom)); border-top: 1px solid var(--line); background: #fff; }
        .cart-foot .btn { width: 100%; }
        .cart-foot .btn + .btn { margin-top: 10px; }
        .total { display: flex; justify-content: space-between; gap: 12px; font-weight: 700; color: var(--ink); }
        .note { font-size: 13.5px; line-height: 1.5; color: var(--muted); margin-bottom: 14px; }
        .line { display: grid; grid-template-columns: 76px minmax(0, 1fr) auto; gap: 4px 14px; padding: 14px 0; border-bottom: 1px solid var(--line); }
        .line .pic { grid-row: span 2; width: 76px; border-radius: 16px; }
        .line .pic > i { font-size: 26px; }
        .line h3 { font-size: 15px; font-weight: 700; line-height: 1.3; }
        .line p { font-size: 13px; color: var(--muted); }
        .line .stepper { width: 138px; min-height: 40px; }
        .line .stepper button { flex-basis: 40px; height: 38px; }
        .bin { width: 40px; height: 40px; margin-top: -6px; border-radius: 10px; color: var(--muted); }
        .bin:hover { background: #fdeceb; color: #b42318; }
        .empty { padding: 60px 10px; text-align: center; }
        .empty i { font-size: 44px; color: var(--primary); margin-bottom: 16px; }
        .empty h3 { font-size: 19px; margin-bottom: 6px; }
        .empty .btn { margin-top: 20px; }

        .field { margin-bottom: 15px; }
        .field label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 700; color: var(--ink); }
        .field label span { font-weight: 500; color: var(--muted); }
        .field input, .field textarea, .field select { width: 100%; padding: 12px 14px; border: 1.5px solid rgba(15,31,51,.18); border-radius: 12px; font: inherit; font-size: 16px; color: var(--ink); background: #fff; }
        .field textarea { min-height: 92px; resize: vertical; }
        .field input:focus, .field textarea:focus, .field select:focus { outline: 3px solid rgba(13,179,164,.25); outline-offset: 0; border-color: var(--primary); }
        .field [aria-invalid="true"] { border-color: #b42318; }
        .err { display: block; margin-top: 5px; font-size: 13.5px; font-weight: 600; color: #b42318; }
        .form-err { margin-bottom: 14px; padding: 12px 14px; border-radius: 12px; background: #fdeceb; color: #8f1d14; font-size: 14.5px; font-weight: 600; }
        .err:empty, .form-err:empty { display: none; }
        .hp { position: absolute; left: -9999px; }
        .summary { margin-bottom: 18px; padding: 14px 16px; border-radius: 14px; background: var(--bg); font-size: 14px; }
        .summary li { display: flex; justify-content: space-between; gap: 12px; padding: 2px 0; }
        .custom-tea-request { margin: 0 0 20px; padding: 15px; border: 1px solid rgba(13,179,164,.28); border-radius: 16px; background: linear-gradient(135deg,#f0fbf8,#f7fbff); }
        .custom-tea-toggle { display:flex; align-items:center; gap:10px; color:var(--ink); font-weight:800; cursor:pointer; }
        .custom-tea-toggle input { width:18px; height:18px; accent-color:var(--primary); }
        .custom-tea-hint { margin:6px 0 12px 28px; color:var(--muted); font-size:13px; }
        .custom-tea-fields { display:grid; grid-template-columns:1fr; gap:0 12px; }
        .custom-tea-fields[hidden] { display:none; }
        .custom-tea-row { display:grid; grid-template-columns:1.4fr 1fr; gap:12px; }
        .custom-tea-error { margin:0; color:#b42318; font-size:13px; font-weight:650; }
        .tracking-link-wrap { margin:0 0 22px; font-size:14px; }
        .tracking-link-wrap a { color:var(--primary-600); font-weight:800; text-decoration:underline; }
        @media(max-width:560px){.custom-tea-request{padding:12px}.custom-tea-row{gap:8px}}
        .btn-wa { background: #0f7a3d; color: #fff; }
        .btn-wa:hover { background: #0b6231; }
        .btn[disabled] { opacity: .6; cursor: progress; }
        .done-view { text-align: center; padding-top: 50px !important; }
        .done-view > i { font-size: 62px; color: var(--primary); margin-bottom: 18px; animation: popIn .6s cubic-bezier(.34,1.56,.64,1); }
        .done-view h3 { font-size: 24px; margin-bottom: 10px; }
        .done-view .ref { display: inline-block; margin: 18px 0 24px; padding: 10px 20px; border-radius: 12px; background: var(--bg); font-weight: 800; color: var(--ink); }
        @keyframes popIn { from { transform: scale(0) rotate(-90deg); } }

        .qv { position: fixed; inset: 0; margin: auto; width: min(1000px, calc(100vw - 32px)); height: fit-content; max-height: calc(100dvh - 32px); overflow-y: auto; border-radius: 28px; animation: zoomIn .35s cubic-bezier(.22,1,.36,1); }
        @keyframes zoomIn { from { opacity: 0; transform: scale(.9); } }
        .qv-in { display: grid; grid-template-columns: 1.1fr 1fr; align-items: center; }
        .qv .x { position: absolute; right: 12px; top: 12px; z-index: 2; width: 44px; background: rgba(255,255,255,.9); }
        .qv-body { display: flex; flex-direction: column; padding: 56px 34px 34px; }
        .qv-body h2 { font-size: 28px; font-weight: 800; margin: 6px 0 8px; }
        .qv-body p { margin-bottom: 14px; }
        .points { margin-bottom: 18px; }
        .points li { display: flex; align-items: center; gap: 10px; padding: 3px 0; font-size: 15px; font-weight: 600; color: var(--ink); }
        .points i { flex: 0 0 24px; height: 24px; display: grid; place-items: center; border-radius: 50%; background: var(--tone); color: #fff; font-size: 11px; }
        .qv .pack { flex: 0 0 auto; padding: 8px 16px; min-height: 42px; }
        .qv .price { font-size: 28px; }
        .qv .price.ask { font-size: 17px; }
        .rate-box { margin-top: 22px; padding-top: 18px; border-top: 1px solid var(--line); font-size: 14px; }
        .rate-box[hidden] { display: none; }
        .rate-box strong { display: block; color: var(--ink); }
        .rate-stars { display: flex; margin: 4px 0 2px -8px; }
        .rate-stars button { width: 44px; height: 44px; font-size: 23px; color: #cfd6df; transition: color .15s, transform .15s; }
        .rate-stars button.on { color: #e09a12; }
        .rate-stars button:hover { transform: scale(1.15); }
        .qv-body .code { font-size: 13.5px; color: var(--muted); }

        .toast { position: fixed; left: 50%; bottom: 26px; z-index: 9999; display: flex; align-items: center; gap: 14px; padding: 12px 14px 12px 20px; border-radius: 16px; background: var(--deep); color: #fff; font-size: 14.5px; font-weight: 600; box-shadow: var(--shadow-lg); transform: translate(-50%, 90px); opacity: 0; visibility: hidden; transition: .35s cubic-bezier(.22,1,.36,1); max-width: calc(100vw - 32px); }
        .toast.show { transform: translate(-50%, 0); opacity: 1; visibility: visible; }
        .toast button { padding: 8px 14px; border-radius: 10px; background: var(--accent); color: var(--deep); font-weight: 800; white-space: nowrap; }

        /* =========================================================
           RESPONSIVE
           ========================================================= */
        @media (max-width: 1140px) and (min-width: 993px) { .nav > li > a, .nav > li > button { padding: 10px 9px; } .site-header .container { gap: 12px; } }
        @media (max-width: 1100px) { .grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } .cat-tile { flex-direction: column; align-items: flex-start; } }
        @media (max-width: 992px) {
            .cart-btn { order: 0; margin-left: auto; }
            .site-header .menu-toggle { margin-left: 6px; }
            .shop-bar { top: 70px; flex-wrap: wrap; }
            .tabs { flex: 1 0 100%; }
            .search { flex: 1; }
        }
        @media (max-width: 768px) {
            .page-hero .container { padding-bottom: 100px; }
            .cats { grid-template-columns: 1fr; gap: 12px; }
            .cat-tile { flex-direction: row; align-items: center; padding: 12px; gap: 14px; border-radius: 20px; }
            .cat-pic { flex-basis: 76px; width: 76px; height: 76px; border-radius: 16px; font-size: 26px; }
            .cat-tile small { margin-top: 4px; }
            .cats { margin-bottom: 28px; }
            .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
            .card { border-radius: 18px; }
            .card-body { padding: 12px; }
            .card h3 { font-size: 15px; }
            .card .price { font-size: 19px; margin-bottom: 10px; }
            .card .price.ask { font-size: 13.5px; }
            .card .pack { padding: 5px 6px; font-size: 12.5px; }
            .stars { font-size: 16px; }
            .quick { display: none; }
            .sample { left: 8px; top: 8px; }
            .group { padding-bottom: 30px; }
            .steps { grid-template-columns: 1fr; gap: 12px; }
            .how { padding: 64px 0; }
            .qv-in { grid-template-columns: 1fr; }
            .qv-body { padding: 22px; }
            .toast { bottom: 90px; width: max-content; }
        }
        @media (max-width: 360px) { .add { font-size: 13.5px; gap: 6px; } .stepper button { flex-basis: 38px; } }
        @media (min-width: 993px) { .site-header nav { margin-left: auto; } }
        /* short phones: the whole form scrolls, so the buttons do not cover the fields */
        @media (max-height: 700px) { #viewForm:not([hidden]) { display: block; overflow-y: auto; } #viewForm .scroll { overflow: visible; } }
        @media (max-width: 992px) {
            .page-hero-bg { background-size: cover; background-position: 58% 50%; }
            .page-hero::after { background: linear-gradient(100deg, rgba(7,28,51,.9) 0%, rgba(7,28,51,.72) 60%, rgba(7,28,51,.45) 100%); }
        }

        /* phone lines */
        .line-tel { display: inline-flex; align-items: center; gap: 9px; font-size: 14.5px; font-weight: 700; color: var(--secondary); }
        .line-tel:hover { text-decoration: underline; }
        .group-head .line-tel { margin-left: auto; padding: 10px 16px; border-radius: 999px; background: #fff; border: 1px solid var(--line); white-space: nowrap; }
        .group-head .line-tel i { flex: none; width: auto; height: auto; display: inline; background: none; color: var(--primary); font-size: 13px; }
        .qv .line-tel { margin-top: 16px; }
        .wa-note { margin: 12px 0 0; }
        .wa-note[hidden], .btn[hidden] { display: none; }
        .wa-btns { display: flex; gap: 10px; margin-top: 10px; }
        .wa-btns .btn { flex: 1; min-width: 0; padding-left: 12px; padding-right: 12px; }
        .cart-foot .wa-btns .btn + .btn { margin-top: 0; }
        @media (max-width: 560px) { .group-head { flex-wrap: wrap; gap: 12px; } .group-head h2 { flex: 1; } .group-head .line-tel { margin-left: 0; } }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
            .reveal, .reveal *, .hero-fade, .page-hero h1 .hl > span { opacity: 1 !important; transform: none !important; clip-path: none !important; filter: none !important; }
        }
        .nav > li > button.active { color: var(--secondary); background: rgba(13,179,164,.09); }
        .dropdown a[aria-current="page"] { background: var(--bg); }
        .dropdown a[aria-current="page"] strong { color: var(--secondary); }
        .footer-bottom .credit { width: 100%; font-size: 12px; color: rgba(255,255,255,.4); }
        .footer-bottom .credit a { color: rgba(255,255,255,.55); }
    </style>
</head>
<body>

<a class="skip-link" href="#main">Skip to content</a>

<!-- ============ PRELOADER ============ -->
<div class="preloader" id="preloader" aria-hidden="true">
    <div class="loader-logo"></div>
    <div class="loader-text">Loading AlexBC...</div>
</div>

<!-- Cursor -->
<div class="c-dot" id="cDot" aria-hidden="true"></div>
<div class="c-ring" id="cRing" aria-hidden="true"><span>View ↗</span></div>
<div id="scroll-progress" aria-hidden="true"></div>

<!-- ============ TOP BAR ============ -->
<div class="top-bar">
    <div class="container">
        <div class="info">
            <a href="mailto:<?= e($site['email']) ?>"><i class="fa-solid fa-envelope"></i> <?= e($site['email']) ?></a>
            <?php foreach ($lines as $l): ?><a href="tel:<?= e($l['raw']) ?>"><i class="fa-solid fa-phone"></i> <?= e($l['label']) ?>: <?= e($l['phone']) ?></a><?php endforeach; ?>
            <span class="loc"><i class="fa-solid fa-location-dot"></i> <?= e($site['city']) ?></span>
        </div>
        <div class="social" aria-label="Social media">
            <?php foreach ($site['social'] as $icon => $link): ?>
                <a href="<?= e($link) ?>" aria-label="<?= e(ucfirst(explode('-', $icon)[0])) ?>" target="_blank" rel="noopener"><i class="fa-brands fa-<?= e($icon) ?>"></i></a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ============ HEADER ============ -->
<header class="site-header" id="siteHeader">
    <div class="container">
        <a href="index.php" class="brand" aria-label="AlexBC home">
            <img src="<?= e($site['logo']) ?>" alt="ABC Logo" width="44" height="44">
            <div>Alex<b>BC</b></div>
        </a>

        <button type="button" class="cart-btn" id="cartBtn" aria-label="Open cart"><i class="fa-solid fa-cart-shopping"></i><span class="cart-count" id="cartCount" hidden>0</span></button>

        <button class="menu-toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false" aria-controls="mainNav">
            <i class="fa-solid fa-bars"></i>
        </button>

        <nav aria-label="Main">
            <ul class="nav" id="mainNav">
                <li><a href="index.php">Home</a></li>
                <li class="has-dropdown">
                    <button type="button" class="dropdown-toggle" aria-expanded="false" aria-haspopup="true">Consultancy <i class="fa-solid fa-chevron-down chev"></i></button>
                    <div class="dropdown">
                        <a href="business-finance-consultancy-&amp;-solutions.php">
                            <div class="ico"><i class="fa-solid fa-chart-line"></i></div>
                            <div><strong>Business Finance Consultancy &amp; Solutions</strong></div>
                        </a>
                        <a href="administrative-&amp;-operational-consultancy-&amp;-solutions.php">
                            <div class="ico"><i class="fa-solid fa-gears"></i></div>
                            <div><strong>Administrative &amp; Operational Consultancy &amp; Solutions</strong></div>
                        </a>
                        <a href="educational-consultancy-&amp;-solutions.php">
                            <div class="ico"><i class="fa-solid fa-graduation-cap"></i></div>
                            <div><strong>Educational Consultancy &amp; Solutions</strong></div>
                        </a>
                    </div>
                </li>
                <li><a href="commodities.php" class="active" aria-current="page">Commodities</a></li>
                <li><a href="our-team.php">Our Team</a></li>
                <li><a href="our-clients.php">Clients</a></li>
                <li><a href="track-order.php">Track Orders</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="contact.php" class="btn btn-primary nav-cta">Get started <i class="fa-solid fa-arrow-right"></i></a></li>
            </ul>
        </nav>
    </div>
</header>

<!-- ============ TICKER ============ -->
<div class="ticker" aria-label="Alex Business Consultancy highlights">
    <div class="ticker-track">
        <?php
        $ticker = [
            ['fa-chart-line', 'We Empower Startups: From Concept to Reality'],
            ['fa-gears', 'We Support Optimizing Business Operations'],
            ['fa-rocket', 'We Add Value with Strategic Growth Solutions'],
            ['fa-briefcase', 'Customized Consultancy for Business Transformation'],
        ];
        for ($i = 0; $i < 2; $i++):
            foreach ($ticker as $t): ?>
                <div class="ticker-item"<?= $i ? ' aria-hidden="true"' : '' ?>><i class="fa-solid <?= $t[0] ?>"></i> <?= e($t[1]) ?></div>
        <?php endforeach; endfor; ?>
    </div>
</div>

<main id="main">

<!-- ============ PAGE HERO ============ -->
<section class="page-hero" id="home">
    <div class="page-hero-bg" aria-hidden="true"></div>
    <div class="container">
        <div>
            <nav class="breadcrumb hero-fade d0" aria-label="Breadcrumb">
                <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
                <span class="sep"><i class="fa-solid fa-chevron-right"></i></span>
                <span class="current" aria-current="page">Commodities</span>
            </nav>
            <h1><span class="hl"><span>Ceylon tea, cakes</span></span><span class="hl"><span><em>&amp; thoughtful gifts</em></span></span></h1>
            <p class="page-hero-text hero-fade d1">Add what you like to your cart and send us an inquiry. We will confirm availability and delivery with you. No online payment is needed.</p>
            <div class="hero-actions hero-fade d2">
                <a href="#shop" class="btn btn-primary">Browse Products <i class="fa-solid fa-arrow-down"></i></a>
                <a href="#how" class="btn btn-ghost">How It Works</a>
            </div>
        </div>
    </div>
</section>

<section class="shop" id="shop">
    <div class="container">

        <!-- ============ CATEGORIES ============ -->
        <div class="cats">
            <?php foreach ($categories as $key => $c): ?>
            <button type="button" class="cat-tile reveal" data-go="<?= e($key) ?>">
                <div class="cat-pic"><i class="fa-solid <?= e($c['icon']) ?>"></i><?php if ($c['img']): ?><img src="<?= e($c['img']) ?>" alt="" width="92" height="92"><?php endif; ?></div>
                <div>
                    <strong><?= e($c['name']) ?></strong>
                    <span><?= e($c['text']) ?></span>
                    <small>Shop now <i class="fa-solid fa-arrow-right"></i></small>
                </div>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- ============ SEARCH & FILTERS ============ -->
        <div class="shop-bar" id="shopBar">
            <div class="tabs" role="group" aria-label="Product categories">
                <button type="button" class="tab" data-cat="all" aria-pressed="true">All <small><?= count($products) ?></small></button>
                <?php foreach ($categories as $key => $c): ?>
                <button type="button" class="tab" data-cat="<?= e($key) ?>" aria-pressed="false"><i class="fa-solid <?= e($c['icon']) ?>"></i> <?= e($c['name']) ?> <small><?= $counts[$key] ?? 0 ?></small></button>
                <?php endforeach; ?>
            </div>
            <div class="search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <label class="sr-only" for="q">Search products</label>
                <input type="search" id="q" placeholder="Search products" autocomplete="off">
            </div>
        </div>
        <div class="types" id="types" role="group" aria-label="Product type"></div>
        <p class="sr-only" id="found" aria-live="polite"></p>

        <!-- ============ PRODUCTS ============ -->
        <?php foreach ($categories as $key => $c): ?>
        <div class="group group-<?= e($key) ?>" data-group="<?= e($key) ?>">
            <div class="group-head reveal"><i class="fa-solid <?= e($c['icon']) ?>"></i><h2><?= e($c['name']) ?></h2><a class="line-tel" href="tel:<?= e($lines[$c['line']]['raw']) ?>"><i class="fa-solid fa-phone"></i><span><?= e($lines[$c['line']]['phone']) ?></span></a></div>
            <div class="grid">
                <?php foreach ($products as $p): if ($p['cat'] !== $key) continue; ?>
                <article class="card reveal" data-id="<?= e($p['id']) ?>" data-type="<?= e($p['type']) ?>" data-tone="<?= e(strtolower($p['type'])) ?>">
                    <?php if (!empty($p['sample'])): ?><span class="sample">Sample</span><?php endif; ?>
                    <button type="button" class="pic" data-view="<?= e($p['id']) ?>" aria-label="View <?= e($p['name']) ?>">
                        <i class="fa-solid <?= e($p['icon']) ?>"></i>
                        <?php if ($p['img']): ?><img src="<?= e($p['img']) ?>" alt="<?= e($p['name']) ?>" loading="lazy" width="600" height="600"><?php endif; ?>
                        <span class="quick">Quick view</span>
                    </button>
                    <div class="card-body">
                        <div class="kind"><?= e($p['full'] ?: $p['type']) ?></div>
                        <h3><?= e($p['name']) ?></h3>
                        <?php if (!$p['sample']): ?><button type="button" class="rate-line" data-rating="<?= e($p['id']) ?>" data-view="<?= e($p['id']) ?>"></button><?php endif; ?>
                        <div class="packs" data-packs="<?= e($p['id']) ?>"></div>
                        <div class="price" data-price="<?= e($p['id']) ?>"><?= e(priceText(reset($p['packs']))) ?></div>
                        <div class="buy" data-buy="<?= e($p['id']) ?>"></div>
                    </div>
                </article>
                <?php endforeach; ?>
                <?php if (empty($counts[$key])): ?>
                <div class="soon"><h3>New items are on the way</h3><p>Looking for something now? <a href="contact.php" style="color:var(--secondary);font-weight:700;text-decoration:underline">Tell us what you need</a>.</p></div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
        <div class="none" id="none" hidden>
            <h3>No products found</h3>
            <p>Try another word, or look through all products.</p>
            <button type="button" class="btn btn-outline" id="resetFilters">Show All Products</button>
        </div>
    </div>
</section>

<!-- ============ HOW IT WORKS ============ -->
<section class="how" id="how">
    <div class="container">
        <div class="section-head reveal"><h2>How to <em>order</em></h2></div>
        <ol class="steps" style="list-style:none">
            <li class="reveal"><strong>Fill your cart</strong>Choose your products, pick a pack size and set the quantity.</li>
            <li class="reveal"><strong>Send your inquiry</strong>Add your name and phone number, then send it by email or WhatsApp.</li>
            <li class="reveal"><strong>We confirm with you</strong>We contact you to confirm the total, availability and delivery.</li>
        </ol>
    </div>
</section>

<!-- ============ CALL TO ACTION ============ -->
<section class="cta-section" id="get-started">
    <div class="container cta-reveal reveal">
        <div class="page-cta">
            <div>
                <h2>Need a bulk or custom order?</h2>
                <p>Talk to us about quantities, packaging and gift sets.</p>
            </div>
            <div class="cta-actions">
                <?php foreach ($lines as $n => $l): ?>
                <a href="tel:<?= e($l['raw']) ?>" class="btn <?= $n === 'tea' ? 'btn-light' : 'btn-ghost' ?>"><i class="fa-solid fa-phone"></i> <?= e($l['label']) ?>: <?= e($l['phone']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

</main>

<!-- ============ FOOTER ============ -->
<footer class="footer" id="contact">
    <div class="container">
        <div class="footer-grid">
            <div>
                <a href="index.php" class="brand">
                    <img src="<?= e($site['logo']) ?>" alt="ABC Logo" width="40" height="40">
                    <div>Alex<b>BC</b></div>
                </a>
                <p class="footer-about"><?= e($site['name']) ?> provides integrated business finance consulting, strategy, operations, digital transformation, and sustainability solutions.</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="our-team.php">Our Team</a></li>
                    <li><a href="index.php#comp-offer">Services</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4>Our Services</h4>
                <ul>
                    <li><a href="business-finance-consultancy-&amp;-solutions.php">Consultancy</a></li>
                    <li><a href="commodities.php">Commodities</a></li>
                    <li><a href="#">Cultivations</a></li>
                    <li><a href="#">Cafe</a></li>
                    <li><a href="educational-consultancy-&amp;-solutions.php">Campus</a></li>
                    <li><a href="#">Computers</a></li>
                </ul>
            </div>
            <div>
                <h4>Contact Info</h4>
                <ul class="footer-contact">
                    <li><i class="fa-solid fa-location-dot"></i> <?= e($site['city']) ?></li>
                    <?php foreach ($lines as $l): ?><li><i class="fa-solid fa-phone"></i> <a href="tel:<?= e($l['raw']) ?>"><?= e($l['label']) ?>: <?= e($l['phone']) ?></a></li><?php endforeach; ?>
                    <li><i class="fa-solid fa-envelope"></i> <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></li>
                    <li><i class="fa-solid fa-globe"></i> <a href="<?= e($site['url']) ?>">www.alexbc.lk</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© <?= $year ?> <?= e($site['name']) ?>. All Rights Reserved.</span>
            <div class="social">
                <?php foreach ($site['social'] as $icon => $link): ?>
                    <a href="<?= e($link) ?>" aria-label="<?= e(ucfirst(explode('-', $icon)[0])) ?>" target="_blank" rel="noopener"><i class="fa-brands fa-<?= e($icon) ?>"></i></a>
                <?php endforeach; ?>
            </div>
            <span class="credit">Photography from <a href="https://unsplash.com" target="_blank" rel="noopener">Unsplash</a> and <a href="https://www.pexels.com" target="_blank" rel="noopener">Pexels</a> photographers.</span>
        </div>
    </div>
</footer>

<!-- ============ WHATSAPP & BACK TO TOP ============ -->
<a class="wa-float" href="https://wa.me/<?= e($site['wa']) ?>?text=<?= $waText ?>" target="_blank" rel="noopener" aria-label="Chat with Alex Business Consultancy on WhatsApp">
    <i class="fa-brands fa-whatsapp"></i><span class="label">Chat with Us</span>
</a>
<button class="to-top" id="toTop" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></button>

<!-- ============ CART PANEL ============ -->
<dialog class="cart" id="cart" aria-labelledby="cartTitle">
    <div class="cart-head">
        <button type="button" class="x" id="cartBack" aria-label="Back to cart" hidden><i class="fa-solid fa-arrow-left"></i></button>
        <h2 id="cartTitle" tabindex="-1">Your cart</h2>
        <button type="button" class="x" data-close aria-label="Close cart"><i class="fa-solid fa-xmark"></i></button>
    </div>

    <div class="view" id="viewCart">
        <div class="scroll" id="cartLines"></div>
        <div class="cart-foot" id="cartFoot">
            <div class="total" id="cartTotal"></div>
            <p class="note">No payment now. We will confirm the total and delivery with you.</p>
            <button type="button" class="btn btn-primary" id="toForm">Continue to Inquiry <i class="fa-solid fa-arrow-right"></i></button>
        </div>
        <div class="cart-foot custom-tea-start"><p class="note">Need a custom tea weight or pack size?</p><button type="button" class="btn btn-outline" id="customTeaStart">Build a custom tea order <i class="fa-solid fa-leaf"></i></button></div>
    </div>

    <form class="view" id="viewForm" method="post" novalidate hidden>
        <div class="scroll">
            <ul class="summary" id="formSummary"></ul>
            <section class="custom-tea-request" aria-labelledby="customTeaHeading">
                <label class="custom-tea-toggle"><input type="hidden" name="custom_tea" value="0"><input id="customTeaEnabled" type="checkbox" name="custom_tea" value="1"> <span id="customTeaHeading">Add a custom tea order</span></label>
                <p class="custom-tea-hint">Choose your tea, weight and packing. We will confirm the price by email.</p>
                <div class="custom-tea-fields" id="customTeaFields" hidden>
                    <div class="field"><label for="customTeaProduct">Tea product</label><select id="customTeaProduct" name="custom_tea_sku"><option value="">Choose a Ceylon tea</option><?php foreach($products as $product)if($product['cat']==='tea'&&!$product['sample']): ?><option value="<?=e($product['id'])?>"><?=e(trim(($product['full']?:'').' '.$product['name']))?></option><?php endif ?></select></div>
                    <div class="custom-tea-row"><div class="field"><label for="customTeaWeight">Custom weight per pack</label><input id="customTeaWeight" type="number" name="custom_tea_weight" min="1" max="1000000" step="any" placeholder="e.g. 500"></div><div class="field"><label for="customTeaUnit">Weight unit</label><select id="customTeaUnit" name="custom_tea_unit"><option value="g">Grams</option><option value="kg">Kilograms</option></select></div></div>
                    <div class="field"><label for="customTeaPack">Packing</label><select id="customTeaPack" name="custom_tea_pack"><option value="packet">Loose tea packet</option><option value="tea_bags">Tea bags</option></select></div>
                    <div class="field" id="customTeaBagCountWrap" hidden><label for="customTeaBagCount">Tea bags per pack</label><input id="customTeaBagCount" type="number" name="custom_tea_bag_count" min="1" max="10000" step="1" placeholder="e.g. 50"></div>
                    <div class="field"><label for="customTeaPackCount">Number of packs</label><input id="customTeaPackCount" type="number" name="custom_tea_pack_count" min="1" max="9999" step="1" value="1"></div>
                </div>
                <p class="custom-tea-error" id="customTeaError" role="alert"></p>
            </section>
            <div class="field"><label for="fName">Full name</label><input id="fName" name="name" maxlength="80" autocomplete="name" aria-describedby="eName"><span class="err" id="eName" data-err="name"></span></div>
            <div class="field"><label for="fPhone">Phone or WhatsApp number</label><input id="fPhone" name="phone" type="tel" maxlength="30" autocomplete="tel" aria-describedby="ePhone"><span class="err" id="ePhone" data-err="phone"></span></div>
            <div class="field"><label for="fEmail">Email</label><input id="fEmail" name="email" type="email" maxlength="190" autocomplete="email" required aria-describedby="eEmail"><span class="err" id="eEmail" data-err="email"></span></div>
            <div class="field"><label for="fPlace">Company or city <span>(optional)</span></label><input id="fPlace" name="place" maxlength="120"></div>
            <div class="field"><label for="fMsg">Message <span>(optional)</span></label><textarea id="fMsg" name="message" maxlength="1500" placeholder="Delivery address, date or special requests"></textarea></div>
            <div class="hp" aria-hidden="true"><label>Leave this empty <input name="website" tabindex="-1" autocomplete="off"></label></div>
        </div>
        <div class="cart-foot">
            <div class="form-err" id="formErr" role="alert"></div>
            <button type="submit" class="btn btn-primary" id="send">Send Inquiry <i class="fa-solid fa-paper-plane"></i></button>
            <p class="note wa-note" id="waNote" hidden>WhatsApp inquiries are also recorded. We will email your order details and tracking link.</p>
            <div class="wa-btns">
                <button type="button" class="btn btn-wa" data-wa="tea"><i class="fa-brands fa-whatsapp"></i> <span></span></button>
                <button type="button" class="btn btn-wa" data-wa="main"><i class="fa-brands fa-whatsapp"></i> <span></span></button>
            </div>
        </div>
    </form>

    <div class="view" id="viewDone" hidden>
        <div class="scroll done-view">
            <i class="fa-solid fa-circle-check"></i>
            <h3>Inquiry sent</h3>
            <p id="doneMessage">We will confirm your price, availability and delivery by email.</p>
            <div class="ref">Reference: <span id="doneRef"></span></div><p class="tracking-link-wrap">Track your order: <a id="doneTracking" href="#" target="_blank" rel="noopener">Open tracking link</a></p>
            <button type="button" class="btn btn-primary" data-close>Continue Shopping</button>
        </div>
    </div>
</dialog>

<!-- ============ QUICK VIEW ============ -->
<dialog class="qv" id="qv" aria-labelledby="qvName">
    <button type="button" class="x" data-close aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    <div class="qv-in">
        <div class="pic" id="qvPic"></div>
        <div class="qv-body">
            <div class="code" id="qvKind"></div>
            <h2 id="qvName"></h2>
            <div class="rate-line" id="qvRating"></div>
            <p id="qvText"></p>
            <ul class="points" id="qvPoints"></ul>
            <div class="packs" id="qvPacks"></div>
            <div class="price" id="qvPrice"></div>
            <div class="buy" id="qvBuy"></div>
            <a class="line-tel" id="qvTel"><i class="fa-solid fa-phone"></i><span></span></a>
            <div class="rate-box" id="rateBox">
                <strong id="rateTitle">Have you tried it? Rate this product</strong>
                <div class="rate-stars" id="rateStars" role="group" aria-labelledby="rateTitle">
                    <?php for ($i = 1; $i <= 5; $i++): ?><button type="button" data-star="<?= $i ?>" aria-label="<?= $i ?> <?= $i === 1 ? 'star' : 'stars' ?>"><i class="fa-solid fa-star"></i></button><?php endfor; ?>
                </div>
                <span id="rateMsg" role="status"></span>
            </div>
        </div>
    </div>
</dialog>

<div class="toast" id="toast" role="status"><span id="toastText"></span><button type="button" id="toastCart">View Cart</button></div>

<script type="application/json" id="shopData"><?= $shopJson ?></script>
<script>
(function () {
    'use strict';
    var $ = function (s, r) { return (r || document).querySelector(s); };
    var $$ = function (s, r) { return [].slice.call((r || document).querySelectorAll(s)); };
    var clamp = function (v, a, b) { return Math.min(b, Math.max(a, v)); };
    var reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
    var finePointer = matchMedia('(pointer: fine)').matches;
    var body = document.body;

    /* ---------- Preloader, then the banner animates in ---------- */
    var pre = $('#preloader'), started = false;
    function begin() {
        if (started) return; started = true;
        pre.classList.add('hidden');
        body.classList.add('ready');
        sched();
        setTimeout(startReveal, reduceMotion ? 0 : 1300);
    }
    addEventListener('load', function () { setTimeout(begin, 300); });
    setTimeout(begin, 2500);

    /* ---------- Custom cursor ---------- */
    var ring = $('#cRing');
    if (finePointer && !reduceMotion) {
        var dot = $('#cDot'), mx = -100, my = -100, rx = -100, ry = -100;
        body.classList.add('has-cursor');
        addEventListener('mousemove', function (e) { mx = e.clientX; my = e.clientY; dot.style.left = mx + 'px'; dot.style.top = my + 'px'; }, { passive: true });
        (function follow() { rx += (mx - rx) * .18; ry += (my - ry) * .18; ring.style.left = rx + 'px'; ring.style.top = ry + 'px'; requestAnimationFrame(follow); })();
        document.addEventListener('mouseleave', function () { body.classList.remove('has-cursor'); });
        document.addEventListener('mouseenter', function () { body.classList.add('has-cursor'); });
    }

    /* ---------- Mobile nav & dropdown ---------- */
    var nav = $('#mainNav'), toggle = $('#menuToggle');
    function measureMenu() { body.style.setProperty('--menu-top', Math.round($('#siteHeader').getBoundingClientRect().bottom) + 'px'); }
    function setNav(open) {
        if (open) measureMenu();
        document.documentElement.classList.toggle('nav-lock', open);
        nav.classList.toggle('open', open);
        body.classList.toggle('nav-open', open);
        toggle.setAttribute('aria-expanded', open);
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        toggle.innerHTML = open ? '<i class="fa-solid fa-xmark"></i>' : '<i class="fa-solid fa-bars"></i>';
    }
    function closeDropdowns() {
        $$('.has-dropdown.open').forEach(function (d) { d.classList.remove('open'); $('.dropdown-toggle', d).setAttribute('aria-expanded', 'false'); });
    }
    toggle.addEventListener('click', function () { setNav(!nav.classList.contains('open')); });
    $$('a', nav).forEach(function (a) { a.addEventListener('click', function () { setNav(false); }); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { setNav(false); closeDropdowns(); } });
    $$('.dropdown-toggle').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var li = btn.parentElement, open = !li.classList.contains('open');
            closeDropdowns(); li.classList.toggle('open', open); btn.setAttribute('aria-expanded', open);
        });
    });
    document.addEventListener('click', function (e) { if (!e.target.closest('.has-dropdown')) closeDropdowns(); });

    /* ---------- In-page links & back to top ---------- */
    $$('a[href^="#"]').forEach(function (a) {
        a.addEventListener('click', function (e) {
            var id = a.getAttribute('href'); if (id.length < 2) return;
            var el = $(id); if (!el) return;
            e.preventDefault();
                        scrollTo({ top: Math.max(0, el.getBoundingClientRect().top + scrollY - 70), behavior: reduceMotion ? 'auto' : 'smooth' });
        });
    });
    $('#toTop').addEventListener('click', function () { scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }); });

    /* ---------- Section loading: each section has its own animation (see CSS) ---------- */
    $$('.footer-grid > div, .footer-bottom').forEach(function (el) { el.classList.add('reveal'); });
    function show(el, delay) {
        el.style.setProperty('--d', delay.toFixed(2) + 's');
        el.classList.add('is-visible');
        setTimeout(function () { el.classList.add('done'); }, (delay + 2.1) * 1000);
    }
    var io = new IntersectionObserver(function (entries) {
        var batch = entries.filter(function (en) { return en.isIntersecting; });
        batch.sort(function (a, b) { return a.boundingClientRect.top - b.boundingClientRect.top || a.boundingClientRect.left - b.boundingClientRect.left; });
        batch.forEach(function (en, k) { show(en.target, k * 0.1); io.unobserve(en.target); });
    }, { threshold: .08 });
    function startReveal() {
        $$('.reveal').forEach(function (el) { if (reduceMotion) el.classList.add('is-visible', 'done'); else io.observe(el); });
    }

    /* ---------- Progress bar, header and back to top ---------- */
    var header = $('#siteHeader'), progress = $('#scroll-progress'), toTop = $('#toTop'), queued = false;
    function frame() {
        queued = false;
        var y = scrollY, max = document.documentElement.scrollHeight - innerHeight;
        progress.style.transform = 'scaleX(' + (max > 0 ? y / max : 0) + ')';
        header.classList.toggle('scrolled', y > 20);
        toTop.classList.toggle('show', y > 700);
    }
    function sched() { if (!queued) { queued = true; requestAnimationFrame(frame); } }
    addEventListener('scroll', sched, { passive: true });
    addEventListener('resize', function () { sched(); if (innerWidth > 992) setNav(false); else if (nav.classList.contains('open')) measureMenu(); });
    frame();

    /* =====================================================================
       SHOP
       ===================================================================== */
    var SHOP = JSON.parse($('#shopData').textContent), byId = {};
    SHOP.products.forEach(function (p) { byId[p.id] = p; });
    function el(tag, cls, text) { var n = document.createElement(tag); if (cls) n.className = cls; if (text != null) n.textContent = text; return n; }
    function icon(name) { return el('i', 'fa-solid ' + name); }
    function money(n) { return 'Rs ' + n.toLocaleString('en-US', { minimumFractionDigits: n % 1 ? 2 : 0, maximumFractionDigits: 2 }); }
    function priceText(n) { return n === null ? 'Price on request' : money(n); }
    var chosen = {};                                                    // pack size picked for each product
    SHOP.products.forEach(function (p) { chosen[p.id] = p.packs[0].size; });
    function packOf(id, size) { return byId[id].packs.filter(function (k) { return k.size === size; })[0]; }
    function priceOf(l) { return packOf(l.id, l.size).price; }
    function fullName(l) { return byId[l.id].name + (l.size ? ', ' + l.size : ''); }
    function hideBroken(img) { img.addEventListener('error', function () { img.remove(); }); if (img.complete && !img.naturalWidth && img.loading !== 'lazy') img.remove(); }
    $$('.pic img, .cat-pic img').forEach(hideBroken);
    function fillPic(box, p) {
        box.textContent = ''; box.appendChild(icon(p.icon));
        if (p.img) { var im = el('img'); im.alt = p.name; hideBroken(im); im.src = p.img; box.appendChild(im); }
        return box;
    }

    /* ---------- Cart (remembered in this browser) ---------- */
    var KEY = 'alexbc_cart_v2', MAX = 9999, cart = [];
    function qtyOf(v) { v = parseInt(v, 10); return isNaN(v) ? 0 : clamp(v, 0, MAX); }
    function load() {
        var raw = [];
        try { raw = JSON.parse(localStorage.getItem(KEY)) || []; } catch (err) { return; }
        if (!Array.isArray(raw)) return;
        var seen = {};
        cart = raw.filter(function (l) {
            if (!l || !byId.hasOwnProperty(l.id) || !packOf(l.id, l.size) || seen[keyOf(l)] || !qtyOf(l.qty)) return false;
            l.qty = qtyOf(l.qty); return (seen[keyOf(l)] = true);
        });
    }
    function save() { try { localStorage.setItem(KEY, JSON.stringify(cart)); } catch (err) { /* private mode: cart lasts until the page closes */ } }
    function keyOf(l) { return l.id + '|' + l.size; }
    function lineOf(key) { return cart.filter(function (l) { return keyOf(l) === key; })[0]; }
    function setQty(key, qty) {
        qty = qtyOf(qty);
        var line = lineOf(key), cutAt = key.indexOf('|');
        if (!qty) cart = cart.filter(function (l) { return keyOf(l) !== key; });
        else if (line) line.qty = qty;
        else cart.push({ id: key.slice(0, cutAt), size: key.slice(cutAt + 1), qty: qty });
        save(); render();
    }

    /* "Add to Cart" turns into - quantity + once the product is in the cart */
    function buyControl(box, id) {
        var key = id + '|' + chosen[id], line = lineOf(key), p = byId[id], state = line ? 'step' : 'add';
        if (box.dataset.for === key && box.dataset.state === state) {
            if (line) { var inp = $('input', box); if (document.activeElement !== inp || qtyOf(inp.value)) inp.value = line.qty; }
            return;
        }
        var hadFocus = box.contains(document.activeElement);
        box.textContent = ''; box.dataset.state = state; box.dataset.for = key;
        if (!line) {
            var b = el('button', 'add', 'Add to Cart'); b.type = 'button'; b.setAttribute('aria-label', 'Add ' + p.name + ' to cart');
            b.insertBefore(icon('fa-cart-plus'), b.firstChild);
            b.addEventListener('click', function () { setQty(key, 1); added(fullName({ id: id, size: chosen[id] })); });
            box.appendChild(b);
        } else box.appendChild(stepper(key));
        if (hadFocus) { var f = $('button:last-child', box); if (f) f.focus(); }
    }
    function stepper(key) {
        var label = fullName(lineOf(key)), s = el('div', 'stepper'), minus = el('button'), plus = el('button'), n = el('input');
        minus.type = plus.type = 'button'; minus.appendChild(icon('fa-minus')); plus.appendChild(icon('fa-plus'));
        minus.setAttribute('aria-label', 'One less ' + label); plus.setAttribute('aria-label', 'One more ' + label);
        n.type = 'number'; n.min = 0; n.max = MAX; n.inputMode = 'numeric'; n.value = lineOf(key).qty; n.setAttribute('aria-label', 'Quantity of ' + label);
        minus.addEventListener('click', function () { setQty(key, lineOf(key).qty - 1); });
        plus.addEventListener('click', function () { setQty(key, lineOf(key).qty + 1); });
        n.addEventListener('change', function () { setQty(key, n.value); });
        n.addEventListener('focus', function () { n.select(); });
        s.appendChild(minus); s.appendChild(n); s.appendChild(plus);
        return s;
    }

    /* Pack sizes: the card and the quick view share one choice */
    function packButtons(box, id) {
        var p = byId[id];
        if (box.dataset.for !== id) {
            box.textContent = ''; box.dataset.for = id;
            box.setAttribute('role', 'group'); box.setAttribute('aria-label', 'Pack size');
            if (p.packs.length > 1) p.packs.forEach(function (k) {
                var b = el('button', 'pack', k.size); b.type = 'button'; b.dataset.size = k.size;
                b.addEventListener('click', function () { chosen[box.dataset.for] = k.size; render(); });
                box.appendChild(b);
            });
        }
        $$('.pack', box).forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.size === chosen[id]); });
    }
    function showPrice(box, id) {
        var n = packOf(id, chosen[id]).price;
        box.textContent = priceText(n); box.classList.toggle('ask', n === null);
    }

    /* Star ratings: real votes from visitors */
    function showRating(box, id) {
        var r = byId[id].rating, s = el('span', 'stars', '★★★★★');
        s.style.setProperty('--r', r.avg); s.setAttribute('aria-hidden', 'true');
        box.textContent = ''; box.appendChild(s);
        box.appendChild(el('span', '', r.count ? r.avg.toFixed(1) + ' (' + r.count + ')' : 'No ratings yet'));
        box.setAttribute('aria-label', byId[id].name + ': ' + (r.count ? 'rated ' + r.avg.toFixed(1) + ' out of 5 by ' + r.count + (r.count === 1 ? ' person' : ' people') : 'no ratings yet') + (box.tagName === 'BUTTON' ? '. View and rate' : ''));
        if (box.tagName !== 'BUTTON') box.setAttribute('role', 'img');
    }
    var MYKEY = 'alexbc_my_ratings', mine = {};
    try { mine = JSON.parse(localStorage.getItem(MYKEY)) || {}; } catch (err) { mine = {}; }
    var starBtns = $$('#rateStars button');
    function paintStars(n) { starBtns.forEach(function (b, i) { b.classList.toggle('on', i < n); }); }
    starBtns.forEach(function (b, i) {
        b.addEventListener('mouseenter', function () { paintStars(i + 1); });
        b.addEventListener('mouseleave', function () { paintStars(mine[qvId] || 0); });
        b.addEventListener('click', function () {
            var id = qvId, data = new FormData(), msg = $('#rateMsg');
            data.append('action', 'rate'); data.append('id', id); data.append('stars', i + 1);
            msg.textContent = 'Saving...';
            fetch(location.pathname, { method: 'POST', body: data, headers: { Accept: 'application/json' } })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (!res.ok) { msg.textContent = res.error; return; }
                    byId[id].rating = { avg: res.avg, count: res.count }; mine[id] = i + 1;
                    try { localStorage.setItem(MYKEY, JSON.stringify(mine)); } catch (err) { /* private mode */ }
                    $$('[data-rating="' + id + '"]').forEach(function (x) { showRating(x, id); });
                    if (qvId === id) { showRating($('#qvRating'), id); paintStars(i + 1); msg.textContent = 'Thank you. Your rating is saved.'; }
                })
                .catch(function () { msg.textContent = 'Your rating could not be saved. Please check your connection.'; });
        });
    });
    $$('[data-rating]').forEach(function (x) { showRating(x, x.dataset.rating); });

    /* Tea and other items go to different WhatsApp numbers */
    function linesFor(line) { return cart.filter(function (l) { return byId[l.id].line === line; }); }
    function waButtons() {
        var mixed = linesFor('tea').length > 0 && linesFor('main').length > 0;
        $$('[data-wa]').forEach(function (b) {
            b.hidden = !linesFor(b.dataset.wa).length;
            $('span', b).textContent = mixed ? SHOP.lines[b.dataset.wa].label : 'Send on WhatsApp';
            b.setAttribute('aria-label', mixed ? 'Send ' + SHOP.lines[b.dataset.wa].label.toLowerCase() + ' on WhatsApp' : 'Send on WhatsApp');
        });
        $('#waNote').hidden = !mixed;
    }

    var cartBtn = $('#cartBtn'), countEl = $('#cartCount'), lines = $('#cartLines'), qvId = null;
    function render() {
        var units = cart.reduce(function (a, l) { return a + l.qty; }, 0);
        countEl.hidden = !units; countEl.textContent = units > 99 ? '99+' : units;
        cartBtn.setAttribute('aria-label', 'Open cart, ' + units + (units === 1 ? ' item' : ' items'));
        $$('[data-buy]').forEach(function (box) { buyControl(box, box.dataset.buy); });
        $$('[data-packs]').forEach(function (box) { packButtons(box, box.dataset.packs); });
        $$('[data-price]').forEach(function (box) { showPrice(box, box.dataset.price); });
        if (qvId) { packButtons($('#qvPacks'), qvId); showPrice($('#qvPrice'), qvId); buyControl($('#qvBuy'), qvId); }

        // cart lines: keep existing rows so typing and focus are not lost
        $$('.line', lines).forEach(function (row) { if (!lineOf(row.dataset.key)) row.remove(); });
        var empty = $('.empty', lines);
        if (!cart.length && !empty) {
            empty = el('div', 'empty'); empty.appendChild(icon('fa-cart-shopping'));
            empty.appendChild(el('h3', '', 'Your cart is empty')); empty.appendChild(el('p', '', 'Add products to send us an inquiry.'));
            var go = el('button', 'btn btn-primary', 'Browse Products'); go.type = 'button'; go.addEventListener('click', function () { closeDialog($('#cart')); scrollToShop(); });
            empty.appendChild(go); lines.appendChild(empty);
        } else if (cart.length && empty) empty.remove();
        cart.forEach(function (l) {
            var p = byId[l.id], key = keyOf(l), price = priceOf(l), row = $$('.line', lines).filter(function (r) { return r.dataset.key === key; })[0];
            if (!row) {
                row = el('div', 'line'); row.dataset.key = key;
                row.appendChild(fillPic(el('div', 'pic'), p));
                var t = el('div'); t.appendChild(el('h3', '', fullName(l))); t.appendChild(el('p', 'sum')); row.appendChild(t);
                var bin = el('button', 'bin'); bin.type = 'button'; bin.setAttribute('aria-label', 'Remove ' + fullName(l)); bin.appendChild(icon('fa-trash-can'));
                bin.addEventListener('click', function () { setQty(key, 0); $('#cartTitle').focus(); }); row.appendChild(bin);
                row.appendChild(stepper(key)); lines.appendChild(row);
            } else $('input', row).value = l.qty;
            $('.sum', row).textContent = price === null ? 'Price on request' : money(price) + ' each · ' + money(price * l.qty);
        });
        waButtons();
        $('#cartFoot').hidden = !cart.length;
        var total = cart.reduce(function (a, l) { return a + (priceOf(l) || 0) * l.qty; }, 0);
        var tot = $('#cartTotal'); tot.textContent = '';
        tot.appendChild(el('span', '', total ? 'Estimated total' : 'Items')); tot.appendChild(el('span', '', total ? money(total) : units));
        if (total) { var tl = el('li'); tl.appendChild(el('strong', '', 'Estimated total')); tl.appendChild(el('strong', '', money(total))); }
        var sum = $('#formSummary'); sum.textContent = '';
        cart.forEach(function (l) { var li = el('li'); li.appendChild(el('span', '', fullName(l))); li.appendChild(el('strong', '', '× ' + l.qty)); sum.appendChild(li); });
        if (total) sum.appendChild(tl);
    }

    var toastTimer;
    function added(name) {
        cartBtn.classList.remove('bump'); void cartBtn.offsetWidth; cartBtn.classList.add('bump');
        if ($('#qv').open) return;
        $('#toastText').textContent = name + ' added';
        $('#toast').classList.add('show'); clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { $('#toast').classList.remove('show'); }, 3200);
    }

    /* ---------- Panels ---------- */
    function openDialog(d) { $('#toast').classList.remove('show'); setNav(false); if (!d.open) d.showModal(); document.documentElement.classList.add('lock'); }
    function closeDialog(d) { d.close(); }
    $$('dialog').forEach(function (d) {
        d.addEventListener('close', function () { if (!$('dialog[open]')) document.documentElement.classList.remove('lock'); });
        d.addEventListener('mousedown', function (e) { if (e.target === d) { var r = d.getBoundingClientRect(); if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) closeDialog(d); } });
        $$('[data-close]', d).forEach(function (b) { b.addEventListener('click', function () { closeDialog(d); }); });
    });
    function view(name) {
        ['Cart', 'Form', 'Done'].forEach(function (v) { $('#view' + v).hidden = v !== name; });
        $('#cartBack').hidden = name !== 'Form';
        $('#cartTitle').textContent = name === 'Form' ? 'Your details' : name === 'Done' ? 'Thank you' : 'Your cart';
    }
    function openCart() { view('Cart'); openDialog($('#cart')); $('#cartTitle').focus(); }
    cartBtn.addEventListener('click', openCart);
    $('#toastCart').addEventListener('click', openCart);
    $('#cartBack').addEventListener('click', function () { view('Cart'); $('#cartTitle').focus(); });
    $('#toForm').addEventListener('click', function () { view('Form'); $('#fName').focus(); });
    $('#customTeaStart').addEventListener('click', function () { view('Form'); customTeaEnabled.checked = true; syncCustomTeaFields(); $('#customTeaProduct').focus(); });
    $$('[data-view]').forEach(function (b) {
        b.addEventListener('click', function () {
            var p = byId[b.dataset.view]; qvId = p.id;
            fillPic($('#qvPic'), p);
            $('#qv').dataset.tone = p.type.toLowerCase();
            $('#qvKind').textContent = p.sample ? 'Sample item' : p.full ? p.full + ' · ' + p.label : p.type;
            $('#qvName').textContent = p.name; $('#qvText').textContent = p.text;
            var pts = $('#qvPoints'); pts.textContent = '';
            p.points.forEach(function (t) { var li = el('li'); li.appendChild(icon('fa-leaf')); li.appendChild(document.createTextNode(t)); pts.appendChild(li); });
            $('#qvRating').hidden = $('#rateBox').hidden = p.sample; $('#rateMsg').textContent = '';
            if (p.sample) $('#qvRating').textContent = ''; else showRating($('#qvRating'), p.id);
            $('#qvTel').href = 'tel:' + SHOP.lines[p.line].raw; $('#qvTel span').textContent = 'Call about this product: ' + SHOP.lines[p.line].phone;
            paintStars(mine[p.id] || 0);
            render(); openDialog($('#qv'));
        });
    });

    /* ---------- Sending the inquiry ---------- */
    var form = $('#viewForm'), sending = false, customTeaEnabled = $('#customTeaEnabled');
    function syncCustomTeaFields() {
        $('#customTeaFields').hidden = !customTeaEnabled.checked;
        $('#customTeaBagCountWrap').hidden = $('#customTeaPack').value !== 'tea_bags';
    }
    customTeaEnabled.addEventListener('change', syncCustomTeaFields);
    $('#customTeaPack').addEventListener('change', syncCustomTeaFields);
    syncCustomTeaFields();
    function showErrors(errors) {
        var first = null;
        $$('[data-err]', form).forEach(function (s) {
            var input = form.elements[s.dataset.err], msg = errors[s.dataset.err] || '';
            s.textContent = msg; input.setAttribute('aria-invalid', msg ? 'true' : 'false');
            if (msg && !first) first = input;
        });
        $('#customTeaError').textContent = errors.custom_tea || '';
        if (first) first.focus();
        return !first && !errors.custom_tea;
    }
    function check() {
        var er = {}, f = form.elements;
        if (!f.name.value.trim()) er.name = 'Please enter your name.';
        if (f.phone.value.replace(/\D/g, '').length < 7) er.phone = 'Please enter a valid phone number.';
        if (!/^\S+@\S+\.\S+$/.test(f.email.value.trim())) er.email = 'Please enter a valid email address so you can track the order.';
        var customWeight=Number($('#customTeaWeight').value),customPacks=Number($('#customTeaPackCount').value),customBags=Number($('#customTeaBagCount').value);
        var customValid = !customTeaEnabled.checked || ($('#customTeaProduct').value && customWeight>0&&customWeight<=1000000&&Number.isInteger(customPacks)&&customPacks>0&&customPacks<=9999&&($('#customTeaPack').value!=='tea_bags'||(Number.isInteger(customBags)&&customBags>0&&customBags<=10000)));
        if (!customValid) er.custom_tea = 'Complete the custom tea product, weight, packing and quantity details.';
        var hasCustom = customTeaEnabled.checked;
        $('#formErr').textContent = cart.length || hasCustom ? '' : 'Your cart is empty. Add a product or choose a custom tea order.';
        return showErrors(er) && (cart.length > 0 || hasCustom);
    }
    function updateDone(res) {
        $('#doneRef').textContent = res.ref;
        $('#doneTracking').href = res.tracking_url || 'track-order.php';
        $('#doneMessage').textContent = res.emails_sent ? 'Order details and your tracking link have been emailed to you and AlexBC.' : 'Your order was recorded. Email delivery could not be confirmed; use the tracking link below.';
        cart = []; save(); render(); form.elements.message.value = ''; customTeaEnabled.checked=false; $('#customTeaProduct').value=''; $('#customTeaWeight').value=''; $('#customTeaPackCount').value='1'; $('#customTeaBagCount').value=''; syncCustomTeaFields(); view('Done'); $('#cartTitle').focus();
    }
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (sending || !check()) return;
        var data = new FormData(form), btn = $('#send'), label = btn.innerHTML;
        data.delete('custom_tea'); data.append('custom_tea', customTeaEnabled.checked ? '1' : '0');
        data.append('cart', JSON.stringify(cart));
        sending = true; btn.disabled = true; btn.textContent = 'Sending...';
        fetch(location.pathname, { method: 'POST', body: data, headers: { Accept: 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (!res.ok) { showErrors(res.errors || {}); $('#formErr').textContent = res.error; return; }
                updateDone(res);
            })
            .catch(function () { $('#formErr').textContent = 'The inquiry could not be sent. Please check your connection, or use WhatsApp.'; })
            .then(function () { sending = false; btn.disabled = false; btn.innerHTML = label; });
    });
    $$('[data-wa]').forEach(function (b) {
        b.addEventListener('click', function () {
            if (sending || !check()) return;
            var list = linesFor(b.dataset.wa), includeCustom = b.dataset.wa === 'tea' && customTeaEnabled.checked;
            if (!list.length && !includeCustom) { $('#formErr').textContent = b.dataset.wa === 'tea' ? 'There are no tea products in your cart.' : 'There are no other products in your cart.'; return; }
            var f = form.elements, t = ['Hello AlexBC, I would like to inquire about:', ''];
            list.forEach(function (l) { t.push('• ' + l.qty + ' x ' + fullName(l) + (priceOf(l) === null ? '' : ' = ' + money(priceOf(l) * l.qty))); });
            var sumAll = list.reduce(function (a, l) { return a + (priceOf(l) || 0) * l.qty; }, 0);
            if (sumAll) t.push('', 'Estimated total: ' + money(sumAll));
            if (includeCustom) t.push('Custom tea: ' + $('#customTeaPackCount').value + ' x ' + $('#customTeaProduct').selectedOptions[0].textContent + ', ' + $('#customTeaWeight').value + ' ' + $('#customTeaUnit').value + ' per pack, ' + ($('#customTeaPack').value === 'tea_bags' ? $('#customTeaBagCount').value + ' tea bags per pack' : 'loose tea packet') + ' (price to be confirmed)');
            t.push('', 'Name: ' + f.name.value.trim(), 'Phone: ' + f.phone.value.trim());
            if (f.email.value.trim()) t.push('Email: ' + f.email.value.trim());
            if (f.place.value.trim()) t.push('Company / city: ' + f.place.value.trim());
            if (f.message.value.trim()) t.push('', f.message.value.trim());
            var waWindow = window.open('about:blank', '_blank');
            var data = new FormData(form); data.delete('custom_tea'); data.append('custom_tea', includeCustom ? '1' : '0'); data.append('cart', JSON.stringify(list));
            sending = true; $$('[data-wa]').forEach(function (button) { button.disabled = true; });
            fetch(location.pathname, { method: 'POST', body: data, headers: { Accept: 'application/json' } })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (!res.ok) { showErrors(res.errors || {}); $('#formErr').textContent = res.error; if (waWindow) waWindow.close(); return; }
                    t.push('', 'Order reference: ' + res.ref, 'Track order: ' + res.tracking_url);
                    var waUrl = 'https://wa.me/' + SHOP.lines[b.dataset.wa].wa + '?text=' + encodeURIComponent(t.join('\n'));
                    if (waWindow) waWindow.location.href = waUrl; else location.href = waUrl;
                    updateDone(res);
                })
                .catch(function () { $('#formErr').textContent = 'The order could not be recorded. Please try Send Inquiry again.'; if (waWindow) waWindow.close(); })
                .then(function () { sending = false; $$('[data-wa]').forEach(function (button) { button.disabled = false; }); });
        });
    });

    /* ---------- Categories, types and search ---------- */
    var cat = 'all', type = '', q = $('#q'), typesBox = $('#types');
    function scrollToShop() {
        var y = $('#shopBar').parentElement.querySelector('.types').getBoundingClientRect().top + scrollY - $('#shopBar').offsetHeight - 92;
        scrollTo({ top: y, behavior: reduceMotion ? 'auto' : 'smooth' });
    }
    function buildTypes() {
        typesBox.textContent = ''; if (cat === 'all') return;
        var list = [''];
        $$('[data-group="' + cat + '"] .card').forEach(function (c) { if (list.indexOf(c.dataset.type) < 0) list.push(c.dataset.type); });
        if (list.length > 2) list.forEach(function (t) {
            var b = el('button', 'type', t || 'All'); b.type = 'button'; b.setAttribute('aria-pressed', t === type);
            b.addEventListener('click', function () { type = t; buildTypes(); apply(true); $$('.type')[list.indexOf(t)].focus(); });
            typesBox.appendChild(b);
        });
    }
    function apply(animate) {
        var words = q.value.trim().toLowerCase().split(/\s+/).filter(Boolean), n = 0;
        $$('.group').forEach(function (g) {
            var inCat = cat === 'all' || g.dataset.group === cat, hits = 0;
            $$('.card', g).forEach(function (c) {
                var p = byId[c.dataset.id], text = (p.name + ' ' + p.full + ' ' + p.id + ' ' + p.type + ' ' + p.cat + ' ' + p.text).toLowerCase();
                var ok = inCat && (!type || p.type === type) && words.every(function (w) { return text.indexOf(w) > -1; });
                c.hidden = !ok; c.classList.remove('swap');
                if (ok) {
                    if (animate && !reduceMotion) { c.classList.add('is-visible', 'done'); c.style.animationDelay = Math.min(hits * .04, .4) + 's'; void c.offsetWidth; c.classList.add('swap'); }
                    hits++; n++;
                }
            });
            g.hidden = !inCat || (!hits && (words.length > 0 || !!type || !$('.soon', g)));
        });
        $('#none').hidden = !!$$('.group').filter(function (g) { return !g.hidden; }).length;
        $('#found').textContent = n + (n === 1 ? ' product' : ' products') + ' shown';
    }
    function pick(c, move) {
        cat = c; type = '';
        $$('.tab').forEach(function (t) { var on = t.dataset.cat === c; t.setAttribute('aria-pressed', on); if (on) t.parentElement.scrollTo({ left: t.offsetLeft - 60, behavior: 'smooth' }); });
        buildTypes(); apply(true); if (move) scrollToShop();
    }
    $$('.tab').forEach(function (t) { t.addEventListener('click', function () { pick(t.dataset.cat, scrollY > $('.group:not([hidden])').offsetTop); }); });
    $$('[data-go]').forEach(function (t) { t.addEventListener('click', function () { q.value = ''; pick(t.dataset.go, true); }); });
    q.addEventListener('input', function () { apply(true); });
    $('#resetFilters').addEventListener('click', function () { q.value = ''; pick('all'); });

    load(); render();
    // links such as commodities.php#gifts open that category
    var start = location.hash.slice(1);
    if ($('.tab[data-cat="' + start.replace(/[^a-z]/g, '') + '"]') && start) addEventListener('load', function () { pick(start, true); });
    addEventListener('storage', function (e) { if (e.key === KEY) { cart = []; load(); render(); } });
})();
</script>
</body>
</html>


<?php
require __DIR__ . '/bootstrap.php';
require_admin();
if (!in_array($_SESSION['admin_role'] ?? '', ['owner','admin'], true)) { http_response_code(403); exit('Only administrators can change site-wide effects.'); }
$pdo = db();
$pages = [
    'index'=>'Home page','home'=>'Home (alternate)',
    'business-finance-consultancy-&-solutions'=>'Business Finance Consultancy',
    'administrative-&-operational-consultancy-&-solutions'=>'Administrative & Operational Consultancy',
    'educational-consultancy-&-solutions'=>'Educational Consultancy',
    'contact'=>'Contact','privacy-policy'=>'Privacy Policy','our-clients'=>'Our Clients',
    'our-team'=>'Our Team','commodities'=>'Tea Shop','track-order'=>'Track Order','test'=>'Projects Counter',
];
$readSettings = static function () use ($pdo): array {
    return $pdo->query("SELECT setting_key,setting_value FROM site_settings WHERE setting_key IN ('popup_enabled','popup_image','popup_images','popup_pages','seasonal_animation')")->fetchAll(PDO::FETCH_KEY_PAIR);
};
$saved = $readSettings();
$images = json_decode((string)($saved['popup_images'] ?? '[]'), true);
if (!is_array($images)) $images = [];
if (!$images && !empty($saved['popup_image'])) $images = [['path'=>(string)$saved['popup_image'],'enabled'=>true,'order'=>1]];
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        $action = (string)($_POST['form_action'] ?? 'popup');
        if ($action === 'upload_image') {
            header('Content-Type: application/json; charset=utf-8');
            try {
                $file = $_FILES['popup_upload'] ?? null;
                if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || (int)$file['size'] > 5*1024*1024) throw new RuntimeException('Choose an image no larger than 5 MB.');
                $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
                $extension = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'][$mime] ?? null;
                if (!$extension) throw new RuntimeException('Use a JPG, PNG, WebP, or GIF image.');
                $current = json_decode((string)($saved['popup_images'] ?? '[]'),true);
                if (!is_array($current)) $current=[];
                if (!$current && !empty($saved['popup_image'])) $current=[['path'=>(string)$saved['popup_image'],'enabled'=>true,'order'=>1]];
                if (count($current)>=20) throw new RuntimeException('A popup slideshow can contain up to 20 images.');
                $directory=dirname(__DIR__).'/images/uploads';
                if (!is_dir($directory)&&!mkdir($directory,0755,true)) throw new RuntimeException('Could not create the image upload folder.');
                $filename='site-popup-'.bin2hex(random_bytes(16)).'.'.$extension;
                if (!move_uploaded_file($file['tmp_name'],$directory.'/'.$filename)) throw new RuntimeException('Could not save the uploaded image.');
                $path='images/uploads/'.$filename;
                $order=count($current)+1;
                $current[]=['path'=>$path,'enabled'=>false,'order'=>$order];
                $encoded=json_encode($current,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
                $pdo->beginTransaction();
                $save=$pdo->prepare('INSERT INTO site_settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
                $save->execute(['popup_images',$encoded]);
                $save->execute(['popup_image',$path]);
                $pdo->commit();
                echo json_encode(['ok'=>true,'path'=>$path,'order'=>$order],JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
            } catch (Throwable $uploadError) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                http_response_code(400);
                echo json_encode(['ok'=>false,'error'=>$uploadError instanceof PDOException?'Could not save the image. Please retry.':$uploadError->getMessage()],JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
            }
            exit;
        }
        if ($action === 'seasonal') {
            $seasonal = (string)($_POST['seasonal_animation'] ?? 'none');
            if (!in_array($seasonal, ['none','christmas','new_year'], true)) throw new RuntimeException('Choose one valid seasonal animation.');
            $save = $pdo->prepare('INSERT INTO site_settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
            $save->execute(['seasonal_animation',$seasonal]);
            flash('Seasonal animation saved.');
            header('Location: appearance.php'); exit;
        }

        $enabled = ($_POST['popup_enabled'] ?? '0') === '1' ? '1' : '0';
        $selectedPages = array_values(array_unique(array_filter((array)($_POST['popup_pages'] ?? []), static fn($page) => is_string($page) && isset($pages[$page]))));
        $show = is_array($_POST['popup_show'] ?? null) ? $_POST['popup_show'] : [];
        $orders = is_array($_POST['popup_order'] ?? null) ? $_POST['popup_order'] : [];
        $remove = is_array($_POST['popup_remove'] ?? null) ? $_POST['popup_remove'] : [];
        $current = json_decode((string)($saved['popup_images'] ?? '[]'), true);
        if (!is_array($current)) $current = [];
        if (!$current && !empty($saved['popup_image'])) $current = [['path'=>(string)$saved['popup_image'],'enabled'=>true,'order'=>1]];
        $nextImages = [];
        foreach ($current as $image) {
            if (!is_array($image)) continue;
            $path = (string)($image['path'] ?? '');
            if (!preg_match('~^images/uploads/[A-Za-z0-9._-]+\.(?:jpg|jpeg|png|webp|gif)$~i', $path) || str_contains($path, '..') || isset($remove[$path])) continue;
            $order = filter_var($orders[$path] ?? ($image['order'] ?? count($nextImages)+1), FILTER_VALIDATE_INT);
            $nextImages[] = ['path'=>$path,'enabled'=>isset($show[$path]),'order'=>$order === false ? count($nextImages)+1 : max(1,(int)$order)];
        }

        if (count($nextImages) > 20) throw new RuntimeException('A popup slideshow can contain up to 20 images.');
        usort($nextImages, static fn($a,$b) => $a['order'] <=> $b['order']);
        if ($enabled === '1' && (!array_filter($nextImages, static fn($image) => $image['enabled']) || !$selectedPages)) throw new RuntimeException('Enable at least one image and choose one or more pages before turning on the popup.');
        $enabledImages = array_values(array_filter($nextImages, static fn($image) => $image['enabled']));
        $values = [
            'popup_enabled'=>$enabled,
            'popup_images'=>json_encode($nextImages,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR),
            'popup_image'=>(string)($enabledImages[0]['path'] ?? ($nextImages[0]['path'] ?? '')),
            'popup_pages'=>json_encode($selectedPages,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR),
        ];
        $save = $pdo->prepare('INSERT INTO site_settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
        $pdo->beginTransaction();
        foreach ($values as $key=>$value) $save->execute([$key,$value]);
        $pdo->commit();
        flash('Popup slideshow saved.');
        header('Location: appearance.php'); exit;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $error = $exception instanceof PDOException ? 'Could not save site effects. Check the database and try again.' : $exception->getMessage();
        $saved = $readSettings();
        $images = json_decode((string)($saved['popup_images'] ?? '[]'), true);
        if (!is_array($images)) $images=[];
    }
}
$currentPages = json_decode((string)($saved['popup_pages'] ?? '[]'),true);
if (!is_array($currentPages)) $currentPages=[];
$popupEnabled = (string)($saved['popup_enabled'] ?? '0');
$seasonalAnimation = (string)($saved['seasonal_animation'] ?? 'none');
admin_header('Site effects');
if ($error !== '') echo '<p class="flash" style="background:#fff4f2;border-color:#f4c9c7;color:#a83a37">'.e($error).'</p>';
echo '<section class="panel"><h2>Popup image slideshow</h2><p class="muted">Upload one or more images, choose which ones to show, and set their order. The slideshow opens 1.5 seconds after a selected page loads. Visitors close it with the close button or Escape.</p><form method="post" data-popup-form><input type="hidden" name="csrf" value="'.e(csrf_token()).'"><input type="hidden" name="form_action" value="popup"><input type="hidden" name="popup_enabled" value="0"><label class="site-effect-toggle"><input type="checkbox" name="popup_enabled" value="1" '.($popupEnabled==='1'?'checked':'').'> <span>Show popup slideshow</span></label><label class="field">Add popup images<input type="file" id="popupUploads" accept="image/jpeg,image/png,image/webp,image/gif" multiple><small>JPG, PNG, WebP, or GIF. Up to 20 images, 5 MB each. Images upload one at a time.</small></label><p class="popup-upload-status muted" id="popupUploadStatus" aria-live="polite"></p>';
if ($images) {
    usort($images, static fn($a,$b) => ((int)($a['order'] ?? 0)) <=> ((int)($b['order'] ?? 0)));
    echo '<div class="popup-gallery-list" id="popupGalleryList">';
    foreach ($images as $image) {
        if (!is_array($image)) continue;
        $path=(string)($image['path'] ?? ''); if (!preg_match('~^images/uploads/[A-Za-z0-9._-]+\.(?:jpg|jpeg|png|webp|gif)$~i',$path)||str_contains($path,'..')) continue;
        $checked=!empty($image['enabled'])?'checked':'';
        echo '<article class="popup-gallery-row"><img src="../'.e($path).'" alt="Popup image preview"><div class="popup-gallery-controls"><label><input type="checkbox" name="popup_show['.e($path).']" value="1" '.$checked.'> Show this image</label><label class="popup-order-field">Order<input type="number" min="1" max="999" name="popup_order['.e($path).']" value="'.max(1,(int)($image['order']??1)).'"></label><label class="popup-remove-field"><input type="checkbox" name="popup_remove['.e($path).']" value="1"> Remove from slideshow</label></div></article>';
    }
    echo '</div>';
} else echo '<div class="popup-gallery-list" id="popupGalleryList"></div><p class="muted popup-empty">No popup images uploaded yet.</p>';
echo '<fieldset class="site-effect-pages"><legend>Show popup on these pages</legend><div class="site-page-grid">';
foreach ($pages as $slug=>$label) echo '<label><input type="checkbox" name="popup_pages[]" value="'.e($slug).'" '.(in_array($slug,$currentPages,true)?'checked':'').'> '.e($label).'</label>';
echo '</div></fieldset><button type="submit">Save popup slideshow</button></form></section>';
echo '<section class="panel"><h2>Seasonal animation</h2><p class="muted">Choose one animation for the whole site. Selecting one replaces the previous choice.</p><form method="post"><input type="hidden" name="csrf" value="'.e(csrf_token()).'"><input type="hidden" name="form_action" value="seasonal"><div class="seasonal-options">';
foreach (['none'=>'No animation','christmas'=>'Christmas snow','new_year'=>'New Year fireworks'] as $value=>$label) echo '<label class="seasonal-option"><input type="radio" name="seasonal_animation" value="'.e($value).'" '.($seasonalAnimation===$value?'checked':'').'><span><strong>'.e($label).'</strong><small>'.($value==='christmas'?'Gentle falling snow across the site':($value==='new_year'?'Colourful celebratory fireworks':'Turn off seasonal effects')).'</small></span></label>';
echo '</div><button type="submit">Save seasonal animation</button></form></section>';
echo '<script src="appearance.js?v=popup-upload-1" defer></script>';
admin_footer();

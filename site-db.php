<?php
// Optional public site database access. The static site continues to render if not yet configured.
function alex_site_db(): ?PDO
{
    static $pdo = false;
    if ($pdo instanceof PDO) return $pdo;
    if ($pdo === null) return null;
    $configFile = __DIR__ . '/admin/config.php';
    if (!is_file($configFile)) { $pdo = null; return null; }
    require_once $configFile;
    // config.php is included in this function's scope, so support its local
    // assignment as well as an explicitly global config array.
    $cfg = $GLOBALS['admin_config'] ?? ($admin_config ?? []);
    $GLOBALS['admin_config'] = $cfg;
    if (empty($cfg['dsn']) || !isset($cfg['username'], $cfg['password'])) { $pdo = null; return null; }
    try {
        $pdo = new PDO($cfg['dsn'], $cfg['username'], $cfg['password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
        return $pdo;
    } catch (Throwable $e) { error_log('AlexBC site database unavailable: ' . $e->getMessage()); $pdo = null; return null; }
}

/** Send a UTF-8 plain text message through the configured authenticated SMTP server. */
function alex_site_send_email(string $to, string $subject, string $body, string $replyTo = 'info@alexbc.lk'): bool
{
    $configFile = __DIR__ . '/admin/config.php';
    if (!is_file($configFile)) return false;
    require_once $configFile;
    $cfg = $GLOBALS['admin_config'] ?? ($admin_config ?? []);
    $host = trim((string)($cfg['smtp_host'] ?? 'smtp.hostinger.com'));
    $port = (int)($cfg['smtp_port'] ?? 465);
    $username = trim((string)($cfg['smtp_username'] ?? ''));
    $password = (string)(getenv('ALEXBC_SMTP_PASSWORD') ?: ($cfg['smtp_password'] ?? ''));
    $from = trim((string)($cfg['smtp_from'] ?? $username));
    if ($host === '' || $port < 1 || $port > 65535 || $username === '' || $password === '' || !filter_var($to, FILTER_VALIDATE_EMAIL) || !filter_var($from, FILTER_VALIDATE_EMAIL) || !filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        error_log('AlexBC SMTP is not configured or an email address is invalid.');
        return false;
    }
    $socket = @stream_socket_client('ssl://' . $host . ':' . $port, $errno, $errstr, 15, STREAM_CLIENT_CONNECT);
    if (!$socket) { error_log('AlexBC SMTP connection failed: ' . $errstr . ' (' . $errno . ')'); return false; }
    stream_set_timeout($socket, 15);
    $read = static function (array $expected) use ($socket): bool {
        $response = '';
        do {
            $line = fgets($socket, 515);
            if ($line === false) return false;
            $response = $line;
        } while (strlen($line) >= 4 && $line[3] === '-');
        $code = (int)substr($response, 0, 3);
        if (!in_array($code, $expected, true)) { error_log('AlexBC SMTP server rejected a command: ' . trim($response)); return false; }
        return true;
    };
    $command = static function (string $line, array $expected) use ($socket, $read): bool {
        if (fwrite($socket, $line . "\r\n") === false) return false;
        return $read($expected);
    };
    $ok = $read([220])
        && $command('EHLO alexbc.lk', [250])
        && $command('AUTH LOGIN', [334])
        && $command(base64_encode($username), [334])
        && $command(base64_encode($password), [235])
        && $command('MAIL FROM:<' . $from . '>', [250])
        && $command('RCPT TO:<' . $to . '>', [250, 251])
        && $command('DATA', [354]);
    if ($ok) {
        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $headers = 'Date: ' . date(DATE_RFC2822) . "\r\n" .
            'From: AlexBC Orders <' . $from . ">\r\n" .
            'To: <' . $to . ">\r\n" .
            'Reply-To: <' . $replyTo . ">\r\n" .
            'Subject: ' . $encodedSubject . "\r\n" .
            "MIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" .
            chunk_split(base64_encode($body), 76, "\r\n");
        $ok = fwrite($socket, $headers . "\r\n.\r\n") !== false && $read([250]);
    }
    if ($ok) $command('QUIT', [221]);
    fclose($socket);
    return $ok;
}

function alex_site_setting(string $key, string $default = ''): string
{
    static $settings = null;
    if ($settings === null) {
        $settings = [];
        $db = alex_site_db();
        if ($db) {
            try { $settings = $db->query('SELECT setting_key,setting_value FROM site_settings')->fetchAll(PDO::FETCH_KEY_PAIR); }
            catch (Throwable $e) { error_log('AlexBC settings load failed: '.$e->getMessage()); }
        }
    }
    $value = trim((string)($settings[$key] ?? ''));
    return $value !== '' ? $value : $default;
}

function alex_site_social(string $key): string
{
    $url = alex_site_setting($key, '');
    $scheme = strtolower((string)parse_url($url, PHP_URL_SCHEME));
    return in_array($scheme, ['https','http'], true) ? $url : '#';
}
function alex_consultancy_services(): array
{
    $db = alex_site_db();
    if (!$db) return [];
    try {
        $rows = $db->query("SELECT service_group,title,icon,subpoints_json FROM consultancy_services WHERE is_active=1 ORDER BY service_group,sort_order,id")->fetchAll();
        foreach ($rows as &$row) {
            $points = json_decode((string)($row['subpoints_json'] ?? '[]'), true);
            $row['subpoints'] = is_array($points) ? array_values(array_filter($points, 'is_string')) : [];
        }
        unset($row);
        return $rows;
    } catch (Throwable $e) { error_log('AlexBC consultancy services load failed: '.$e->getMessage()); return []; }
}
function alex_render_consultancy_services(array $rows, string $layout = 'accordion'): void
{
    echo alex_consultancy_services_markup($rows, $layout);
}
function alex_consultancy_services_markup(array $rows, string $layout = 'accordion'): string
{
    $html = '';
    foreach ($rows as $row) {
        $title = alex_site_h($row['title'] ?? '');
        $icon = preg_match('/^fa-[a-z0-9-]{1,80}$/', (string)($row['icon'] ?? '')) ? (string)$row['icon'] : 'fa-check';
        if ($layout === 'accordion') {
            $html .= '<details class="toggle-item reveal" open><summary><span class="icon"><i class="fa-solid '.alex_site_h($icon).'"></i></span> <span class="label">'.$title.'</span> <i class="fa-solid fa-chevron-down arrow"></i></summary>';
            if (!empty($row['subpoints'])) { $html .= '<ul class="toggle-detail">'; foreach ($row['subpoints'] as $point) $html .= '<li>'.alex_site_h($point).'</li>'; $html .= '</ul>'; }
            $html .= '</details>';
        } else {
            $html .= '<li class="toggle-item reveal"><span class="icon"><i class="fa-solid '.alex_site_h($icon).'"></i></span> '.$title;
            if (!empty($row['subpoints'])) { $html .= '<ul class="toggle-detail">'; foreach ($row['subpoints'] as $point) $html .= '<li>'.alex_site_h($point).'</li>'; $html .= '</ul>'; }
            $html .= '</li>';
        }
    }
    return $html;
}
function alex_find_html_element_span(string $html, string $pattern, int $offset = 0): ?array
{
    if (!preg_match($pattern, $html, $match, PREG_OFFSET_CAPTURE, $offset)) return null;
    $opening = $match[0][0]; $start = $match[0][1];
    if (!preg_match('/^<([A-Za-z][A-Za-z0-9:-]*)\b/', $opening, $tagMatch)) return null;
    $tag = $tagMatch[1]; $innerStart = $start + strlen($opening);
    if (preg_match('~/\s*>$~', $opening)) return [$start, $innerStart, $innerStart];
    $tokens = '~</?'.preg_quote($tag,'~').'\b[^>]*>~i';
    if (!preg_match_all($tokens, $html, $all, PREG_OFFSET_CAPTURE, $innerStart)) return null;
    $depth = 1;
    foreach ($all[0] as $token) {
        if (preg_match('~^</~', $token[0])) $depth--;
        elseif (!preg_match('~/\s*>$~', $token[0])) $depth++;
        if ($depth === 0) return [$start, $innerStart, $token[1]];
    }
    return null;
}
function alex_apply_consultancy_services(string $html): string
{
    $db = alex_site_db();
    if (!$db) return $html;
    try {
        $rows = $db->query('SELECT service_group,title,icon,subpoints_json FROM consultancy_services WHERE is_active=1 ORDER BY service_group,sort_order,id')->fetchAll();
        $groups = ['finance'=>[], 'operations'=>[], 'education'=>[]];
        foreach ($rows as $row) {
            if (!isset($groups[$row['service_group']])) continue;
            $points = json_decode((string)($row['subpoints_json'] ?? '[]'), true);
            $row['subpoints'] = is_array($points) ? array_values(array_filter($points, 'is_string')) : [];
            $groups[$row['service_group']][] = $row;
        }
        foreach (['finance'=>'tab1','operations'=>'tab2','education'=>'tab3'] as $group=>$tab) {
            $section = alex_find_html_element_span($html, '~<section\b(?=[^>]*\bid\s*=\s*(["\'])services\1)[^>]*>~i');
            if (!$section) continue;
            $sectionEnd = stripos($html, '</section>', $section[1]);
            if ($sectionEnd === false) continue;
            $sectionHtml = substr($html, $section[0], $sectionEnd + 10 - $section[0]);
            $pane = alex_find_html_element_span($sectionHtml, '~<div\b(?=[^>]*\bdata-tab\s*=\s*(["\'])'.preg_quote($tab,'~').'\1)[^>]*>~i');
            if (!$pane) continue;
            $paneHtml = substr($sectionHtml, $pane[0], $pane[2] + strlen('</div>') - $pane[0]);
            $list = alex_find_html_element_span($paneHtml, '~<(div|ul)\b(?=[^>]*\bclass\s*=\s*(["\'])[^"\']*\btoggle-list\b[^"\']*\2)[^>]*>~i');
            if (!$list) continue;
            $listTag = preg_match('~^<(ul)\b~i', substr($paneHtml,$list[0])) ? 'ul' : 'div';
            $listHtml = substr($paneHtml,$list[0],$list[2]+strlen('</'.$listTag.'>')-$list[0]);
            $layout = stripos($listHtml,'<details') !== false ? 'accordion' : 'list';
            $itemsHtml = alex_consultancy_services_markup($groups[$group], $layout);
            $paneHtml = substr($paneHtml,0,$list[1]).$itemsHtml.substr($paneHtml,$list[2]);
            $sectionHtml = substr($sectionHtml,0,$pane[0]).$paneHtml.substr($sectionHtml,$pane[2]+strlen('</div>'));
            $html = substr($html,0,$section[0]).$sectionHtml.substr($html,$sectionEnd+10);
        }
        return $html;
    } catch (Throwable $e) { error_log('AlexBC consultancy services render failed: '.$e->getMessage()); return $html; }
}
function alex_site_h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function alex_apply_public_settings(string $html): string
{
    $siteName = alex_site_setting('site_name','');
    if ($siteName !== '') $html = str_replace(['Alex Business Consultancy (Pvt) Ltd','Alex Business Consultancy'],alex_site_h($siteName),$html);
    $email = alex_site_setting('contact_email', '');
    if (filter_var($email,FILTER_VALIDATE_EMAIL)) {
        $html = str_replace(['alex@alexbc.lk','info@alexbc.lk','contact@alexbc.lk'],alex_site_h($email),$html);
    }
    $phone = alex_site_setting('contact_phone','');
    $digits = preg_replace('/\D+/','',$phone);
    if ($digits !== '') {
        foreach (['+94 76 803 6368','+947 68 036 368','076 803 6368','0768036368'] as $old) $html = str_replace($old,alex_site_h($phone),$html);
        $html = preg_replace('~(href=["\']tel:)\+?94768036368(["\'])~i','$1+'.preg_replace('/\D+/','',$phone).'$2',$html);
        $html = preg_replace('~(href=["\']https://wa\.me/)94768036368(["\'])~i','$1'.preg_replace('/\D+/','',$phone).'$2',$html);
    }
    $logo = alex_site_setting('site_logo','');
    if (str_starts_with($logo,'images/uploads/') && !str_contains($logo,'..')) {
        $html = str_replace(['images/uploads/Logo/Alexbc Logo.png','images/uploads/ABC.png','images/uploads/logo.png','images/uploads/ABC_Logo.png'],alex_site_h($logo),$html);
    }
    $keys = ['facebook'=>'social_facebook','twitter'=>'social_x','linkedin'=>'social_linkedin','instagram'=>'social_instagram','youtube'=>'social_youtube'];
    $html = preg_replace_callback('~<a\b[^>]*\bhref=(["\'])#\1[^>]*>.*?</a>~is',function($m) use ($keys) {
        foreach ($keys as $icon=>$setting) {
            if (preg_match('~fa-'.preg_quote($icon,'~').'(?:-f|-in|-play)?\b~i',$m[0])) {
                $url = alex_site_social($setting);
                return preg_replace('~\bhref=(["\'])#\1~i','href="'.alex_site_h($url).'"',$m[0],1);
            }
        }
        return $m[0];
    },$html) ?? $html;
    return $html;
}

function alex_replace_element(string $html, string $id, string $replacement): ?string
{
    if (!preg_match('/^[A-Za-z][A-Za-z0-9_:.\-]{0,119}$/', $id)) return null;
    $idPattern = preg_quote($id, '~');
    $openPattern = '~<([A-Za-z][A-Za-z0-9:-]*)\b[^>]*\bid\s*=\s*(["\'])'.$idPattern.'\2[^>]*>~i';
    if (!preg_match($openPattern, $html, $match, PREG_OFFSET_CAPTURE)) return null;
    $tag = $match[1][0]; $open = $match[0][0]; $start = $match[0][1]; $innerStart = $start + strlen($open);
    if (preg_match('~^(area|base|br|col|embed|hr|img|input|link|meta|param|source|track|wbr)$~i', $tag)) return null;
    $tokenPattern = '~</?'.preg_quote($tag,'~').'\b[^>]*>~i';
    if (!preg_match_all($tokenPattern, $html, $tokens, PREG_OFFSET_CAPTURE, $innerStart)) return null;
    $depth = 1; $innerEnd = null;
    foreach ($tokens[0] as $token) {
        $text = $token[0];
        if (preg_match('~^</~', $text)) $depth--;
        elseif (!preg_match('~/\s*>$~', $text)) $depth++;
        if ($depth === 0) { $innerEnd = $token[1]; break; }
    }
    if ($innerEnd === null) return null;
    return substr($html,0,$innerStart).$replacement.substr($html,$innerEnd);
}

function alex_apply_global_site_effects(string $html): string
{
    $popupEnabled = alex_site_setting('popup_enabled', '0') === '1';
    $popupImages = json_decode(alex_site_setting('popup_images', '[]'), true);
    if (!is_array($popupImages) || !$popupImages) {
        $legacyImage = alex_site_setting('popup_image', '');
        $popupImages = $legacyImage !== '' ? [['path'=>$legacyImage,'enabled'=>true,'order'=>1]] : [];
    }
    $popupImages = array_values(array_filter($popupImages, static fn($image) => is_array($image) && !empty($image['enabled']) && is_string($image['path'] ?? null) && str_starts_with($image['path'],'images/uploads/') && !str_contains($image['path'],'..')));
    usort($popupImages, static fn($a,$b) => ((int)($a['order'] ?? 0)) <=> ((int)($b['order'] ?? 0)));
    $popupImagePaths = array_values(array_map(static fn($image) => $image['path'], $popupImages));
    $popupPages = json_decode(alex_site_setting('popup_pages', '[]'), true);
    $pageSlug = basename((string)($_SERVER['SCRIPT_NAME'] ?? ''), '.php');
    $showPopup = $popupEnabled && is_array($popupPages) && in_array($pageSlug, $popupPages, true) && $popupImagePaths;
    $seasonal = alex_site_setting('seasonal_animation', 'none');
    if (!in_array($seasonal, ['christmas','new_year'], true)) $seasonal = 'none';
    if (!$showPopup && $seasonal === 'none') return $html;

    $effects = '<style>
    .alex-site-popup{position:fixed;inset:0;z-index:2147483000;display:grid;place-items:center;padding:20px;background:rgba(7,20,33,.78);backdrop-filter:blur(7px);animation:alex-popup-in .28s ease both}
    .alex-site-popup[hidden]{display:none}.alex-site-popup-card{position:relative;display:grid;grid-template-columns:auto minmax(0,1fr) auto;align-items:center;gap:14px;max-width:min(94vw,1000px);max-height:92vh;padding:18px;border:1px solid #ffffff2a;border-radius:18px;background:#102a3e;box-shadow:0 25px 90px #0008;animation:alex-popup-card-in .38s cubic-bezier(.2,.9,.25,1.2) both}.alex-site-popup-figure{min-width:0;margin:0;text-align:center}.alex-site-popup-figure img{display:block;max-width:min(78vw,850px);max-height:78vh;object-fit:contain;border-radius:10px}.alex-site-popup-close{position:absolute;top:-14px;right:-14px;z-index:2;width:42px;height:42px;padding:0;border:2px solid white;border-radius:50%;background:#102a3e;color:#fff;font:500 27px/1 Arial;box-shadow:0 5px 20px #0005;cursor:pointer}.alex-site-popup-close:hover,.alex-site-popup-arrow:hover{background:#087f76}.alex-site-popup-arrow{width:42px;height:48px;padding:0;border:1px solid #ffffff38;border-radius:11px;background:#ffffff14;color:#fff;font:400 30px/1 Arial;cursor:pointer}.alex-site-popup-count{display:block;margin-top:11px;color:#d7e4ea;font:600 12px/1.4 Arial,sans-serif}.alex-site-popup[hidden] .alex-site-popup-card{animation:none}@keyframes alex-popup-in{from{opacity:0}to{opacity:1}}@keyframes alex-popup-card-in{from{opacity:0;transform:translateY(18px) scale(.94)}to{opacity:1;transform:none}}
    #alex-seasonal-canvas{position:fixed;inset:0;width:100%;height:100%;z-index:2147482000;pointer-events:none}
    @media(max-width:600px){.alex-site-popup-card{gap:7px;padding:12px}.alex-site-popup-arrow{width:34px;height:42px}.alex-site-popup-figure img{max-width:66vw;max-height:76vh}.alex-site-popup-close{top:-11px;right:-9px;width:36px;height:36px}}
    .alex-site-popup,.alex-site-popup *{cursor:auto!important}.alex-site-popup button{cursor:pointer!important}body.alex-popup-open.has-cursor,body.alex-popup-open.has-cursor *{cursor:auto!important}
    .alex-site-popup-card{display:block;width:max-content;max-width:60vw;max-height:88vh;padding:0;border:0;border-radius:0;background:transparent;box-shadow:none;overflow:visible}.alex-site-popup-figure{position:relative;display:block;width:max-content;max-width:60vw;max-height:88vh;margin:0;text-align:center}.alex-site-popup-figure img{display:block;max-width:60vw;max-height:88vh;border-radius:14px;object-fit:contain}.alex-site-popup-arrow{position:absolute;top:50%;z-index:1;transform:translateY(-50%);background:rgba(10,25,40,.72);border-color:#ffffff70}.alex-popup-previous{left:12px}.alex-popup-next{right:12px}.alex-site-popup-count{position:absolute;right:50%;bottom:12px;transform:translateX(50%);margin:0;padding:6px 11px;border-radius:20px;background:rgba(10,25,40,.72);color:#fff}.alex-site-popup-close{top:-14px;right:-14px}
    @media(max-width:600px){.alex-site-popup-card,.alex-site-popup-figure{max-width:60vw;max-height:86vh}.alex-site-popup-figure img{max-width:60vw;max-height:86vh}.alex-popup-previous{left:8px}.alex-popup-next{right:8px}}
    @media(prefers-reduced-motion:reduce){.alex-site-popup,.alex-site-popup-card{animation:none}}
    </style>';
    if ($showPopup) {
        $effects .= '<div class="alex-site-popup" id="alexSitePopup" role="dialog" aria-modal="true" aria-label="Site announcement" hidden><div class="alex-site-popup-card"><button class="alex-site-popup-close" type="button" aria-label="Close popup">&times;</button><button class="alex-site-popup-arrow alex-popup-previous" type="button" aria-label="Previous image">&#8249;</button><figure class="alex-site-popup-figure"><img id="alexPopupImage" src="" alt="Site announcement"><figcaption class="alex-site-popup-count" id="alexPopupCount"></figcaption></figure><button class="alex-site-popup-arrow alex-popup-next" type="button" aria-label="Next image">&#8250;</button></div></div><script>(function(){var modal=document.getElementById("alexSitePopup"),image=document.getElementById("alexPopupImage"),count=document.getElementById("alexPopupCount"),slides='.json_encode($popupImagePaths,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT).',index=0,key="alex-popup-dismissed:"+JSON.stringify(slides),timer=null;try{if(sessionStorage.getItem(key)==="1")return;}catch(e){}function showSlide(){image.src=slides[index];count.textContent=slides.length>1?(index+1)+" / "+slides.length:"";}function step(direction){index=(index+direction+slides.length)%slides.length;showSlide();}function hide(){modal.hidden=true;document.body.classList.remove("alex-popup-open");if(timer)clearInterval(timer);try{sessionStorage.setItem(key,"1");}catch(e){}}modal.querySelector(".alex-site-popup-close").addEventListener("click",hide);modal.addEventListener("click",function(e){if(e.target===modal)hide();});modal.querySelector(".alex-popup-previous").addEventListener("click",function(){step(-1);});modal.querySelector(".alex-popup-next").addEventListener("click",function(){step(1);});document.addEventListener("keydown",function(e){if(modal.hidden)return;if(e.key==="Escape")hide();if(e.key==="ArrowLeft")step(-1);if(e.key==="ArrowRight")step(1);});window.setTimeout(function(){showSlide();modal.hidden=false;document.body.classList.add("alex-popup-open");if(slides.length>1)timer=window.setInterval(function(){step(1);},4500);},1500);})();</script>';
    }
    if ($seasonal !== 'none') {
        $effects .= '<canvas id="alex-seasonal-canvas" aria-hidden="true"></canvas><script>(function(){var mode='.json_encode($seasonal).',canvas=document.getElementById("alex-seasonal-canvas"),ctx=canvas.getContext("2d");if(window.matchMedia&&window.matchMedia("(prefers-reduced-motion: reduce)").matches){canvas.remove();return;}var w,h,dpr=Math.min(window.devicePixelRatio||1,2),items=[],last=0;function resize(){w=innerWidth;h=innerHeight;canvas.width=w*dpr;canvas.height=h*dpr;canvas.style.width=w+"px";canvas.style.height=h+"px";ctx.setTransform(dpr,0,0,dpr,0,0);}resize();addEventListener("resize",resize,{passive:true});if(mode==="christmas"){var count=Math.min(95,Math.max(35,Math.round(w/14)));for(var i=0;i<count;i++)items.push({x:Math.random()*w,y:Math.random()*h,r:1+Math.random()*3,v:.7+Math.random()*1.8,s:.3+Math.random()*1.1,a:.3+Math.random()*.6,p:Math.random()*6.28});function draw(t){if(t-last<28){requestAnimationFrame(draw);return;}last=t;ctx.clearRect(0,0,w,h);for(var j=0;j<items.length;j++){var f=items[j];f.y+=f.v;f.x+=Math.sin(t*.0007+f.p)*f.s;if(f.y>h+6){f.y=-8;f.x=Math.random()*w;}ctx.beginPath();ctx.arc(f.x,f.y,f.r,0,Math.PI*2);ctx.fillStyle="rgba(255,255,255,"+f.a+")";ctx.fill();}requestAnimationFrame(draw);}requestAnimationFrame(draw);}else{var colors=["#ffd166","#ef476f","#06d6a0","#4cc9f0","#c77dff","#ffffff","#ff8fab","#9bf6ff"],rockets=[];function burst(x,y,color){var n=72+Math.floor(Math.random()*45),offset=Math.random()*Math.PI*2;for(var i=0;i<n;i++){var a=Math.PI*2*i/n+offset,s=1.5+Math.random()*4.1,life=58+Math.random()*48;items.push({x:x,y:y,vx:Math.cos(a)*s,vy:Math.sin(a)*s,life:life,max:life,size:.8+Math.random()*1.8,color:Math.random()<.16?"#fff":color,tail:1.5+Math.random()*3});}for(var j=0;j<18;j++){var sa=Math.PI*2*Math.random(),ss=.5+Math.random()*2.3,sl=34+Math.random()*28;items.push({x:x,y:y,vx:Math.cos(sa)*ss,vy:Math.sin(sa)*ss,life:sl,max:sl,size:.6+Math.random(),color:"#fff3c4",tail:2});}}function launch(){var x=innerWidth*(.08+Math.random()*.84),color=colors[Math.floor(Math.random()*colors.length)];rockets.push({x:x,y:h+8,px:x,py:h+8,vx:(Math.random()-.5)*.75,vy:-(5+Math.random()*2.5),target:h*(.14+Math.random()*.43),color:color});}for(var initial=0;initial<4;initial++)setTimeout(launch,initial*230);var next=0;function draw(t){if(t-last<24){requestAnimationFrame(draw);return;}last=t;ctx.clearRect(0,0,w,h);if(t>next){var salvo=2+Math.floor(Math.random()*2);for(var s=0;s<salvo;s++)setTimeout(launch,s*100);next=t+420+Math.random()*280;}for(var r=rockets.length-1;r>=0;r--){var rocket=rockets[r];rocket.px=rocket.x;rocket.py=rocket.y;rocket.x+=rocket.vx;rocket.y+=rocket.vy;rocket.vy+=.025;ctx.globalAlpha=.85;ctx.strokeStyle=rocket.color;ctx.lineWidth=2;ctx.beginPath();ctx.moveTo(rocket.px,rocket.py);ctx.lineTo(rocket.x,rocket.y);ctx.stroke();ctx.fillStyle="#fff";ctx.beginPath();ctx.arc(rocket.x,rocket.y,2.2,0,Math.PI*2);ctx.fill();if(rocket.y<=rocket.target||rocket.vy>=0){burst(rocket.x,rocket.y,rocket.color);rockets.splice(r,1);}}for(var i=items.length-1;i>=0;i--){var p=items[i];p.x+=p.vx;p.y+=p.vy;p.vy+=.025;p.vx*=.994;p.vy*=.994;p.life--;ctx.globalAlpha=Math.max(0,p.life/p.max);ctx.strokeStyle=p.color;ctx.lineWidth=p.size;ctx.beginPath();ctx.moveTo(p.x-p.vx*p.tail,p.y-p.vy*p.tail);ctx.lineTo(p.x,p.y);ctx.stroke();if(p.life<=0)items.splice(i,1);}ctx.globalAlpha=1;requestAnimationFrame(draw);}requestAnimationFrame(draw);}})();</script>';
    }
    $close = strripos($html, '</body>');
    return $close === false ? $html : substr($html, 0, $close).$effects.substr($html, $close);
}

function alex_apply_homepage_counters(string $html, string $pageSlug): string
{
    if (!in_array($pageSlug, ['index','home'], true)) return $html;
    $db = alex_site_db();
    if (!$db) return $html;
    try { $clientCount = (int)$db->query('SELECT COUNT(*) FROM clients WHERE is_active=1')->fetchColumn(); }
    catch (Throwable $e) { $clientCount = 0; }
    $defaults = [
        ['key'=>'clients','label'=>'Number of Clients','value'=>(string)$clientCount,'format'=>'number'],
        ['key'=>'employees','label'=>'Number of Employees','value'=>'1580','format'=>'number'],
        ['key'=>'green_leaf','label'=>"Green Leaf KG's",'value'=>'31011668','format'=>'million'],
        ['key'=>'made_tea','label'=>"Made Tea KG's",'value'=>'6609627','format'=>'million'],
        ['key'=>'revenue','label'=>'Total Revenue LKR','value'=>'9390310022','format'=>'billion'],
        ['key'=>'assets','label'=>'Total Assets LKR','value'=>'4419806043','format'=>'billion'],
    ];
    $saved = json_decode(alex_site_setting('homepage_counters','[]'), true);
    if (!is_array($saved)) $saved=[];
    foreach ($defaults as &$item) {
        if ($item['key']==='clients') continue;
        $entry=$saved[$item['key']]??null;
        if (!is_array($entry)) continue;
        if (isset($entry['label'])&&is_string($entry['label'])&&trim($entry['label'])!=='') $item['label']=trim($entry['label']);
        if (isset($entry['value'])&&is_numeric($entry['value'])&&(float)$entry['value']>=0) $item['value']=(string)$entry['value'];
        if (in_array($entry['format']??'', ['number','million','billion'],true)) $item['format']=$entry['format'];
    }
    unset($item);
    $index=0;
    $html=preg_replace_callback('~<div\b[^>]*\bclass\s*=\s*(["\'])[^"\']*\bstat-num\b[^"\']*\1[^>]*>.*?</div>~is',function($match)use(&$index,$defaults){
        $item=$defaults[$index++]??null;if(!$item)return $match[0];
        $end=strpos($match[0],'>');if($end===false)return $match[0];
        $opening=substr($match[0],0,$end+1);
        if(preg_match('~\bdata-count\s*=\s*(["\']).*?\1~i',$opening))$opening=preg_replace('~\bdata-count\s*=\s*(["\']).*?\1~i','data-count="'.alex_site_h($item['value']).'"',$opening,1);
        else $opening=substr($opening,0,-1).' data-count="'.alex_site_h($item['value']).'">';
        if(preg_match('~\bdata-format\s*=\s*(["\']).*?\1~i',$opening)){
            if($item['format']==='number')$opening=preg_replace('~\s+data-format\s*=\s*(["\']).*?\1~i','',$opening,1);
            else $opening=preg_replace('~\bdata-format\s*=\s*(["\']).*?\1~i','data-format="'.alex_site_h($item['format']).'"',$opening,1);
        }elseif($item['format']!=='number')$opening=substr($opening,0,-1).' data-format="'.alex_site_h($item['format']).'">';
        return $opening.substr($match[0],$end+1);
    },$html)??$html;
    $index=0;
    return preg_replace_callback('~<div\b[^>]*\bclass\s*=\s*(["\'])[^"\']*\bstat-label\b[^"\']*\1[^>]*>.*?</div>~is',function($match)use(&$index,$defaults){$item=$defaults[$index++]??null;if(!$item)return $match[0];$end=strpos($match[0],'>');return $end===false?$match[0]:substr($match[0],0,$end+1).alex_site_h($item['label']).'</div>';},$html)??$html;
}

function alex_render_public_page(string $html): string
{
    if ($html === '' || stripos($html, '</body>') === false) return $html;
    $filename = basename((string)($_SERVER['SCRIPT_NAME'] ?? ''), '.php');
    $databasePages = ['index','home','business-finance-consultancy-&-solutions','administrative-&-operational-consultancy-&-solutions','educational-consultancy-&-solutions','contact','privacy-policy'];
    $pageLoadFailed = false;
    try {
        $db = alex_site_db();
        if (!$db) {
            if (in_array($filename,$databasePages,true)) { http_response_code(503); $html=preg_replace('~(<body\b[^>]*>).*?(</body>)~is','$1<main style="margin:10vh auto;max-width:700px;font:18px sans-serif">Page content is temporarily unavailable.</main>$2',$html,1)??$html; }
            return $html;
        }
        $page = null;
        try {
            $pageQuery=$db->prepare('SELECT title,body_html FROM site_pages WHERE page_slug=? AND is_active=1 LIMIT 1');
            $pageQuery->execute([$filename]); $page=$pageQuery->fetch();
            if ($page && preg_match('~<body\b[^>]*>~i',$html,$opening,PREG_OFFSET_CAPTURE)) {
                $innerStart=$opening[0][1]+strlen($opening[0][0]);$innerEnd=strripos($html,'</body>');$body=(string)$page['body_html'];
                if (isset($_SESSION['contact_csrf'])) $body=str_replace('__ALEX_CONTACT_CSRF__',alex_site_h($_SESSION['contact_csrf']),$body);
                $html=substr($html,0,$innerStart).$body.substr($html,$innerEnd);
                if (!empty($page['title'])) $html=preg_replace('~<title\b[^>]*>.*?</title>~is','<title>'.alex_site_h($page['title']).'</title>',$html,1)??$html;
            }
        } catch (Throwable $e) { $pageLoadFailed = true; error_log('AlexBC managed page load failed: '.$e->getMessage()); }
        if ($page && !$pageLoadFailed) $html = alex_apply_consultancy_services($html);
        $html = alex_apply_homepage_counters($html, $filename);
        if (($pageLoadFailed || !$page) && in_array($filename,$databasePages,true)) {
            http_response_code(503);
            $message = $pageLoadFailed ? 'Page content is temporarily unavailable.' : 'This public page has no active database content record.';
            $html=preg_replace('~(<body\b[^>]*>).*?(</body>)~is','$1<main style="margin:10vh auto;max-width:700px;font:18px sans-serif">'.alex_site_h($message).'</main>$2',$html,1)??$html;
        }
        if ($filename==='contact' && isset($_GET['status']) && in_array($_GET['status'],['success','error'],true)) {
            $success=$_GET['status']==='success';
            $feedback='<div role="status" style="position:fixed;z-index:100000;top:18px;left:50%;transform:translateX(-50%);max-width:min(92vw,640px);padding:16px 22px;border-radius:12px;background:'.($success?'#e1f8ec':'#fff1f0').';color:'.($success?'#14532d':'#7f1d1d').';box-shadow:0 8px 30px #0002">'.($success?'Your message was sent successfully.':'We could not send your message. Please check the form and try again.').'</div>';
            $close=strripos($html,'</body>');$html=substr($html,0,$close).$feedback.substr($html,$close);
        }
        $q = $db->prepare('SELECT page_slug,section_key,title,subtitle,body,image FROM page_sections WHERE is_active=1 AND (page_slug=? OR page_slug=?) ORDER BY sort_order,id');
        $q->execute([$filename, '*']);
        $sections = $q->fetchAll();
        if (!$sections) return alex_apply_global_site_effects(alex_apply_public_settings($html));
        $append = [];
        foreach ($sections as $section) {
            $title = trim((string)$section['title']); $subtitle = trim((string)$section['subtitle']); $body = trim((string)$section['body']); $image = trim((string)$section['image']);
            $block = '<div class="managed-content-block" data-content-key="'.alex_site_h($section['section_key']).'">';
            if ($title !== '') $block .= '<h2>'.alex_site_h($title).'</h2>';
            if ($subtitle !== '') $block .= '<p><strong>'.alex_site_h($subtitle).'</strong></p>';
            if ($image !== '' && (str_starts_with($image, 'images/uploads/') || preg_match('~^https?://~i', $image))) $block .= '<img src="'.alex_site_h($image).'" alt="'.alex_site_h($title).'" loading="lazy">';
            if ($body !== '') $block .= '<p>'.nl2br(alex_site_h($body)).'</p>';
            $block .= '</div>';
            $key = (string)$section['section_key'];
            $target = str_starts_with($key,'replace:') ? substr($key,8) : $key;
            $updated = alex_replace_element($html,$target,$block);
            if ($updated !== null) $html = $updated;
            else $append[] = '<article>'.$block.'</article>';
        }
        if ($append) {
            $blocks = '<section class="managed-page-content" aria-label="Additional page content"><style>.managed-page-content{max-width:1200px;margin:0 auto;padding:32px 24px}.managed-content-block{background:#fff;border-radius:16px;padding:24px;margin:18px 0;box-shadow:0 8px 28px #071c3310}.managed-content-block h2{margin:0 0 10px}.managed-content-block p{line-height:1.7}.managed-content-block img{max-width:100%;max-height:460px;object-fit:contain;margin:14px auto;border-radius:10px}</style>'.implode('',$append).'</section>';
            $pos = strripos($html, '</body>');
            $html = substr($html, 0, $pos).$blocks.substr($html, $pos);
        }
        return alex_apply_global_site_effects(alex_apply_public_settings($html));
    } catch (Throwable $e) {
        error_log('AlexBC page content load failed: '.$e->getMessage());
        if (in_array($filename,$databasePages,true)) {
            http_response_code(503);
            return preg_replace('~(<body\b[^>]*>).*?(</body>)~is','$1<main style="margin:10vh auto;max-width:700px;font:18px sans-serif">Page content is temporarily unavailable.</main>$2',$html,1)??$html;
        }
        return $html;
    }
}

// Public templates include this file before rendering. Flush through the database content
// renderer so admin-managed page sections are visible on their matching live page.
if (PHP_SAPI !== 'cli' && !defined('ALEX_PAGE_RENDERER_STARTED')) {
    define('ALEX_PAGE_RENDERER_STARTED', true);
    if (!headers_sent()) header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    ob_start('alex_render_public_page');
}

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
    if (empty($cfg['dsn']) || !isset($cfg['username'], $cfg['password'])) { $pdo = null; return null; }
    try {
        $pdo = new PDO($cfg['dsn'], $cfg['username'], $cfg['password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
        return $pdo;
    } catch (Throwable $e) { error_log('AlexBC site database unavailable: ' . $e->getMessage()); $pdo = null; return null; }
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
        if (!$sections) return alex_apply_public_settings($html);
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
        return alex_apply_public_settings($html);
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

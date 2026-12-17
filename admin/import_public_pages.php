<?php
// Run with `php admin/import_public_pages.php` after configuring the database.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
if (($argv[1] ?? '') === '--render') {
    $filename = basename((string)($argv[2] ?? ''));
    $allowed = ['index.php','home.php','business-finance-consultancy-&-solutions.php','administrative-&-operational-consultancy-&-solutions.php','educational-consultancy-&-solutions.php','contact.php','privacy-policy.php'];
    if (!in_array($filename,$allowed,true)) exit(2);
    $_SERVER['SCRIPT_NAME']='/'.$filename; $_SERVER['HTTP_HOST']='localhost'; $_SERVER['REQUEST_METHOD']='GET'; $_SERVER['HTTPS']='on'; $_GET=[]; $_POST=[];
    require dirname(__DIR__).DIRECTORY_SEPARATOR.$filename;
    exit;
}
require __DIR__ . '/bootstrap.php';
$pdo = db();
$pdo->exec("CREATE TABLE IF NOT EXISTS site_pages (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 page_slug VARCHAR(190) NOT NULL UNIQUE,
 title VARCHAR(500) NOT NULL,
 body_html LONGTEXT NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
$pages = [
    'index.php','home.php','business-finance-consultancy-&-solutions.php',
    'administrative-&-operational-consultancy-&-solutions.php',
    'educational-consultancy-&-solutions.php','contact.php','privacy-policy.php'
];
$insert = $pdo->prepare('INSERT IGNORE INTO site_pages(page_slug,title,body_html,is_active) VALUES(?,?,?,1)');
$imported=0;
foreach ($pages as $filename) {
    $path=dirname(__DIR__).DIRECTORY_SEPARATOR.$filename;
    $process=proc_open([PHP_BINARY,__FILE__,'--render',$filename],[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes,dirname(__DIR__));
    if(!is_resource($process)){fwrite(STDERR,$filename.': unable to start page renderer.' . "\n");continue;}
    fclose($pipes[0]);$html=stream_get_contents($pipes[1]);fclose($pipes[1]);$error=stream_get_contents($pipes[2]);fclose($pipes[2]);$exit=proc_close($process);
    if($exit!==0){fwrite(STDERR,$filename.': render failed; '.$error."\n");continue;}
    if(!preg_match('~<body\b[^>]*>(.*)</body>~is',$html,$bodyMatch)) { fwrite(STDERR,$filename.': body element not found; skipped. '."\n"); continue; }
    $body=$bodyMatch[1];
    // The anonymous contact form gets a fresh session token on every request.
    $body=preg_replace('~(<input\b[^>]*\bname=["\']csrf["\'][^>]*\bvalue=["\'])[^"\']*(["\'])~i','$1__ALEX_CONTACT_CSRF__$2',$body)??$body;
    $title=$filename;
    if(preg_match('~<title[^>]*>(.*?)</title>~is',$html,$titleMatch))$title=trim(html_entity_decode(strip_tags($titleMatch[1]),ENT_QUOTES|ENT_HTML5,'UTF-8'));
    $insert->execute([substr($filename,0,-4),$title,$body]);
    if($insert->rowCount()>0){$imported++;fwrite(STDOUT,$filename.": imported\n");}
    else fwrite(STDOUT,$filename.": already exists; left unchanged\n");
}
fwrite(STDOUT,"Imported {$imported} page body/bodies. Edit them in Admin → Public pages.\n");

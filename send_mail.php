<?php
declare(strict_types=1);
session_name('alexbc_contact');
session_start();
function contact_redirect(string $status): void { header('Location: contact.php?status='.rawurlencode($status),true,303); exit; }
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') contact_redirect('error');
$csrf = (string)($_POST['csrf'] ?? '');
if (empty($_SESSION['contact_csrf']) || !hash_equals($_SESSION['contact_csrf'], $csrf)) contact_redirect('error');
if (!empty($_POST['website'])) contact_redirect('success'); // spam trap
$origin = parse_url($_SERVER['HTTP_ORIGIN'] ?? '', PHP_URL_HOST);
$host = preg_replace('/:\\d+$/', '', (string)($_SERVER['HTTP_HOST'] ?? ''));
if ($origin && $host && strcasecmp((string)$origin, $host) !== 0) contact_redirect('error');
function field(string $key, int $max): string {
    $value = trim((string)($_POST[$key] ?? ''));
    $value = preg_replace('/[\\x00-\\x08\\x0B\\x0C\\x0E-\\x1F\\x7F]/u', ' ', $value) ?? '';
    return mb_substr($value, 0, $max, 'UTF-8');
}
$name = field('name',120); $phone = field('phone_no',40); $email = field('email',190); $message = field('message',5000);
if ($name === '' || strlen(preg_replace('/\\D/','',$phone)) < 7 || !filter_var($email,FILTER_VALIDATE_EMAIL) || $message === '') contact_redirect('error');
$ipHash = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . ($_SERVER['HTTP_USER_AGENT'] ?? ''));
$limitFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'alexbc_contact_' . substr($ipHash,0,32);
$fp = @fopen($limitFile,'c+');
if ($fp) { flock($fp,LOCK_EX); $hits=json_decode(stream_get_contents($fp),true); $hits=is_array($hits)?array_filter($hits,fn($t)=>(int)$t>time()-3600):[]; if(count($hits)>=6){flock($fp,LOCK_UN);fclose($fp);http_response_code(429);contact_redirect('error');} $hits[]=time(); rewind($fp);ftruncate($fp,0);fwrite($fp,json_encode(array_values($hits)));fflush($fp);flock($fp,LOCK_UN);fclose($fp); }
require_once __DIR__ . '/site-db.php';
$db = alex_site_db();
if ($db) {
    try { $q=$db->prepare('INSERT INTO contact_messages(name,email,phone,message,ip_hash) VALUES(?,?,?,?,?)');$q->execute([$name,$email,$phone,$message,$ipHash]); }
    catch(Throwable $e){error_log('AlexBC contact message save failed: '.$e->getMessage());contact_redirect('error');}
}
// Email is a notification only. No mailbox credentials belong in the web source.
$to = 'alex@alexbc.lk';
$subject = 'New website contact message';
$body = "Name: {$name}\nPhone: {$phone}\nEmail: {$email}\n\nMessage:\n{$message}\n";
$headers = "From: AlexBC Website <contact@alexbc.lk>\r\nReply-To: {$email}\r\nContent-Type: text/plain; charset=UTF-8";
$sent = @mail($to, $subject, $body, $headers);
if (!$db && !$sent) contact_redirect('error');
unset($_SESSION['contact_csrf']);
contact_redirect('success');

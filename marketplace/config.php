<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) {
  session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off']);
  session_start();
}
$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_NAME = getenv('DB_NAME') ?: 'belibeli_db';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';
try {
  $pdo = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4", $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ]);
} catch (PDOException $e) {
  error_log('Koneksi database Belibeli gagal: ' . $e->getMessage());
  http_response_code(500);
  exit('Koneksi database gagal. Pastikan MySQL aktif, database belibeli_db sudah diimpor, ekstensi PHP pdo_mysql aktif, dan pengaturan DB_HOST, DB_NAME, DB_USER, serta DB_PASS pada config.php sudah benar.');
}
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rp($n): string { return 'Rp '.number_format((float)$n,0,',','.'); }
function me(): ?array {
  global $pdo; static $loaded=false, $user=null;
  if (!$loaded) { $loaded=true; if(isset($_SESSION['uid'])) {
    $q=$pdo->prepare('SELECT * FROM users WHERE id=? AND is_active=1'); $q->execute([$_SESSION['uid']]); $user=$q->fetch() ?: null;
    if(!$user) unset($_SESSION['uid']);
  }} return $user;
}
function need(?string $role=null): array {
  $u=me(); if(!$u){header('Location: login.php');exit;}
  if($role && $u['role']!==$role){http_response_code(403);exit('Akses ditolak.');} return $u;
}
function flash(?string $m=null) {
  if($m!==null){$_SESSION['flash']=$m;return null;}
  $f=$_SESSION['flash']??null;unset($_SESSION['flash']);return $f;
}
function csrf_token(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">'; }
function verify_csrf(): void {
  if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf']??'', $_POST['csrf']??'')) { http_response_code(419); exit('Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.'); }
}
verify_csrf();
function notify(int $uid,string $title,string $body='',string $link=''): void {
  global $pdo; $q=$pdo->prepare('INSERT INTO notifications(user_id,title,body,link) VALUES(?,?,?,?)');$q->execute([$uid,$title,$body,$link]);
}
function upload(?array $f): ?string {
  if(!$f || ($f['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK) return null;
  if(($f['size']??0)>3*1024*1024) return null;
  $info=@getimagesize($f['tmp_name']); if(!$info) return null;
  $mime=$info['mime']??''; $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
  if(!$ext) return null;
  $n=bin2hex(random_bytes(16)).'.'.$ext;
  if(!move_uploaded_file($f['tmp_name'],__DIR__.'/uploads/'.$n)) return null;
  return $n;
}
function img(?string $n): string {
  return $n ? 'uploads/'.rawurlencode(basename($n)) : 'data:image/svg+xml;utf8,'.rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300"><rect fill="#e8eddc" width="400" height="300"/><text x="200" y="155" text-anchor="middle" fill="#4b5320" font-family="sans-serif" font-size="18">Belibeli</text></svg>');
}
function store_of(int $uid): ?array { global $pdo; $q=$pdo->prepare('SELECT * FROM stores WHERE user_id=?');$q->execute([$uid]);return $q->fetch()?:null; }
function go(string $url): never { header('Location: '.$url); exit; }

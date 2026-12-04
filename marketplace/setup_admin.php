<?php
require 'config.php';
$count=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
if($count>0)exit('Akun admin sudah tersedia. Hapus file setup_admin.php dari server setelah instalasi.');
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){$name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$pass=$_POST['password']??'';
if($name&&filter_var($email,FILTER_VALIDATE_EMAIL)&&strlen($pass)>=10){$q=$pdo->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'admin')");$q->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);exit('Admin berhasil dibuat. Segera hapus file setup_admin.php dari hosting. <a href="login.php">Login</a>');}
$msg='Isi nama, email valid, dan password minimal 10 karakter.';}
?><!doctype html><html lang="id"><meta charset="utf-8"><title>Buat Admin Belibeli</title><link rel="stylesheet" href="style.css"><body><main class="wrap"><div class="card form"><h2>Buat akun administrator pertama</h2><p><?=htmlspecialchars($msg)?></p><form method="post"><?=csrf_field()?><label>Nama</label><input name="name" required><label>Email</label><input type="email" name="email" required><label>Password (minimal 10 karakter)</label><input type="password" name="password" minlength="10" required><button class="btn">Buat Admin</button></form></div></main></body></html>

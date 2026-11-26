<?php
require 'config/database.php'; require 'includes/functions.php';
if (!empty($_SESSION['user_id'])) redirect('index.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $stmt=$pdo->prepare('SELECT * FROM users WHERE username=?'); $stmt->execute([trim($_POST['username']??'')]); $u=$stmt->fetch();
 if ($u && password_verify($_POST['password']??'', $u['password'])) {
  session_regenerate_id(true); $_SESSION['user_id']=$u['id']; $_SESSION['name']=$u['name']; redirect('index.php');
 } else $error='Username atau password salah.';
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Masuk · KeuanganUMKM</title><link rel="stylesheet" href="assets/style.css"></head><body class="login-body"><div class="login-card"><div class="brand large"><span class="brand-icon">K</span><div><b>KeuanganUMKM</b><small>Pembukuan sederhana untuk UMKM</small></div></div><h1>Selamat datang 👋</h1><p class="muted">Masuk untuk mengelola keuangan usahamu.</p><?php if($error): ?><div class="alert danger"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Username</label><input name="username" required autofocus placeholder="Masukkan username"><label>Password</label><input type="password" name="password" required placeholder="Masukkan password"><button class="btn primary full">Masuk ke aplikasi</button></form><div class="hint">Akun awal: <b>admin</b> / <b>password</b></div></div></body></html>
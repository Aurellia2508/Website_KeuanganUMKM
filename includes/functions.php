<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function redirect($url) { header("Location: $url"); exit; }
function require_login() { if (empty($_SESSION['user_id'])) redirect('login.php'); }
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}
function account_balance($type, $debit, $credit) {
    return in_array($type, ['asset','expense']) ? $debit - $credit : $credit - $debit;
}

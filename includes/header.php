<?php require_once __DIR__.'/functions.php'; ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title ?? 'KeuanganUMKM') ?></title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="app"><aside class="sidebar"><div class="brand"><span class="brand-icon">K</span><div><b>KeuanganUMKM</b><small>Kelola usaha lebih mudah</small></div></div>
<nav><a href="index.php">▦ &nbsp; Dashboard</a><a href="journal.php">⇄ &nbsp; Jurnal Transaksi</a><a href="accounts.php">▤ &nbsp; Daftar Akun</a><div class="nav-label">LAPORAN</div><a href="report_income.php">↗ &nbsp; Laba Rugi</a><a href="report_balance.php">▥ &nbsp; Neraca</a><a href="report_cashflow.php">⇅ &nbsp; Arus Kas</a></nav>
<div class="sidebar-bottom"><small>Keuangan usaha, lebih tertata.</small><a href="logout.php">Keluar ↗</a></div></aside>
<main class="main"><header class="topbar"><div><span class="muted">Aplikasi pembukuan UMKM</span><h2><?= e($page_title ?? 'Dashboard') ?></h2></div><div class="user-pill">👤 <?= e($_SESSION['name'] ?? 'Pengguna') ?></div></header><section class="content">

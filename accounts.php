<?php
require 'config/database.php';require 'includes/functions.php';require_login();$page_title='Daftar Akun';
$accounts=$pdo->query("SELECT code,name,type,normal_balance FROM accounts WHERE is_active=1 ORDER BY code")->fetchAll();
$labels=['asset'=>'Aset','liability'=>'Liabilitas','equity'=>'Ekuitas','revenue'=>'Pendapatan','expense'=>'Beban'];
require 'includes/header.php';?>
<div class="panel"><div class="panel-head"><div><h3>Bagan akun</h3><p>Daftar akun standar untuk pencatatan keuangan UMKM.</p></div><span class="tag"><?= count($accounts) ?> akun</span></div><div class="table-wrap"><table><thead><tr><th>Kode</th><th>Nama akun</th><th>Kategori</th><th>Saldo normal</th></tr></thead><tbody><?php foreach($accounts as $a): ?><tr><td><?= e($a['code']) ?></td><td><b><?= e($a['name']) ?></b></td><td><?= e($labels[$a['type']]) ?></td><td><?= e(ucfirst($a['normal_balance'])) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php require 'includes/footer.php'; ?>
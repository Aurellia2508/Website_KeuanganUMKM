<?php
require 'config/database.php'; require 'includes/functions.php'; require_login();
$page_title='Dashboard';
$sql="SELECT a.type, SUM(l.debit) debit, SUM(l.credit) credit FROM journal_lines l JOIN accounts a ON a.id=l.account_id JOIN journal_entries j ON j.id=l.journal_entry_id GROUP BY a.type";
$tot=['asset'=>0,'liability'=>0,'equity'=>0,'revenue'=>0,'expense'=>0];
foreach($pdo->query($sql) as $r) $tot[$r['type']]=account_balance($r['type'],$r['debit'],$r['credit']);
$profit=$tot['revenue']-$tot['expense'];
$cash=$pdo->query("SELECT COALESCE(SUM(l.debit-l.credit),0) FROM journal_lines l JOIN accounts a ON a.id=l.account_id WHERE a.code IN ('1001','1002')")->fetchColumn();
$count=$pdo->query('SELECT COUNT(*) FROM journal_entries')->fetchColumn();
$recent=$pdo->query("SELECT j.*, SUM(l.debit) total_debit FROM journal_entries j JOIN journal_lines l ON l.journal_entry_id=j.id GROUP BY j.id ORDER BY j.entry_date DESC,j.id DESC LIMIT 6")->fetchAll();
require 'includes/header.php';
?>
<div class="welcome"><div><span class="eyebrow">RINGKASAN USAHA</span><h1>Keuangan usaha dalam satu tempat.</h1><p>Pantau pemasukan, pengeluaran, dan kondisi keuangan tanpa pembukuan yang rumit.</p></div><a class="btn light" href="journal.php?action=add">＋ Catat transaksi</a></div>
<div class="stats">
<div class="stat"><span>Saldo Kas & Bank</span><strong><?= rupiah($cash) ?></strong><small>Akumulasi jurnal akun kas dan bank</small></div>
<div class="stat"><span>Total Pendapatan</span><strong><?= rupiah($tot['revenue']) ?></strong><small>Dari seluruh jurnal tercatat</small></div>
<div class="stat"><span>Total Beban</span><strong><?= rupiah($tot['expense']) ?></strong><small>Dari seluruh jurnal tercatat</small></div>
<div class="stat"><span>Laba / Rugi</span><strong class="<?= $profit>=0?'positive':'negative' ?>"><?= rupiah($profit) ?></strong><small><?= $profit>=0?'Usaha memperoleh laba':'Usaha mengalami rugi' ?></small></div>
</div>
<div class="grid-two"><div class="panel"><div class="panel-head"><div><h3>Transaksi terbaru</h3><p>Riwayat pencatatan jurnal</p></div><a href="journal.php">Lihat semua →</a></div>
<?php if(!$recent): ?><div class="empty">Belum ada transaksi. Mulai dengan mencatat transaksi pertama.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Referensi</th><th>Keterangan</th><th>Total debit</th></tr></thead><tbody><?php foreach($recent as $r): ?><tr><td><?= e(date('d/m/Y',strtotime($r['entry_date']))) ?></td><td><?= e($r['reference_no']) ?></td><td><?= e($r['description']) ?></td><td><?= rupiah($r['total_debit']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div>
<div class="panel"><h3>Posisi keuangan</h3><p class="muted">Ringkasan berdasarkan saldo akun</p><div class="position"><span>Total aset</span><b><?= rupiah($tot['asset']) ?></b></div><div class="position"><span>Total kewajiban</span><b><?= rupiah($tot['liability']) ?></b></div><div class="position"><span>Ekuitas tercatat</span><b><?= rupiah($tot['equity']+$profit) ?></b></div><div class="balance-note">Persamaan dasar: aset = kewajiban + ekuitas.</div><div class="quick-links"><a href="report_income.php">Laporan laba rugi →</a><a href="report_balance.php">Lihat neraca →</a><a href="report_cashflow.php">Lihat arus kas →</a></div></div></div>
<?php require 'includes/footer.php'; ?>
<?php
require 'config/database.php'; require 'includes/functions.php'; require_login();
$page_title='Jurnal Transaksi'; $error='';
$accounts=$pdo->query("SELECT id,code,name,type FROM accounts WHERE is_active=1 ORDER BY code")->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $date=$_POST['entry_date']??''; $desc=trim($_POST['description']??''); $ids=$_POST['account_id']??[]; $debits=$_POST['debit']??[]; $credits=$_POST['credit']??[];
 $lines=[]; $sumD=0; $sumC=0;
 foreach($ids as $i=>$id){$d=(float)($debits[$i]??0);$c=(float)($credits[$i]??0);if($id && ($d>0||$c>0)){if($d<0||$c<0||($d>0&&$c>0)){$error='Setiap baris hanya boleh berisi debit atau kredit, tidak keduanya.';break;}$lines[]=['id'=>(int)$id,'d'=>$d,'c'=>$c];$sumD+=$d;$sumC+=$c;}}
 if(!$error && (!$date||!$desc||count($lines)<2))$error='Lengkapi tanggal, keterangan, dan minimal dua baris akun.';
 if(!$error && abs($sumD-$sumC)>0.001)$error='Jurnal tidak seimbang. Total debit harus sama dengan total kredit.';
 if(!$error && $sumD<=0)$error='Nilai transaksi harus lebih dari nol.';
 if(!$error){
  try{$pdo->beginTransaction();$ref='JU-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(2)));
   $s=$pdo->prepare('INSERT INTO journal_entries(entry_date,reference_no,description,created_by) VALUES(?,?,?,?)');$s->execute([$date,$ref,$desc,$_SESSION['user_id']]);$entry=$pdo->lastInsertId();
   $s=$pdo->prepare('INSERT INTO journal_lines(journal_entry_id,account_id,debit,credit) VALUES(?,?,?,?)');
   foreach($lines as $l)$s->execute([$entry,$l['id'],$l['d'],$l['c']]);
   $pdo->commit();redirect('journal.php?saved=1');
  }catch(Throwable $ex){if($pdo->inTransaction())$pdo->rollBack();$error='Transaksi gagal disimpan. Tidak ada data jurnal yang disimpan.';}
 }
}
$rows=$pdo->query("SELECT j.*,SUM(l.debit) debit,SUM(l.credit) credit FROM journal_entries j JOIN journal_lines l ON l.journal_entry_id=j.id GROUP BY j.id ORDER BY j.entry_date DESC,j.id DESC")->fetchAll();
require 'includes/header.php';
?>
<?php if(isset($_GET['saved'])): ?><div class="alert success">Transaksi berhasil disimpan dan debit-kredit seimbang.</div><?php endif; ?>
<?php if($error): ?><div class="alert danger"><?= e($error) ?></div><?php endif; ?>
<div class="panel"><div class="panel-head"><div><h3>Catat transaksi baru</h3><p>Isi akun yang terpengaruh. Jumlah debit dan kredit harus sama.</p></div><span class="tag">Double-entry</span></div>
<form method="post" id="journalForm"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="form-grid"><div><label>Tanggal transaksi</label><input type="date" name="entry_date" value="<?= e(date('Y-m-d')) ?>" required></div><div class="span-two"><label>Keterangan transaksi</label><input name="description" required placeholder="Contoh: Penjualan tunai produk"></div></div>
<div class="table-wrap"><table id="lines"><thead><tr><th>Akun</th><th>Debit (Rp)</th><th>Kredit (Rp)</th><th></th></tr></thead><tbody>
<?php for($i=0;$i<2;$i++): ?><tr><td><select name="account_id[]" required><option value="">Pilih akun</option><?php foreach($accounts as $a): ?><option value="<?= $a['id'] ?>"><?= e($a['code'].' - '.$a['name']) ?></option><?php endforeach; ?></select></td><td><input class="money debit" type="number" min="0" step="0.01" name="debit[]" value="0"></td><td><input class="money credit" type="number" min="0" step="0.01" name="credit[]" value="0"></td><td></td></tr><?php endfor; ?>
</tbody><tfoot><tr><th>Total</th><th id="sumD">Rp 0</th><th id="sumC">Rp 0</th><th></th></tr></tfoot></table></div>
<div class="form-actions"><button type="button" class="btn outline" id="addLine">＋ Tambah baris</button><div id="balanceStatus" class="balance-status">Isi nominal untuk memeriksa keseimbangan.</div><button class="btn primary">Simpan transaksi</button></div></form></div>
<div class="panel"><div class="panel-head"><div><h3>Riwayat jurnal</h3><p><?= count($rows) ?> transaksi tercatat</p></div></div><?php if(!$rows): ?><div class="empty">Belum ada transaksi yang dicatat.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Referensi</th><th>Keterangan</th><th>Debit</th><th>Kredit</th><th>Status</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= e(date('d/m/Y',strtotime($r['entry_date']))) ?></td><td><?= e($r['reference_no']) ?></td><td><?= e($r['description']) ?></td><td><?= rupiah($r['debit']) ?></td><td><?= rupiah($r['credit']) ?></td><td><span class="tag success">Balance</span></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div>
<script>
const tbody=document.querySelector('#lines tbody'), accounts=`<?php foreach($accounts as $a) echo '<option value="'.(int)$a['id'].'">'.htmlspecialchars($a['code'].' - '.$a['name'],ENT_QUOTES).'</option>'; ?>`;
function calc(){let d=0,c=0;document.querySelectorAll('.debit').forEach(x=>d+=Number(x.value)||0);document.querySelectorAll('.credit').forEach(x=>c+=Number(x.value)||0);document.getElementById('sumD').textContent='Rp '+d.toLocaleString('id-ID');document.getElementById('sumC').textContent='Rp '+c.toLocaleString('id-ID');let ok=d>0&&Math.abs(d-c)<0.001;let s=document.getElementById('balanceStatus');s.textContent=ok?'✓ Debit dan kredit seimbang':'Belum seimbang · Selisih Rp '+Math.abs(d-c).toLocaleString('id-ID');s.className='balance-status '+(ok?'good':'bad');}
document.getElementById('addLine').addEventListener('click',()=>{let tr=document.createElement('tr');tr.innerHTML='<td><select name="account_id[]" required><option value="">Pilih akun</option>'+accounts+'</select></td><td><input class="money debit" type="number" min="0" step="0.01" name="debit[]" value="0"></td><td><input class="money credit" type="number" min="0" step="0.01" name="credit[]" value="0"></td><td><button type="button" class="remove">Hapus</button></td>';tbody.appendChild(tr);calc();});
tbody.addEventListener('input',calc);tbody.addEventListener('click',e=>{if(e.target.classList.contains('remove')){e.target.closest('tr').remove();calc();}});calc();
</script>
<?php require 'includes/footer.php'; ?>
<?php
require_once __DIR__ . '/config.php'; require_login();
$pageTitle='Data Pelanggan'; $active='customers'; $pdo=db();
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $action=$_POST['action']??'';
 if ($action==='save') {
  $id=(int)($_POST['id']??0); $name=trim($_POST['name']??''); $phone=trim($_POST['phone']??''); $address=trim($_POST['address']??'');
  if ($name==='') { flash('error','Nama pelanggan wajib diisi.'); redirect('customers.php'); }
  if ($id) { $st=$pdo->prepare("UPDATE customers SET name=?,phone=?,address=? WHERE id=?"); $st->execute([$name,$phone,$address,$id]); flash('success','Data pelanggan berhasil diperbarui.'); }
  else { $st=$pdo->prepare("INSERT INTO customers(name,phone,address) VALUES(?,?,?)"); $st->execute([$name,$phone,$address]); flash('success','Pelanggan berhasil ditambahkan.'); }
 } elseif ($action==='delete' && ($_SESSION['user']['role']??'')==='admin') {
  $id=(int)$_POST['id']; try {$pdo->prepare("DELETE FROM customers WHERE id=?")->execute([$id]); flash('success','Pelanggan berhasil dihapus.');} catch(Throwable $e){flash('error','Pelanggan tidak dapat dihapus karena sudah memiliki transaksi.');}
 }
 redirect('customers.php');
}
$edit=null; if(isset($_GET['edit'])) {$st=$pdo->prepare("SELECT * FROM customers WHERE id=?");$st->execute([(int)$_GET['edit']]);$edit=$st->fetch();}
$q=trim($_GET['q']??''); $st=$pdo->prepare("SELECT c.*,COUNT(o.id) order_count FROM customers c LEFT JOIN orders o ON o.customer_id=c.id WHERE c.name LIKE ? OR c.phone LIKE ? GROUP BY c.id ORDER BY c.created_at DESC");$st->execute(["%$q%","%$q%"]);$rows=$st->fetchAll();
include __DIR__.'/includes/header.php';
?>
<div class="page-actions"><form class="search-form" method="get"><input name="q" value="<?= e($q) ?>" placeholder="Cari nama atau nomor telepon..."><button class="btn btn-light">Cari</button></form><a class="btn btn-primary" href="customers.php#form">＋ Tambah Pelanggan</a></div>
<div class="panel" id="form"><div class="panel-head"><div><h3><?= $edit?'Ubah Pelanggan':'Tambah Pelanggan' ?></h3><p>Lengkapi informasi pelanggan laundry.</p></div></div><form method="post" class="form-grid"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= e($edit['id']??'') ?>"><div><label>Nama pelanggan *</label><input name="name" value="<?= e($edit['name']??'') ?>" required></div><div><label>Nomor telepon</label><input name="phone" value="<?= e($edit['phone']??'') ?>" placeholder="08xxxxxxxxxx"></div><div class="full"><label>Alamat</label><textarea name="address" rows="2"><?= e($edit['address']??'') ?></textarea></div><div class="full form-buttons"><button class="btn btn-primary">Simpan</button><?php if($edit): ?><a class="btn btn-light" href="customers.php">Batal</a><?php endif; ?></div></form></div>
<div class="panel mt-20"><div class="panel-head"><div><h3>Daftar Pelanggan</h3><p><?= count($rows) ?> data ditemukan</p></div></div><div class="table-wrap"><table><thead><tr><th>Nama</th><th>Telepon</th><th>Alamat</th><th>Jumlah Pesanan</th><th>Aksi</th></tr></thead><tbody><?php if(!$rows): ?><tr><td colspan="5" class="empty">Data pelanggan belum tersedia.</td></tr><?php endif; ?><?php foreach($rows as $r): ?><tr><td><b><?= e($r['name']) ?></b></td><td><?= e($r['phone']?:'-') ?></td><td><?= e($r['address']?:'-') ?></td><td><?= (int)$r['order_count'] ?></td><td class="actions"><a class="action-link" href="?edit=<?= $r['id'] ?>#form">Edit</a><?php if(($_SESSION['user']['role']??'')==='admin'): ?><form method="post" onsubmit="return confirm('Hapus pelanggan ini?')"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="action-link danger-link">Hapus</button></form><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php include __DIR__.'/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/config.php';
require_login();
$pageTitle = 'Dashboard'; $active = 'dashboard';
$pdo = db();
$totalOrders = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$activeOrders = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status IN ('Menunggu','Diproses','Siap Diambil')")->fetchColumn();
$totalCustomers = (int)$pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
$revenue = (float)$pdo->query("SELECT COALESCE(SUM(total_price),0) FROM orders WHERE payment_status='Lunas'")->fetchColumn();
$recent = $pdo->query("SELECT o.*,c.name customer_name,s.name service_name FROM orders o JOIN customers c ON c.id=o.customer_id JOIN services s ON s.id=o.service_id ORDER BY o.created_at DESC LIMIT 6")->fetchAll();
$monthly = $pdo->query("SELECT DATE_FORMAT(created_at,'%b') month_name, SUM(CASE WHEN payment_status='Lunas' THEN total_price ELSE 0 END) revenue FROM orders WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH) GROUP BY YEAR(created_at),MONTH(created_at),DATE_FORMAT(created_at,'%b') ORDER BY YEAR(MIN(created_at)),MONTH(MIN(created_at))")->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<div class="welcome-row"><div><h2>Halo, <?= e($_SESSION['user']['name']) ?>! 👋</h2><p>Berikut ringkasan aktivitas laundry hari ini.</p></div><a class="btn btn-primary" href="order_form.php">＋ Buat Pesanan</a></div>
<div class="stats-grid">
  <div class="stat-card"><div class="stat-top"><span>Total Pesanan</span><span class="stat-icon blue">▤</span></div><strong><?= number_format($totalOrders) ?></strong><small>Seluruh pesanan tercatat</small></div>
  <div class="stat-card"><div class="stat-top"><span>Pesanan Aktif</span><span class="stat-icon orange">◷</span></div><strong><?= number_format($activeOrders) ?></strong><small>Masih dalam proses</small></div>
  <div class="stat-card"><div class="stat-top"><span>Total Pelanggan</span><span class="stat-icon purple">♙</span></div><strong><?= number_format($totalCustomers) ?></strong><small>Pelanggan terdaftar</small></div>
  <div class="stat-card"><div class="stat-top"><span>Pendapatan Lunas</span><span class="stat-icon green">↗</span></div><strong class="revenue"><?= rupiah($revenue) ?></strong><small>Akumulasi pembayaran lunas</small></div>
</div>
<div class="dashboard-grid"><div class="panel"><div class="panel-head"><div><h3>Pesanan Terbaru</h3><p>Aktivitas transaksi terbaru</p></div><a class="text-link" href="orders.php">Lihat semua →</a></div>
<div class="table-wrap"><table><thead><tr><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th>Total</th><th>Status</th></tr></thead><tbody>
<?php if (!$recent): ?><tr><td colspan="5" class="empty">Belum ada pesanan. Buat pesanan pertama Anda.</td></tr><?php endif; ?>
<?php foreach ($recent as $o): ?><tr><td><b><?= e($o['order_code']) ?></b></td><td><?= e($o['customer_name']) ?></td><td><?= e($o['service_name']) ?></td><td><?= rupiah($o['total_price']) ?></td><td><span class="status <?= strtolower(str_replace(' ','-', $o['status'])) ?>"><?= e($o['status']) ?></span></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<div class="panel quick-panel"><div class="panel-head"><div><h3>Akses Cepat</h3><p>Kelola operasional</p></div></div><a class="quick-link" href="order_form.php"><span class="quick-icon blue">＋</span><span><b>Pesanan Baru</b><small>Catat transaksi laundry</small></span><i>→</i></a><a class="quick-link" href="customers.php"><span class="quick-icon purple">♙</span><span><b>Data Pelanggan</b><small>Tambah atau ubah pelanggan</small></span><i>→</i></a><a class="quick-link" href="reports.php"><span class="quick-icon green">▥</span><span><b>Laporan</b><small>Lihat ringkasan penjualan</small></span><i>→</i></a></div></div>
<?php include __DIR__ . '/includes/footer.php'; ?>

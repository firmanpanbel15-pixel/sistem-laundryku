<?php
require_once __DIR__ . '/config.php';
$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $server = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        $server->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $server->exec("USE `" . DB_NAME . "`");
        $schema = file_get_contents(__DIR__ . '/database/schema.sql');
        $statements = array_filter(array_map('trim', explode(';', $schema)));
        foreach ($statements as $statement) {
            if ($statement !== '') $server->exec($statement);
        }
        $check = $server->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute(['admin@laundryku.test']);
        if (!$check->fetch()) {
            $insert = $server->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
            $insert->execute(['Administrator', 'admin@laundryku.test', password_hash('admin123', PASSWORD_DEFAULT), 'admin']);
        }
        $message = 'Instalasi berhasil. Silakan login menggunakan akun admin yang tercantum di bawah.';
    } catch (Throwable $e) {
        $error = 'Instalasi gagal: ' . $e->getMessage();
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Instalasi LaundryKu</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-body"><div class="login-wrap"><div class="login-card"><div class="login-brand"><span class="brand-mark">L</span><div><h2>LaundryKu</h2><p>Instalasi aplikasi</p></div></div><h1>Siapkan database</h1><p class="muted">Pastikan Apache dan MySQL sudah aktif di XAMPP. Pengaturan database dapat diubah melalui config.php.</p>
<?php if ($message): ?><div class="alert success"><?= e($message) ?><br><b>Email:</b> admin@laundryku.test<br><b>Password:</b> admin123</div><a class="btn btn-primary btn-block" href="login.php">Lanjut ke Login</a><?php else: ?>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><button class="btn btn-primary btn-block">Jalankan Instalasi</button></form>
<?php endif; ?><p class="small-note">Demi keamanan, hapus atau ubah akses file install.php setelah instalasi selesai.</p></div></div></body></html>

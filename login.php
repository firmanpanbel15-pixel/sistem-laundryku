<?php
require_once __DIR__ . '/config.php';
if (is_logged_in()) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    try {
        $stmt = db()->prepare("SELECT id,name,email,password,role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            unset($user['password']);
            $_SESSION['user'] = $user;
            redirect('index.php');
        }
        $error = 'Email atau password tidak sesuai.';
    } catch (Throwable $e) {
        $error = 'Database belum siap. Jalankan install.php terlebih dahulu.';
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login | LaundryKu</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-body"><div class="login-wrap"><div class="login-card"><div class="login-brand"><span class="brand-mark">L</span><div><h2>LaundryKu</h2><p>Management System</p></div></div><div class="login-heading"><span class="eyebrow">SELAMAT DATANG KEMBALI</span><h1>Masuk ke akun</h1><p>Kelola operasional laundry dengan lebih mudah.</p></div>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><label>Email</label><input type="email" name="email" placeholder="admin@laundryku.test" required autofocus><label>Password</label><input type="password" name="password" placeholder="Masukkan password" required><button class="btn btn-primary btn-block">Masuk ke Dashboard <span>→</span></button></form>
<div class="demo-login"><b>Akun demo admin</b><span>admin@laundryku.test</span><span>admin123</span></div><p class="small-note">LaundryKu · Aplikasi manajemen laundry berbasis web</p></div></div></body></html>

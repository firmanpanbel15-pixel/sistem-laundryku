# LaundryKu — Aplikasi Manajemen Laundry

Aplikasi web manajemen laundry menggunakan PHP Native, MySQL, HTML, CSS, dan JavaScript.

## Fitur
- Login dengan role admin dan staf.
- Dashboard ringkasan pesanan, pelanggan, dan pendapatan lunas.
- CRUD data pelanggan.
- CRUD layanan dan harga (admin).
- Pembuatan pesanan dan kalkulasi otomatis berdasarkan berat x harga/kg.
- Status pengerjaan: Menunggu, Diproses, Siap Diambil, Selesai.
- Status pembayaran: Belum Lunas / Lunas.
- Detail pesanan dan cetak nota.
- Laporan berdasarkan periode, unduh CSV.
- Pengelolaan akun pengguna (admin).

## Cara menjalankan di XAMPP
1. Ekstrak folder `laundry_web_app` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Pastikan konfigurasi database pada `config.php` sesuai dengan MySQL lokal.
4. Buka `http://localhost/laundry_web_app/install.php`.
5. Klik **Jalankan Instalasi**.
6. Setelah berhasil, buka `http://localhost/laundry_web_app/login.php`.

Akun awal:
- Email: `admin@laundryku.test`
- Password: `admin123`

## Catatan keamanan
- Ubah password admin setelah login dan sebelum aplikasi dipakai sungguhan.
- Hapus atau batasi akses `install.php` setelah instalasi.
- Untuk deployment publik, gunakan HTTPS, backup database, validasi tambahan, dan konfigurasi server produksi.
- Akun staf dapat melihat dan mengelola data pelanggan serta pesanan; perubahan status dan menu layanan/pengguna dibatasi untuk admin.

## Struktur
- `config.php` — konfigurasi database dan helper.
- `install.php` — pembuatan database/tabel dan akun awal.
- `database/schema.sql` — struktur tabel dan data layanan awal.
- `includes/` — komponen header/footer.
- `assets/` — CSS dan JavaScript.
- File PHP pada root — halaman aplikasi.

## Teknologi
PHP 8+, MySQL/MariaDB, PDO, HTML5, CSS3, JavaScript.

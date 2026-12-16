# Sistem Informasi Penjualan Toko Sembako Maya

Prototype PHP Native + MySQL untuk tugas Analisis Kebutuhan Sistem Kelompok 2.

## Fitur
- Login dengan peran pemilik (owner) dan kasir (cashier).
- Dashboard ringkasan penjualan dan stok.
- CRUD data barang serta pencarian.
- Kasir: keranjang, perhitungan otomatis, pembayaran dan kembalian.
- Stok berkurang otomatis saat transaksi berhasil.
- Riwayat dan detail transaksi.
- Laporan penjualan berdasarkan rentang tanggal (khusus pemilik).

## Kebutuhan
- XAMPP (Apache dan MySQL) atau PHP 8+ dan MySQL/MariaDB.
- Browser dan Visual Studio Code.

## Cara menjalankan dengan XAMPP
1. Ekstrak folder `toko_sembako_maya` ke `C:\\xampp\\htdocs\\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu Import, lalu impor file `database.sql`.
5. Buka `config.php`, sesuaikan `$user` dan `$pass` dengan konfigurasi MySQL. Pada XAMPP standar biasanya user `root` dan password kosong.
6. Buka `http://localhost/toko_sembako_maya/install.php` satu kali untuk membuat akun demo.
7. Login melalui `http://localhost/toko_sembako_maya/login.php`.
8. Setelah akun dibuat, hapus `install.php` dari folder project.

## Akun demo
- Pemilik: `admin` / `admin123`
- Kasir: `kasir` / `kasir123`

Ganti password sebelum penggunaan nyata. Untuk prototype kelas ini, pembuatan akun awal disediakan melalui installer. Pengelolaan akun pengguna belum menjadi bagian modul inti.

## Menjalankan dengan PHP built-in server
Setelah database diimpor dan konfigurasi disesuaikan, buka terminal VS Code di folder project lalu jalankan:
```bash
php -S localhost:8000
```
Buka `http://localhost:8000/install.php`, kemudian `http://localhost:8000/login.php`.

## Pemetaan kebutuhan
| Kebutuhan | Implementasi |
|---|---|
| RF-01 | `products.php` (tambah, ubah, hapus khusus owner, cari) |
| RF-02 | `pos.php` (pencatatan transaksi) |
| RF-03 | `assets/app.js` dan validasi server `pos.php` |
| RF-04 | Pengurangan stok dalam transaksi database di `pos.php` |
| RF-05 | `transactions.php` (daftar, pencarian invoice, detail) |
| RF-06 | `reports.php` (filter periode, rekap total dan jumlah transaksi) |
| RNF Usability | Navigasi sederhana, label dan umpan balik yang jelas |
| RNF Performance | Query terparameterisasi dan indeks pencarian nama barang |
| RNF Security | Login, password_hash/password_verify, session regeneration, prepared statements, pembatasan laporan/penghapusan, token CSRF |
| RNF Data Integrity | Foreign key, validasi stok, transaksi database dan row lock |
| RNF Reliability | Rollback jika proses checkout gagal |

## Catatan batas prototype
- Pembayaran hanya simulasi pencatatan nominal tunai; belum terhubung ke EDC/QRIS.
- Belum ada modul pembelian/pemasok, penggajian, atau pengelolaan karyawan.
- Kebutuhan aktual masih perlu divalidasi melalui wawancara/observasi sesuai laporan P2.
- Kode ini adalah prototype akademik, bukan sistem produksi yang telah diaudit keamanannya.

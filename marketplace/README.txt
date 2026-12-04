BELIBELI - Multi-vendor Marketplace
Teknologi: HTML, CSS, JavaScript, PHP Native, MySQL, phpMyAdmin, Bootstrap (opsional).
Tema dan palet warna Army/olive dari proyek awal dipertahankan; identitas teks diperbarui menjadi Belibeli.

INSTALASI LOKAL (XAMPP):
1. Ekstrak folder "marketplace" ke htdocs. Nama folder dapat diubah sesuai kebutuhan.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka phpMyAdmin, buat/import database dengan memilih file database.sql pada tab Import.
   File SQL membuat database bernama belibeli_db. IMPORT INI MEMBUAT ULANG tabel; lakukan pada database baru/kosong.
4. Periksa config.php. Default XAMPP: host localhost, database belibeli_db, user root, password kosong.
   Untuk hosting, ubah DB_HOST, DB_NAME, DB_USER, DB_PASS sesuai informasi hosting.
   Pastikan ekstensi PHP PDO MySQL (pdo_mysql) aktif.
5. Buka http://localhost/marketplace/daftar.php untuk membuat akun pembeli atau penjual. Akun penjual otomatis mendapat toko awal dan dapat mengubah profil toko di Dashboard Penjual.
   Registrasi menyimpan nama, email, password hash, dan nomor HP ke tabel users.
   Setelah berhasil, pengguna diarahkan ke login.php untuk masuk.
   Password tidak disimpan dalam bentuk teks biasa.
6. Buka http://localhost/marketplace/setup_admin.php untuk membuat akun admin pertama.
   Tentukan email dan password admin sendiri (minimal 10 karakter).
7. Setelah admin dibuat, HAPUS setup_admin.php dari server.
8. Buka http://localhost/marketplace/.

AKTOR DAN FITUR:
Customer: registrasi/login, beranda, pencarian dan kategori produk, detail produk, keranjang,
wishlist, checkout, pembayaran manual, riwayat pesanan, ulasan produk, chat, profil, komplain,
ulasan website dan notifikasi.
Penjual: dashboard, pengaturan toko, manajemen produk/harga/stok, pesanan, chat pembeli,
promo toko, laporan penjualan.
Admin: dashboard, pengguna, penjual/toko, kategori, produk, transaksi/verifikasi pembayaran,
komplain, moderasi ulasan website, laporan sistem.
Semua halaman memakai hak akses berdasarkan role.

ALUR PEMBAYARAN:
Pembayaran QRIS pada versi ini menggunakan QRIS statis per produk. Penjual wajib mengunggah gambar QRIS resmi miliknya pada formulir Tambah/Edit Produk. Pada halaman pembayaran, pembeli melihat QRIS setiap produk dan nominal sesuai jumlah produk, lalu mengunggah bukti pembayaran untuk pesanan tersebut. Admin memverifikasi bukti melalui Admin > Transaksi; setelah diverifikasi pesanan masuk ke Dashboard Penjual. Ini BELUM merupakan integrasi payment gateway otomatis dan status pembayaran tidak terkonfirmasi otomatis. Untuk QRIS dinamis/otomatis, daftarkan merchant pada penyedia resmi (misalnya Midtrans/Xendit) dan integrasikan kredensial server serta webhook yang sah. Jangan gunakan QRIS contoh atau QR milik pihak lain.

CATATAN PENTING SEBELUM HOSTING:
- Buat database baru dan impor database.sql.
- Gunakan HTTPS, password database kuat, dan akun hosting dengan izin minimum.
- Pastikan folder uploads dapat ditulis oleh PHP, tetapi jangan izinkan eksekusi script di folder uploads.
- Penjual mengunggah QRIS resmi pada halaman Produk > Tambah/Edit Produk.
- Untuk database lama yang sudah terpasang, jalankan migration_qris.sql melalui phpMyAdmin agar metode qris diterima.
- Hapus setup_admin.php setelah membuat admin.
- Ganti konfigurasi database dengan kredensial hosting.
- Backup database dan file sebelum update.
- Sistem ini adalah fondasi proyek kuliah; uji seluruh alur di hosting sebelum dipakai publik.

Pembaruan database untuk instalasi lama: impor file migration_product_qris.sql melalui phpMyAdmin pada database belibeli_db (cukup satu kali). Untuk instalasi baru, gunakan database.sql yang sudah mencakup kolom qris_image.

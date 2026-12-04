
<?php
require_once __DIR__ . '/config.php';
// Jika sudah login, tidak perlu membuka halaman registrasi
if (me()) {
    go('index.php');
}

// Variabel awal
$errors = [];
$nama = '';
$email = '';
$telepon = '';
$role = 'pembeli';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ambil data formulir
    $nama = trim($_POST['nama'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $telepon = trim($_POST['telepon'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';
    $role = $_POST['role'] ?? 'pembeli';
    $setuju = isset($_POST['setuju']);

    // Validasi nama
    if ($nama === '') {
        $errors[] = 'Nama lengkap wajib diisi.';
    } elseif (mb_strlen($nama) > 100) {
        $errors[] = 'Nama maksimal 100 karakter.';
    }

    // Validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    } elseif (mb_strlen($email) > 150) {
        $errors[] = 'Email maksimal 150 karakter.';
    }

    // Validasi nomor HP
    if ($telepon === '') {
        $errors[] = 'Nomor HP wajib diisi.';
    } elseif (mb_strlen($telepon) > 25) {
        $errors[] = 'Nomor HP maksimal 25 karakter.';
    }

    // Validasi role
    if (!in_array($role, ['pembeli', 'penjual'], true)) {
        $errors[] = 'Role yang dipilih tidak valid.';
    }

    // Validasi password
    if (strlen($password) < 8) {
        $errors[] = 'Password minimal 8 karakter.';
    }

    if ($password !== $konfirmasi) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    }

    if (!$setuju) {
        $errors[] = 'Silakan setujui syarat dan ketentuan.';
    }

    // Simpan ke database
    if (empty($errors)) {

        try {

            // Periksa email yang sudah terdaftar
            $check = $pdo->prepare(
                "SELECT id FROM users WHERE email = ? LIMIT 1"
            );

            $check->execute([$email]);

            if ($check->fetch(PDO::FETCH_ASSOC)) {

                $errors[] = 'Email sudah terdaftar. Silakan gunakan email lain atau login.';

            } else {

                // Enkripsi password
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Simpan data beserta role
                $insert = $pdo->prepare(
                    "INSERT INTO users
                    (name, email, password, role, phone, is_active)
                    VALUES (?, ?, ?, ?, ?, 1)"
                );

                $insert->execute([
                    $nama,
                    $email,
                    $hashedPassword,
                    $role,
                    $telepon
                ]);
                $newUserId = (int)$pdo->lastInsertId();
                if ($role === 'penjual') {
                    $storeName = mb_substr($nama . ' Store', 0, 120);
                    $pdo->prepare("INSERT INTO stores(user_id,name,description,address,status) VALUES(?,?,?,?,'aktif')")
                        ->execute([$newUserId, $storeName, 'Selamat datang di toko kami.', '']);
                }

                if ($insert->rowCount() > 0) {

                    flash(
                        'Pendaftaran berhasil sebagai ' .
                        ucfirst($role) .
                        '. Silakan login menggunakan akun Anda.'
                    );

                    go('login.php');
                    exit;

                } else {

                    $errors[] = 'Pendaftaran gagal. Silakan coba kembali.';

                }
            }

        } catch (PDOException $e) {

            error_log(
                'Registrasi Belibeli gagal: ' . $e->getMessage()
            );

            if ($e->getCode() === '23000') {

                $errors[] = 'Email sudah terdaftar.';

            } else {

                $errors[] = 'Terjadi kesalahan database. Silakan coba kembali.';

            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Akun - Belibeli</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/daftar.css">
</head>

<body>

<?php include __DIR__ . "/includes/navbar.php"; ?>

<main class="register-page">

    <div class="register-container">

        <section class="register-information">

            <div class="register-brand">
                <span class="register-brand-icon">🛍️</span>
                <span>Belibeli</span>
            </div>

            <h1>Belanja lebih mudah bersama Belibeli!</h1>

            <p>
                Buat akun sekarang dan nikmati pengalaman
                belanja online yang praktis, nyaman, dan aman.
            </p>

            <div class="register-benefits">

                <div class="benefit-item">
                    <span class="benefit-icon">🛒</span>
                    <div>
                        <h3>Belanja Praktis</h3>
                        <p>Pilih berbagai produk favoritmu.</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <span class="benefit-icon">🎁</span>
                    <div>
                        <h3>Promo Menarik</h3>
                        <p>Nikmati penawaran spesial marketplace.</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <span class="benefit-icon">🔒</span>
                    <div>
                        <h3>Akun Pribadi</h3>
                        <p>Kelola informasi dan pesananmu.</p>
                    </div>
                </div>

            </div>

        </section>

        <section class="register-form-section">

            <div class="register-card">

                <div class="register-heading">

                    <span class="register-label">MEMBER BELIBELI</span>

                    <h2>Buat Akun Baru</h2>

                    <p>
                        Isi data berikut untuk mulai berbelanja.
                    </p>

                </div>

                <!-- Tampilkan pesan error -->
                <?php if (!empty($errors)): ?>

                    <div class="register-alert register-error">

                        <strong>Registrasi belum berhasil</strong>

                        <ul>
                            <?php foreach ($errors as $error): ?>

                                <li>
                                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                                </li>

                            <?php endforeach; ?>
                        </ul>

                    </div>

                <?php endif; ?>

                <!-- FORM PENDAFTARAN -->
                <form method="POST" action="daftar.php">

                    <?= csrf_field() ?>

                    <div class="form-group">

                        <label for="nama">Nama Lengkap</label>

                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            placeholder="Masukkan nama lengkap"
                            value="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>"
                            maxlength="100"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label for="email">Alamat Email</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="contoh@email.com"
                            value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                            maxlength="150"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label for="telepon">Nomor HP</label>

                        <input
                            type="tel"
                            id="telepon"
                            name="telepon"
                            placeholder="Contoh: 081234567890"
                            value="<?= htmlspecialchars($telepon, ENT_QUOTES, 'UTF-8') ?>"
                            maxlength="25"
                            required
                        >

                    </div>
                    

<div class="form-group">

    <label for="role">Daftar Sebagai</label>

    <select
        id="role"
        name="role"
        required
    >

        <option
            value="pembeli"
            <?= $role === 'pembeli' ? 'selected' : '' ?>
        >
            Pembeli - Ingin berbelanja
        </option>

        <option
            value="penjual"
            <?= $role === 'penjual' ? 'selected' : '' ?>
        >
            Penjual - Ingin membuka toko
        </option>

    </select>

</div>


                    <div class="form-group">

                        <label for="password">Password</label>

                        <div class="password-wrapper">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Minimal 8 karakter"
                                minlength="8"
                                required
                            >

                            <button
                                type="button"
                                class="show-password"
                                onclick="togglePassword('password', this)"
                            >
                                Lihat
                            </button>

                        </div>

                    </div>

                    <div class="form-group">

                        <label for="konfirmasi">
                            Konfirmasi Password
                        </label>

                        <div class="password-wrapper">

                            <input
                                type="password"
                                id="konfirmasi"
                                name="konfirmasi"
                                placeholder="Ulangi password"
                                required
                            >

                            <button
                                type="button"
                                class="show-password"
                                onclick="togglePassword('konfirmasi', this)"
                            >
                                Lihat
                            </button>

                        </div>

                    </div>

                    <div class="register-agreement">

                        <input
                            type="checkbox"
                            id="setuju"
                            name="setuju"
                            value="1"
                            required
                        >

                        <label for="setuju">
                            Saya menyetujui
                            <a href="#">Syarat dan Ketentuan</a>
                            serta
                            <a href="#">Kebijakan Privasi</a>
                            Belibeli.
                        </label>

                    </div>

                    <button type="submit" class="register-submit">

                        Daftar Sekarang

                        <span>→</span>

                    </button>

                </form>

                <div class="register-divider">
                    <span>atau</span>
                </div>

                <div class="register-login">

                    Sudah punya akun?

                    <a href="login.php">Masuk sekarang</a>

                </div>

            </div>

        </section>

    </div>

</main>

<footer class="register-footer">

    <p>
        © <?= date("Y") ?> Belibeli Marketplace.
        Belanja nyaman, pilihan beragam.
    </p>

</footer>

<script>

function togglePassword(id, button) {

    const input = document.getElementById(id);

    if (input.type === "password") {

        input.type = "text";
        button.textContent = "Sembunyikan";

    } else {

        input.type = "password";
        button.textContent = "Lihat";

    }

}

</script>

</body>
</html>

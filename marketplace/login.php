<?php
require_once __DIR__ . '/config.php';

// Periksa apakah pengguna sudah login
$currentUser = me();

if ($currentUser) {
    go('index.php');
}

$error = '';
$email = '';
$cartCount = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $quantity) $cartCount += max(0, (int) $quantity);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email dan password wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT id, name, email, password, role, is_active FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if (
    $user &&
    (int) $user['is_active'] === 1 &&
    password_verify($password, $user['password'])
) {
    // Buat session login baru
    session_regenerate_id(true);

    // Simpan ID pengguna ke session
    $_SESSION['uid'] = (int) $user['id'];

    // Arahkan sesuai peran akun
    go($user['role'] === 'penjual' ? 'seller_dashboard.php' : ($user['role'] === 'admin' ? 'admin.php' : 'index.php'));
}

            $error = 'Email atau password salah, atau akun Anda sedang tidak aktif.';
        } catch (PDOException $e) {
            error_log('Login Belibeli gagal: ' . $e->getMessage());
            $error = 'Tidak dapat menghubungi database. Periksa konfigurasi database.';
        }
    }
}

function loginEscape($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Masuk - Belibeli Marketplace</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        :root {
            --primary: #2f6b45;
            --primary-dark: #214e32;
            --primary-light: #eaf3ec;
            --accent: #f6b93b;
            --text: #202820;
            --muted: #7a827b;
            --background: #f7f9f6;
            --white: #ffffff;
            --border: #e7ece7;
            --danger: #e74c3c;
            --radius: 16px;
            --shadow: 0 8px 28px rgba(28, 55, 35, 0.07);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--background);
            color: var(--text);
            line-height: 1.5;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button,
        input {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        /* LOGIN SECTION */

        .login-section {
            min-height: calc(100vh - 110px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 20px;
        }

        .login-container {
            width: min(1000px, 100%);
            min-height: 570px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 22px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 15px 45px rgba(35, 75, 45, 0.08);
        }

        /* LOGIN LEFT */

        .login-banner {
            background: linear-gradient(
                145deg,
                #2f6b45,
                #214e32
            );
            color: #ffffff;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .banner-content {
            position: relative;
            z-index: 2;
        }

        .banner-label {
            display: inline-block;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .login-banner h1 {
            font-size: 38px;
            line-height: 1.2;
            letter-spacing: -1px;
            margin-bottom: 18px;
        }

        .login-banner h1 span {
            color: var(--accent);
        }

        .login-banner p {
            color: #dce9df;
            font-size: 14px;
            line-height: 1.8;
            max-width: 350px;
        }

        .banner-illustration {
            position: relative;
            z-index: 2;
            margin-top: 30px;
            display: flex;
            justify-content: center;
        }

        .banner-illustration img {
            width: 100%;
            max-width: 330px;
            height: 210px;
            object-fit: cover;
            border-radius: 17px;
            border: 4px solid rgba(255, 255, 255, 0.15);
        }

        .banner-decoration {
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 50%;
            right: -110px;
            top: -100px;
        }

        .banner-decoration::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 50%;
            top: 50px;
            left: 50px;
        }

        .banner-footer {
            position: relative;
            z-index: 2;
            font-size: 12px;
            color: #dce9df;
            margin-top: 25px;
        }

        /* LOGIN FORM */

        .login-form-area {
            padding: 55px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading {
            margin-bottom: 30px;
        }

        .form-heading h2 {
            font-size: 29px;
            letter-spacing: -0.7px;
            margin-bottom: 10px;
        }

        .form-heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            height: 50px;
            border: 1px solid var(--border);
            background: #fbfcfb;
            border-radius: 10px;
            padding: 0 15px;
            outline: none;
            font-size: 13px;
            color: var(--text);
            transition: 0.2s;
        }

        .input-wrapper input:focus {
            border-color: var(--primary);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(47, 107, 69, 0.08);
        }

        .password-input {
            padding-right: 85px !important;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin: 5px 0 25px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: #68736a;
        }

        .remember-me input {
            accent-color: var(--primary);
        }

        .forgot-link {
            font-size: 12px;
            color: var(--primary);
            font-weight: 700;
        }

        .login-button {
            width: 100%;
            height: 50px;
            border: none;
            border-radius: 10px;
            background: var(--primary);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            transition: 0.2s;
        }

        .login-button:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .error-message {
            background: #fff0ef;
            border: 1px solid #ffd4cf;
            color: #b9382c;
            padding: 12px 14px;
            border-radius: 9px;
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #a0a8a1;
            font-size: 11px;
            margin: 25px 0;
        }

        .divider::before,
        .divider::after {
            content: "";
            height: 1px;
            flex: 1;
            background: var(--border);
        }

        .register-text {
            text-align: center;
            color: #7a827b;
            font-size: 13px;
        }

        .register-text a {
            color: var(--primary);
            font-weight: 700;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        .secure-note {
            margin-top: 30px;
            text-align: center;
            font-size: 11px;
            color: #a0a8a1;
        }

        /* FOOTER */

        .footer {
            background: #1e3525;
            color: #ffffff;
            padding: 25px 0;
        }

        .copyright {
            text-align: center;
            font-size: 11px;
            color: #bdcabe;
        }

        /* RESPONSIVE */

        

        @media (max-width: 850px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 500px;
            }

            .login-banner {
                padding: 35px;
            }

            .login-banner h1 {
                font-size: 31px;
            }

            .banner-illustration img {
                height: 170px;
            }

            .banner-footer {
                display: none;
            }

            .login-form-area {
                padding: 40px 35px;
            }
        }

        

        @media (max-width: 480px) {
            

            

            

            

            .login-section {
                padding: 20px 12px;
            }

            .login-container {
                border-radius: 16px;
            }

            .login-banner {
                padding: 27px 23px;
            }

            .login-banner h1 {
                font-size: 27px;
            }

            .login-banner p {
                font-size: 12px;
            }

            .banner-illustration img {
                height: 140px;
            }

            .login-form-area {
                padding: 30px 23px;
            }

            .form-heading h2 {
                font-size: 25px;
            }

            .form-options {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<?php include __DIR__ . "/includes/navbar.php"; ?>

<!-- LOGIN SECTION -->
<main class="login-section">

    <div class="login-container">

        <!-- BAGIAN KIRI -->
        <section class="login-banner">

            <div class="banner-decoration"></div>

            <div class="banner-content">

                <span class="banner-label">
                    Selamat datang di Belibeli
                </span>

                <h1>
                    Belanja mudah,
                    <span>lebih nyaman.</span>
                </h1>

                <p>
                    Masuk ke akun Belibeli dan temukan berbagai
                    produk pilihan untuk kebutuhanmu.
                </p>

            </div>

            <div class="banner-illustration">

                <img
                    src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=700&q=80"
                    alt="Belanja online"
                    onerror="this.onerror=null;this.src='https://placehold.co/600x400/2f6b45/ffffff?text=Belibeli';"
                >

            </div>

            <div class="banner-footer">
                © <?= date("Y") ?> Belibeli Marketplace
            </div>

        </section>

        <!-- BAGIAN KANAN -->
        <section class="login-form-area">

            <div class="form-heading">

                <h2>Masuk ke akun</h2>

                <p>
                    Silakan masukkan email dan password
                    untuk melanjutkan belanja.
                </p>

            </div>

            <?php if ($message = flash()): ?>
                <div class="error-message" style="background:#eaf3ec;color:#214e32;border-color:#cfe2d3;">
                    <?= loginEscape($message) ?>
                </div>
            <?php endif; ?>

            <?php if ($error !== ""): ?>
                <div class="error-message">
                    <?= loginEscape($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <?= csrf_field() ?>

                <div class="form-group">

                    <label for="email">
                        Email
                    </label>

                    <div class="input-wrapper">

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="contoh@email.com"
                            value="<?= loginEscape($email) ?>"
                            autocomplete="email"
                            required
                        >

                    </div>

                </div>

                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <div class="input-wrapper">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="password-input"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                        >
                            Lihat
                        </button>

                    </div>

                </div>

                <div class="form-options">

                    <label class="remember-me">

                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                        >

                        Ingat saya

                    </label>

                    <a href="#" class="forgot-link">
                        Lupa password?
                    </a>

                </div>

                <button type="submit" class="login-button">
                    Masuk Sekarang
                </button>

            </form>

            <div class="divider">
                BELUM PUNYA AKUN?
            </div>

            <div class="register-text">

                Belum terdaftar?

                <a href="daftar.php">
                    Buat akun
                </a>

            </div>

            <div class="secure-note">
                🔒 Data akun kamu perlu dijaga dengan aman.
            </div>

        </section>

    </div>

</main>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">

        <div class="copyright">
            © <?= date("Y") ?> Belibeli Marketplace. All rights reserved.
        </div>

    </div>
</footer>

<script>
    // Fitur lihat dan sembunyikan password
    const passwordInput = document.getElementById("password");
    const togglePassword = document.getElementById("togglePassword");

    togglePassword.addEventListener("click", function () {

        if (passwordInput.type === "password") {

            passwordInput.type = "text";
            togglePassword.textContent = "Sembunyikan";

        } else {

            passwordInput.type = "password";
            togglePassword.textContent = "Lihat";

        }

    });
</script>

</body>
</html>


<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cartCount = 0;
$currentUser = function_exists('me') ? me() : null;
if ($currentUser && ($currentUser['role'] ?? '') === 'pembeli' && isset($GLOBALS['pdo'])) {
    $countQuery = $GLOBALS['pdo']->prepare('SELECT COALESCE(SUM(qty),0) FROM cart_items WHERE user_id=?');
    $countQuery->execute([$currentUser['id']]);
    $cartCount = (int)$countQuery->fetchColumn();
}
?>

<header class="topbar">
    <div class="navbar">

        <a href="index.php" class="navbar-logo">
            <span class="logo-icon">🛍️</span>
            <span>Belibeli</span>
        </a>

        <nav class="navbar-menu">
            <a href="index.php">Beranda</a>
            <a href="index.php#kategori">Kategori</a>
            <a href="index.php#promo">Promo</a>
            <a href="index.php#tentang">Tentang Kami</a>
        </nav>

        <div class="navbar-actions">

            <a href="cart.php" class="navbar-cart">
                <span class="cart-icon">🛒</span>
                <span>Keranjang</span>

                <span class="cart-count">
                    <?= $cartCount ?>
                </span>
            </a>

            <?php
$currentUser = $currentUser ?: (function_exists('me') ? me() : null);
?>

<?php if ($currentUser): ?>

    <div class="navbar-user">

        <span class="navbar-user-name">
            Halo, <?= htmlspecialchars(
                $currentUser['name'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </span>

        <a href="logout.php" class="navbar-logout">
            <span>Logout</span>
        </a>

    </div>

<?php endif; ?>

        </div>

    </div>
</header>

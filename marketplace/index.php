<?php
require_once __DIR__ . '/config.php';
$U = me();
if ($U && $U['role'] === 'penjual') { go('seller_dashboard.php'); }
if ($U && $U['role'] === 'admin') { go('admin.php'); }
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) $_SESSION['cart'] = [];
$flashMessage = flash() ?: '';
$flashType = 'success';
$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$sort = $_GET['sort'] ?? 'popular';
$sortSql = ['price_low'=>'p.price ASC','price_high'=>'p.price DESC','popular'=>'p.id DESC','rating'=>'p.id DESC','discount'=>'p.id DESC'][$sort] ?? 'p.id DESC';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_to_cart') {
  $buyer = need('pembeli'); $pid=(int)($_POST['product_id']??0);
  $q=$pdo->prepare("SELECT p.id,p.stock FROM products p JOIN stores s ON s.id=p.store_id WHERE p.id=? AND p.is_active=1 AND s.status='aktif'"); $q->execute([$pid]); $prod=$q->fetch();
  if ($prod && (int)$prod['stock']>0) {
    $q=$pdo->prepare('INSERT INTO cart_items(user_id,product_id,qty) VALUES(?,?,1) ON DUPLICATE KEY UPDATE qty=LEAST(qty+1,?)');
    $q->execute([$buyer['id'],$pid,(int)$prod['stock']]); flash('Produk berhasil ditambahkan ke keranjang.');
  } else flash('Produk tidak tersedia atau stok habis.');
  go('index.php');
}
$sql="SELECT p.*,c.name category,s.name store_name FROM products p JOIN stores s ON s.id=p.store_id LEFT JOIN categories c ON c.id=p.category_id WHERE p.is_active=1 AND s.status='aktif'";
$args=[];
if($search!==''){ $sql.=' AND (p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ? OR s.name LIKE ?)'; $v='%'.$search.'%'; array_push($args,$v,$v,$v,$v); }
if($category!==''){ $sql.=' AND c.name=?'; $args[]=$category; }
$sql.=' ORDER BY '.$sortSql;
$q=$pdo->prepare($sql);$q->execute($args);$filteredProducts=$q->fetchAll();
foreach($filteredProducts as &$product){$product['image']=img($product['image']);$product['discount']=0;$product['rating']=0;$product['sold']=0;}
unset($product);
$categories=$pdo->query("SELECT DISTINCT c.name FROM categories c JOIN products p ON p.category_id=c.id JOIN stores s ON s.id=p.store_id WHERE p.is_active=1 AND s.status='aktif' ORDER BY c.name")->fetchAll(PDO::FETCH_COLUMN);
$cartCount=0;if($U && $U['role']==='pembeli'){$q=$pdo->prepare('SELECT COALESCE(SUM(qty),0) FROM cart_items WHERE user_id=?');$q->execute([$U['id']]);$cartCount=(int)$q->fetchColumn();}
function rupiahHome($amount){return 'Rp'.number_format((float)$amount,0,',','.');}
function getProductPrice($product){return (float)$product['price'];}
?>
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Belibeli - Marketplace Belanja Online</title>

    <meta
        name="description"
        content="Belanja berbagai produk menarik dengan harga terbaik di Belibeli Marketplace."
    >

    <link rel="stylesheet" href="assets/css/style.css">

    <style>

/* =====================================================
   BELIBELI MARKETPLACE
===================================================== */

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #f7f8f4;
    color: #29321f;
    font-family: Arial, Helvetica, sans-serif;
}

a {
    text-decoration: none;
}

button,
input,
select {
    font-family: inherit;
}

/* =====================================================
   CONTAINER
===================================================== */

.market-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}

/* =====================================================
   HERO
===================================================== */

.hero-section {
    margin-top: 28px;
}

.hero-banner {
    min-height: 330px;
    padding: 48px;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;

    overflow: hidden;
    border-radius: 22px;

    background:
        linear-gradient(
            110deg,
            #eaf3d9 0%,
            #f3f7e9 55%,
            #dcebc4 100%
        );
}

.hero-content {
    max-width: 540px;
}

.hero-label {
    display: inline-block;
    margin-bottom: 16px;
    padding: 8px 14px;

    border-radius: 50px;
    background: #ffffff;

    color: #52751d;
    font-size: 12px;
    font-weight: 800;
}

.hero-content h1 {
    margin: 0 0 18px;

    color: #30451b;
    font-size: 42px;
    line-height: 1.2;
    font-weight: 800;
}

.hero-content h1 span {
    color: #668c2a;
}

.hero-content p {
    max-width: 470px;
    margin: 0 0 28px;

    color: #68745a;
    font-size: 15px;
    line-height: 1.8;
}

.hero-button {
    display: inline-flex;
    align-items: center;
    gap: 10px;

    padding: 14px 24px;

    border-radius: 10px;
    background: #4d7018;

    color: #ffffff;
    font-size: 14px;
    font-weight: 800;

    transition: 0.2s;
}

.hero-button:hover {
    background: #3d5b12;
    transform: translateY(-2px);
}

.hero-image {
    width: 320px;
    height: 260px;

    object-fit: contain;
    flex-shrink: 0;
}

/* =====================================================
   SERVICE INFO
===================================================== */

.service-section {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;

    margin-top: 24px;
}

.service-card {
    display: flex;
    align-items: center;
    gap: 13px;

    padding: 18px;

    background: #ffffff;
    border: 1px solid #e8ebdf;
    border-radius: 14px;
}

.service-icon {
    width: 42px;
    height: 42px;

    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    border-radius: 12px;
    background: #f0f6e5;

    font-size: 20px;
}

.service-card h3 {
    margin: 0 0 5px;
    color: #344421;
    font-size: 13px;
}

.service-card p {
    margin: 0;
    color: #8a9081;
    font-size: 11px;
}

/* =====================================================
   CATEGORY
===================================================== */

.category-section {
    margin-top: 45px;
}

.section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;

    margin-bottom: 22px;
}

.section-heading h2 {
    margin: 0;
    color: #2f3d20;
    font-size: 25px;
    font-weight: 800;
}

.section-heading p {
    margin: 8px 0 0;
    color: #8a9081;
    font-size: 13px;
}

.category-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 16px;
}

.category-card {
    min-height: 115px;
    padding: 20px 12px;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;

    border: 1px solid #e8ebdf;
    border-radius: 14px;
    background: #ffffff;

    color: #46543a;
    text-align: center;

    transition: 0.2s;
}

.category-card:hover {
    border-color: #b9d391;
    background: #f7faef;
    transform: translateY(-3px);
}

.category-card.active {
    border-color: #729c35;
    background: #edf5df;
    color: #456817;
}

.category-icon {
    font-size: 28px;
}

.category-card span:last-child {
    font-size: 13px;
    font-weight: 700;
}

/* =====================================================
   PROMO
===================================================== */

.promo-section {
    margin-top: 42px;
}

.promo-banner {
    min-height: 145px;
    padding: 28px 35px;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;

    border-radius: 18px;
    background: #4d7018;
    color: #ffffff;
}

.promo-banner h2 {
    margin: 0 0 10px;
    font-size: 26px;
}

.promo-banner p {
    margin: 0;
    color: #e1edce;
    font-size: 14px;
    line-height: 1.7;
}

.promo-badge {
    padding: 15px 22px;

    border: 1px dashed #d7e7bd;
    border-radius: 12px;

    color: #ffffff;
    font-size: 22px;
    font-weight: 800;
    white-space: nowrap;
}

/* =====================================================
   PRODUCT SECTION
===================================================== */

.product-section {
    margin-top: 45px;
    margin-bottom: 60px;
}

.product-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;

    margin-bottom: 22px;
}

.product-toolbar h2 {
    margin: 0;
    color: #2f3d20;
    font-size: 25px;
}

.product-toolbar p {
    margin: 8px 0 0;
    color: #8a9081;
    font-size: 13px;
}

.sort-form {
    display: flex;
    align-items: center;
    gap: 10px;
}

.sort-form label {
    color: #737b67;
    font-size: 13px;
}

.sort-form select {
    min-width: 180px;
    padding: 11px 14px;

    border: 1px solid #e0e5d7;
    border-radius: 9px;
    outline: none;

    background: #ffffff;
    color: #45513a;

    font-size: 13px;
    cursor: pointer;
}

/* =====================================================
   SEARCH
===================================================== */

.search-section {
    margin-top: 28px;
}

.search-form {
    display: flex;
    align-items: center;
    gap: 12px;

    padding: 10px;

    border: 1px solid #e5e9dc;
    border-radius: 14px;
    background: #ffffff;
}

.search-input-wrapper {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 12px;
    padding-left: 12px;
}

.search-icon {
    color: #87917a;
    font-size: 18px;
}

.search-form input {
    width: 100%;
    min-width: 0;
    padding: 10px 0;

    border: 0;
    outline: none;

    color: #344421;
    font-size: 14px;
}

.search-form input::placeholder {
    color: #a0a696;
}

.search-button {
    padding: 12px 24px;

    border: 0;
    border-radius: 9px;
    background: #4d7018;

    color: #ffffff;
    font-size: 13px;
    font-weight: 800;

    cursor: pointer;
}

.search-button:hover {
    background: #3d5b12;
}

.clear-search {
    color: #7b8570;
    font-size: 13px;
}

/* =====================================================
   PRODUCT GRID
===================================================== */

.product-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
}

.product-card {
    min-width: 0;
    overflow: hidden;

    border: 1px solid #e8ebdf;
    border-radius: 15px;
    background: #ffffff;

    transition: 0.2s;
}

.product-card:hover {
    border-color: #d1dfbd;
    box-shadow: 0 10px 25px rgba(48, 69, 27, 0.08);
    transform: translateY(-4px);
}

.product-image-wrapper {
    position: relative;
    height: 220px;
    padding: 15px;

    background: #f7f9f3;
}

.product-image {
    width: 100%;
    height: 100%;

    object-fit: contain;
}

.discount-badge {
    position: absolute;
    top: 14px;
    left: 14px;

    padding: 7px 10px;

    border-radius: 7px;
    background: #e8f3d8;

    color: #4d7018;
    font-size: 11px;
    font-weight: 800;
}

.product-category {
    display: inline-block;
    margin-bottom: 9px;

    color: #8a9480;
    font-size: 11px;
    font-weight: 700;
}

.product-info {
    padding: 17px;
}

.product-name {
    min-height: 42px;
    margin: 0 0 12px;

    color: #303a26;
    font-size: 14px;
    font-weight: 700;
    line-height: 1.5;
}

.product-price {
    margin: 0 0 6px;

    color: #4d7018;
    font-size: 18px;
    font-weight: 800;
}

.product-old-price {
    min-height: 17px;
    margin: 0 0 12px;

    color: #a3a99a;
    font-size: 12px;
    text-decoration: line-through;
}

.product-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;

    margin-bottom: 14px;

    color: #8a9081;
    font-size: 11px;
}

.product-rating {
    color: #b58a2a;
    font-weight: 700;
}

.product-sold {
    color: #8a9081;
}

/* =====================================================
   ADD TO CART
===================================================== */

.add-cart-form {
    width: 100%;
}

.add-cart-button {
    width: 100%;
    min-height: 42px;
    padding: 11px 12px;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    border: 1px solid #d8e6c2;
    border-radius: 9px;
    background: #f0f7e4;

    color: #456817;
    font-size: 12px;
    font-weight: 800;

    cursor: pointer;
    transition: 0.2s;
}

.add-cart-button:hover {
    border-color: #4d7018;
    background: #4d7018;
    color: #ffffff;
}

.add-cart-button:disabled {
    border-color: #e1e4da;
    background: #f0f1ed;
    color: #9da394;
    cursor: not-allowed;
}

/* =====================================================
   EMPTY PRODUCT
===================================================== */

.empty-products {
    padding: 60px 20px;

    border: 1px solid #e8ebdf;
    border-radius: 15px;
    background: #ffffff;

    text-align: center;
}

.empty-products h3 {
    margin: 0 0 12px;
    color: #344421;
    font-size: 22px;
}

.empty-products p {
    margin: 0 0 20px;
    color: #8a9081;
    font-size: 14px;
}

.empty-products a {
    display: inline-block;
    padding: 12px 20px;

    border-radius: 9px;
    background: #4d7018;

    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
}

/* =====================================================
   NOTIFICATION
===================================================== */

.flash-message {
    position: fixed;
    top: 95px;
    right: 25px;
    z-index: 2000;

    max-width: 350px;
    padding: 16px 20px;

    border-radius: 12px;
    background: #ffffff;

    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);

    color: #456817;
    font-size: 14px;
    font-weight: 700;
}

.flash-message.error {
    color: #b42318;
}

/* =====================================================
   ABOUT
===================================================== */

.about-section {
    margin-bottom: 50px;
    padding: 30px;

    border: 1px solid #e8ebdf;
    border-radius: 16px;
    background: #ffffff;
}

.about-section h2 {
    margin: 0 0 12px;
    color: #344421;
    font-size: 22px;
}

.about-section p {
    max-width: 800px;
    margin: 0;

    color: #7d8573;
    font-size: 14px;
    line-height: 1.8;
}

/* =====================================================
   FOOTER
===================================================== */

.market-footer {
    padding: 30px 24px;

    border-top: 1px solid #e5e9dc;
    background: #ffffff;

    text-align: center;
}

.market-footer p {
    margin: 0;
    color: #8a9081;
    font-size: 13px;
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 1000px) {

    .product-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .service-section {
        grid-template-columns: repeat(2, 1fr);
    }

    .hero-image {
        width: 250px;
    }

}

@media (max-width: 700px) {

    .market-container {
        padding: 0 15px;
    }

    .hero-banner {
        min-height: auto;
        padding: 30px 24px;
    }

    .hero-content h1 {
        font-size: 30px;
    }

    .hero-image {
        display: none;
    }

    .category-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }

    .category-card {
        min-height: 100px;
        padding: 15px 8px;
    }

    .section-heading h2,
    .product-toolbar h2 {
        font-size: 21px;
    }

    .product-toolbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .sort-form {
        width: 100%;
    }

    .sort-form select {
        flex: 1;
        min-width: 0;
    }

    .product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .product-image-wrapper {
        height: 160px;
        padding: 10px;
    }

    .product-info {
        padding: 12px;
    }

    .product-name {
        min-height: 42px;
        font-size: 12px;
    }

    .product-price {
        font-size: 15px;
    }

    .product-meta {
        font-size: 10px;
    }

    .promo-banner {
        align-items: flex-start;
        flex-direction: column;
        padding: 25px;
    }

    .promo-banner h2 {
        font-size: 22px;
    }

    .search-form {
        gap: 8px;
    }

    .search-button {
        padding: 11px 15px;
    }

}

@media (max-width: 420px) {

    .service-section {
        gap: 10px;
    }

    .service-card {
        padding: 12px;
        gap: 9px;
    }

    .service-icon {
        width: 34px;
        height: 34px;
        font-size: 17px;
    }

    .service-card h3 {
        font-size: 11px;
    }

    .service-card p {
        font-size: 10px;
    }

    .product-image-wrapper {
        height: 135px;
    }

    .product-price {
        font-size: 14px;
    }

    .add-cart-button {
        font-size: 11px;
    }

}

    </style>

</head>

<body>

<?php include "includes/navbar.php"; ?>


<?php if ($flashMessage !== ""): ?>

    <div class="flash-message <?= htmlspecialchars($flashType) ?>">
        <?= htmlspecialchars($flashMessage) ?>
    </div>

    <script>
        setTimeout(function () {
            const message = document.querySelector(".flash-message");

            if (message) {
                message.style.transition = "opacity 0.4s";
                message.style.opacity = "0";

                setTimeout(function () {
                    message.remove();
                }, 400);
            }
        }, 3000);
    </script>

<?php endif; ?>


<!-- =====================================================
     HERO
===================================================== -->

<section class="hero-section market-container">

    <div class="hero-banner">

        <div class="hero-content">

            <span class="hero-label">
                BELIBELI MARKETPLACE
            </span>

            <h1>
                Belanja Mudah,<br>
                <span>Harga Bersahabat.</span>
            </h1>

            <p>
                Temukan berbagai produk pilihan mulai dari elektronik,
                fashion, aksesoris, hingga kebutuhan rumah tangga
                dengan harga menarik.
            </p>

            <a href="#produk" class="hero-button">
                Belanja Sekarang
                <span>→</span>
            </a>

        </div>

        <img
            src="https://images.unsplash.com/photo-1607082349566-187342175e2f?auto=format&fit=crop&w=700&q=80"
            alt="Belanja online Belibeli"
            class="hero-image"
        >

    </div>

</section>


<!-- =====================================================
     SERVICE
===================================================== -->

<section class="market-container">

    <div class="service-section">

        <div class="service-card">
            <div class="service-icon">🚚</div>
            <div>
                <h3>Pengiriman Praktis</h3>
                <p>Pesanan mudah diproses</p>
            </div>
        </div>

        <div class="service-card">
            <div class="service-icon">💳</div>
            <div>
                <h3>Pembayaran Mudah</h3>
                <p>Beragam metode pembayaran</p>
            </div>
        </div>

        <div class="service-card">
            <div class="service-icon">🛍️</div>
            <div>
                <h3>Produk Beragam</h3>
                <p>Banyak pilihan produk</p>
            </div>
        </div>

        <div class="service-card">
            <div class="service-icon">🔒</div>
            <div>
                <h3>Belanja Nyaman</h3>
                <p>Pengalaman belanja praktis</p>
            </div>
        </div>

    </div>

</section>


<!-- =====================================================
     SEARCH
===================================================== -->

<section class="search-section market-container">

    <form method="GET" action="index.php" class="search-form">

        <div class="search-input-wrapper">

            <span class="search-icon">⌕</span>

            <input
                type="text"
                name="search"
                placeholder="Cari produk yang kamu inginkan..."
                value="<?= htmlspecialchars($search) ?>"
            >

        </div>

        <?php if ($category !== ""): ?>

            <input
                type="hidden"
                name="category"
                value="<?= htmlspecialchars($category) ?>"
            >

        <?php endif; ?>

        <?php if ($sort !== "popular"): ?>

            <input
                type="hidden"
                name="sort"
                value="<?= htmlspecialchars($sort) ?>"
            >

        <?php endif; ?>

        <button type="submit" class="search-button">
            Cari
        </button>

        <?php if ($search !== "" || $category !== ""): ?>

            <a href="index.php" class="clear-search">
                Reset
            </a>

        <?php endif; ?>

    </form>

</section>


<!-- =====================================================
     CATEGORY
===================================================== -->

<section class="category-section market-container" id="kategori">

    <div class="section-heading">

        <div>
            <h2>Kategori Pilihan</h2>
            <p>Temukan produk sesuai kebutuhanmu.</p>
        </div>

    </div>

    <div class="category-grid">

        <a
            href="index.php"
            class="category-card <?= $category === "" ? "active" : "" ?>"
        >
            <span class="category-icon">🛍️</span>
            <span>Semua Produk</span>
        </a>

        <?php

        $categoryIcons = [
            "Elektronik" => "💻",
            "Fashion" => "👕",
            "Aksesoris" => "⌚",
            "Rumah Tangga" => "🏠"
        ];

        foreach ($categories as $categoryName):

            $icon = $categoryIcons[$categoryName] ?? "📦";

        ?>

            <a
                href="index.php?category=<?= urlencode($categoryName) ?>"
                class="category-card <?= $category === $categoryName ? "active" : "" ?>"
            >

                <span class="category-icon">
                    <?= $icon ?>
                </span>

                <span>
                    <?= htmlspecialchars($categoryName) ?>
                </span>

            </a>

        <?php endforeach; ?>

    </div>

</section>


<!-- =====================================================
     PROMO
===================================================== -->

<section class="promo-section market-container" id="promo">

    <div class="promo-banner">

        <div>

            <h2>Belanja Lebih Hemat di Belibeli</h2>

            <p>
                Temukan produk pilihan dengan harga menarik.
                Jangan lewatkan berbagai promo yang tersedia.
            </p>

        </div>

        <div class="promo-badge">
            SPECIAL DEAL
        </div>

    </div>

</section>


<!-- =====================================================
     PRODUCTS
===================================================== -->

<section class="product-section market-container" id="produk">

    <div class="product-toolbar">

        <div>

            <h2>
                <?php if ($search !== ""): ?>

                    Hasil Pencarian

                <?php elseif ($category !== ""): ?>

                    <?= htmlspecialchars($category) ?>

                <?php else: ?>

                    Produk Pilihan

                <?php endif; ?>
            </h2>

            <p>
                Menampilkan <?= count($filteredProducts) ?> produk
            </p>

        </div>

        <form method="GET" action="index.php" class="sort-form">

            <?php if ($search !== ""): ?>

                <input
                    type="hidden"
                    name="search"
                    value="<?= htmlspecialchars($search) ?>"
                >

            <?php endif; ?>

            <?php if ($category !== ""): ?>

                <input
                    type="hidden"
                    name="category"
                    value="<?= htmlspecialchars($category) ?>"
                >

            <?php endif; ?>

            <label for="sort">Urutkan:</label>

            <select
                name="sort"
                id="sort"
                onchange="this.form.submit()"
            >

                <option
                    value="popular"
                    <?= $sort === "popular" ? "selected" : "" ?>
                >
                    Terpopuler
                </option>

                <option
                    value="price_low"
                    <?= $sort === "price_low" ? "selected" : "" ?>
                >
                    Harga Terendah
                </option>

                <option
                    value="price_high"
                    <?= $sort === "price_high" ? "selected" : "" ?>
                >
                    Harga Tertinggi
                </option>

                <option
                    value="discount"
                    <?= $sort === "discount" ? "selected" : "" ?>
                >
                    Diskon Terbesar
                </option>

                <option
                    value="rating"
                    <?= $sort === "rating" ? "selected" : "" ?>
                >
                    Rating Tertinggi
                </option>

            </select>

        </form>

    </div>


    <?php if (empty($filteredProducts)): ?>

        <div class="empty-products">

            <h3>Produk tidak ditemukan</h3>

            <p>
                Coba gunakan kata pencarian atau kategori lainnya.
            </p>

            <a href="index.php">
                Lihat Semua Produk
            </a>

        </div>

    <?php else: ?>

        <div class="product-grid">

            <?php foreach ($filteredProducts as $product): ?>

                <?php

                $productId = (int) $product["id"];

                $productName = $product["name"];

                $productPrice = getProductPrice($product);

                $productDiscount = (float) (
                    $product["discount"] ?? 0
                );

                $productStock = (int) (
                    $product["stock"] ?? 0
                );

                $productRating = (float) (
                    $product["rating"] ?? 0
                );

                $productSold = (int) (
                    $product["sold"] ?? 0
                );

                $productImage = $product["image"] ?? "";

                ?>

                <article class="product-card">

                    <div class="product-image-wrapper">

                        <?php if ($productDiscount > 0): ?>

                            <span class="discount-badge">
                                -<?= $productDiscount ?>%
                            </span>

                        <?php endif; ?>

                        <a href="product.php?id=<?= $productId ?>"><img
                            src="<?= htmlspecialchars($productImage, ENT_QUOTES, "UTF-8") ?>"
                            alt="<?= htmlspecialchars($productName) ?>"
                            class="product-image"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='https://placehold.co/600x600/f0f3e8/66734f?text=Belibeli';"
                        ></a>

                    </div>

                    <div class="product-info">

                        <span class="product-category">
                            <?= htmlspecialchars($product["category"] ?? "Produk") ?>
                        </span>

                        <h3 class="product-name">
                            <a href="product.php?id=<?= $productId ?>"><?= htmlspecialchars($productName) ?></a>
                        </h3>

                        <p class="product-price">
                            <?= rupiahHome($productPrice) ?>
                        </p>

                        <?php if ($productDiscount > 0): ?>

                            <p class="product-old-price">
                                <?= rupiahHome($product["price"]) ?>
                            </p>

                        <?php else: ?>

                            <p class="product-old-price">
                                &nbsp;
                            </p>

                        <?php endif; ?>

                        <div class="product-meta">

                            <span class="product-rating">
                                ★ <?= number_format($productRating, 1) ?>
                            </span>

                            <span class="product-sold">
                                Terjual <?= $productSold ?>
                            </span>

                        </div>

                        <form
                            method="POST"
                            action="index.php"
                            class="add-cart-form"
                        >

                            <input
                                type="hidden"
                                name="action"
                                value="add_to_cart"
                            >

                            <input
                                type="hidden"
                                name="product_id"
                                value="<?= $productId ?>"
                            >

                            <button
                                type="submit"
                                class="add-cart-button"
                                <?= $productStock <= 0 ? "disabled" : "" ?>
                            >

                                <?php if ($productStock <= 0): ?>

                                    Stok Habis

                                <?php else: ?>

                                    🛒 Tambah ke Keranjang

                                <?php endif; ?>

                            </button>

                        </form>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>


<!-- =====================================================
     ABOUT
===================================================== -->

<section class="market-container" id="tentang">

    <div class="about-section">

        <h2>Tentang Belibeli</h2>

        <p>
            Belibeli merupakan marketplace yang menyediakan berbagai
            pilihan produk untuk kebutuhan sehari-hari. Melalui
            tampilan yang sederhana dan fitur pencarian produk,
            pengguna dapat menemukan barang yang diinginkan,
            menambahkan produk ke keranjang, dan melanjutkan
            proses belanja dengan lebih mudah.
        </p>

    </div>

</section>


<!-- =====================================================
     FOOTER
===================================================== -->

<footer class="market-footer">

    <p>
        © <?= date("Y") ?> Belibeli Marketplace.
        Semua hak dilindungi.
    </p>

</footer>

</body>
</html>

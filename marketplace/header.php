<?php
require_once __DIR__.'/config.php';
$U=me();$notif=0;$msgs=0;
if($U){$q=$pdo->prepare('SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0');$q->execute([$U['id']]);$notif=(int)$q->fetchColumn();
$q=$pdo->prepare('SELECT COUNT(*) FROM messages WHERE receiver_id=? AND is_read=0');$q->execute([$U['id']]);$msgs=(int)$q->fetchColumn();}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($title??'Belibeli')?> - Belibeli</title><link rel="stylesheet" href="style.css?v=belibeli-theme-20261204"></head><body>
<header class="nav"><div class="wrap navin"><a class="logo" href="index.php">★ Belibeli</a><nav>
<a href="index.php">Beranda</a>
<?php if($U): ?>
<?php if($U['role']==='pembeli'): ?><a href="wishlist.php">Wishlist</a><a href="cart.php">Keranjang</a><a href="orders.php">Pesanan</a><a href="profile.php">Profil</a><?php endif; ?>
<?php if($U['role']==='penjual'): ?><a href="seller_dashboard.php">Dashboard</a><a href="seller_store.php">Toko</a><a href="seller_products.php">Produk</a><a href="seller_orders.php">Pesanan</a><a href="seller_promos.php">Promo</a><a href="seller_reports.php">Laporan</a><?php endif; ?>
<?php if($U['role']==='admin'): ?><a href="admin.php">Dashboard Admin</a><?php endif; ?>
<a href="chat.php">Chat<?= $msgs?" <span class='badge'>$msgs</span>":'' ?></a><a href="notifications.php">Notifikasi<?= $notif?" <span class='badge'>$notif</span>":'' ?></a>
<a href="logout.php" class="btn sm light">Keluar (<?=e(explode(' ',$U['name'])[0])?>)</a>
<?php else: ?><a href="login.php">Masuk</a><a href="register.php" class="btn sm light">Daftar</a><?php endif; ?>
</nav></div></header><main class="wrap">
<?php if($f=flash()): ?><div class="alert"><?=e($f)?></div><?php endif; ?>

<?php
$title='Seller Centre';require 'config.php';$u=need('penjual');$s=store_of($u['id']);
if(!$s){$pdo->prepare("INSERT INTO stores(user_id,name,description,status) VALUES(?,?,?,'aktif')")->execute([$u['id'],mb_substr($u['name'].' Store',0,120),'Selamat datang di toko kami.']);go('seller_store.php');}
$stats=[];$q=$pdo->prepare('SELECT COUNT(*) FROM products WHERE store_id=?');$q->execute([$s['id']]);$stats['products']=(int)$q->fetchColumn();
$q=$pdo->prepare('SELECT COUNT(*) FROM orders WHERE store_id=?');$q->execute([$s['id']]);$stats['orders']=(int)$q->fetchColumn();
$q=$pdo->prepare("SELECT COUNT(*) FROM orders WHERE store_id=? AND status IN ('menunggu_pembayaran','menunggu_verifikasi','diproses')");$q->execute([$s['id']]);$stats['pending']=(int)$q->fetchColumn();
$q=$pdo->prepare("SELECT COALESCE(SUM(total),0) FROM orders WHERE store_id=? AND status='selesai'");$q->execute([$s['id']]);$stats['revenue']=$q->fetchColumn();
$q=$pdo->prepare('SELECT id,name,price,stock,image,is_active FROM products WHERE store_id=? ORDER BY id DESC LIMIT 5');$q->execute([$s['id']]);$latestProducts=$q->fetchAll();
$q=$pdo->prepare('SELECT code,total,status,created_at FROM orders WHERE store_id=? ORDER BY id DESC LIMIT 5');$q->execute([$s['id']]);$latestOrders=$q->fetchAll();
require 'header.php';?>
<div class="row" style="align-items:center"><div style="flex:2"><h2>Seller Centre</h2><p class="muted">Selamat datang, <?=e($s['name'])?>. Kelola toko, produk, dan pesanan Anda dari satu tempat.</p></div><div style="flex:1;text-align:right"><a class="btn" href="seller_store.php">⚙ Pengaturan Toko</a></div></div>
<div class="grid">
 <div class="card"><small class="muted">Total Produk</small><h2><?=$stats['products']?></h2><a href="seller_products.php">Kelola produk →</a></div>
 <div class="card"><small class="muted">Total Pesanan</small><h2><?=$stats['orders']?></h2><a href="seller_orders.php">Lihat pesanan →</a></div>
 <div class="card"><small class="muted">Perlu Ditangani</small><h2><?=$stats['pending']?></h2><a href="seller_orders.php">Proses pesanan →</a></div>
 <div class="card"><small class="muted">Penjualan Selesai</small><h2><?=rp($stats['revenue'])?></h2><a href="seller_reports.php">Lihat laporan →</a></div>
</div>
<div class="card"><h3>Menu Toko</h3><div class="row"><a class="btn" href="seller_products.php">＋ Tambah / Kelola Produk</a><a class="btn" href="seller_orders.php">Kelola Pesanan</a><a class="btn" href="seller_promos.php">Buat Promo</a><a class="btn" href="seller_reports.php">Laporan Penjualan</a></div></div>
<div class="row"><section class="card" style="flex:2"><h3>Produk Terbaru</h3><?php if(!$latestProducts):?><p class="muted">Belum ada produk. Tambahkan produk pertama agar dapat tampil di halaman pembeli.</p><a class="btn" href="seller_products.php">Tambah Produk Pertama</a><?php else:?><table><tr><th>Produk</th><th>Harga</th><th>Stok</th><th>Status</th></tr><?php foreach($latestProducts as $p):?><tr><td><img src="<?=img($p['image'])?>" alt="" style="width:42px;height:42px;object-fit:cover;vertical-align:middle;border-radius:6px"> <?=e($p['name'])?></td><td><?=rp($p['price'])?></td><td><?=$p['stock']?></td><td><?=$p['is_active']?'Tayang':'Disembunyikan'?></td></tr><?php endforeach;?></table><?php endif;?></section>
<section class="card" style="flex:1"><h3>Pesanan Terbaru</h3><?php if(!$latestOrders):?><p class="muted">Belum ada pesanan masuk.</p><?php else:?><?php foreach($latestOrders as $o):?><p><b><?=e($o['code'])?></b><br><?=rp($o['total'])?><br><span class="tag"><?=e(str_replace('_',' ',$o['status']))?></span></p><hr><?php endforeach;?><a href="seller_orders.php">Semua pesanan →</a><?php endif;?></section></div>
<?php require 'footer.php';?>

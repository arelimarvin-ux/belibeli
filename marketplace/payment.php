<?php
$title='Pembayaran QRIS'; require 'config.php'; $u=need('pembeli');
$ids=[]; if(isset($_GET['batch']))$ids=array_values(array_unique(array_filter(array_map('intval',explode(',',$_GET['batch']))))); if(!$ids&&isset($_GET['order']))$ids=[(int)$_GET['order']]; if(!$ids)go('orders.php');
$marks=implode(',',array_fill(0,count($ids),'?'));
$q=$pdo->prepare("SELECT o.*,p.status pay_status,p.method,p.proof,p.amount FROM orders o JOIN payments p ON p.order_id=o.id WHERE o.id IN ($marks) AND o.buyer_id=? ORDER BY o.id");$q->execute([...$ids,$u['id']]);$orders=$q->fetchAll();if(!$orders){http_response_code(404);exit('Pesanan tidak ditemukan.');}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $oid=(int)($_POST['order_id']??0);$allowed=array_map('intval',array_column($orders,'id'));
  if(!in_array($oid,$allowed,true))$error='Pesanan tidak valid.';
  else{$proof=upload($_FILES['proof']??null);if(!$proof)$error='Unggah bukti pembayaran berupa JPG, PNG, atau WEBP maksimal 3 MB.';else{
    $q=$pdo->prepare("SELECT o.id,o.status,p.status pay_status FROM orders o JOIN payments p ON p.order_id=o.id WHERE o.id=? AND o.buyer_id=?");$q->execute([$oid,$u['id']]);$check=$q->fetch();
    if(!$check||in_array($check['status'],['diproses','dikirim','selesai','dibatalkan'],true))$error='Pesanan ini tidak dapat menerima bukti pembayaran lagi.';
    else{$pdo->prepare("UPDATE payments SET proof=?,status='pending',paid_at=NOW() WHERE order_id=?")->execute([$proof,$oid]);$pdo->prepare("UPDATE orders SET status='menunggu_verifikasi' WHERE id=?")->execute([$oid]);foreach($pdo->query("SELECT id FROM users WHERE role='admin' AND is_active=1") as $admin){notify((int)$admin['id'],'Bukti pembayaran QRIS baru','Pesanan #'.$oid,'admin.php?tab=payments');}flash('Bukti pembayaran berhasil dikirim dan menunggu verifikasi admin.');go('payment.php?batch='.implode(',',$ids));}
  }}
}
require 'header.php'; ?>
<h2>Pembayaran QRIS</h2><div class="alert">QRIS sekarang ditampilkan dari masing-masing produk yang diunggah penjual. Periksa nama produk dan nominal sebelum membayar. Pembayaran masih menggunakan QRIS statis: setelah membayar, unggah bukti untuk diverifikasi admin.</div>
<?php if($error): ?><div class="alert"><?=e($error)?></div><?php endif; ?>
<?php foreach($orders as $o): ?>
<div class="card"><h3><?=e($o['code'])?> · <?=e(str_replace('_',' ',$o['status']))?></h3><p>Jumlah pesanan: <b class="price"><?=rp($o['amount'])?></b></p>
<?php $it=$pdo->prepare('SELECT oi.product_name,oi.price,oi.qty,p.qris_image FROM order_items oi LEFT JOIN products p ON p.id=oi.product_id WHERE oi.order_id=?');$it->execute([$o['id']]);$orderItems=$it->fetchAll(); ?>
<div class="row">
<?php foreach($orderItems as $item): ?><div class="card" style="flex:1;min-width:220px"><b><?=e($item['product_name'])?></b><p>Bayar untuk <?= (int)$item['qty']?> × <?=rp($item['price'])?>: <b class="price"><?=rp($item['price']*$item['qty'])?></b></p><?php if(!empty($item['qris_image'])): ?><img src="<?=img($item['qris_image'])?>" alt="QRIS <?=e($item['product_name'])?>" style="display:block;width:230px;max-width:100%;margin:10px auto;border:1px solid #d6dcc4;border-radius:12px;padding:8px"><?php else: ?><p style="color:#a33">Penjual belum menyediakan QRIS untuk produk ini. Hubungi penjual sebelum membayar.</p><?php endif; ?></div><?php endforeach; ?>
</div>
<?php if($o['pay_status']==='verified'): ?><span class="tag">Pembayaran terverifikasi</span><?php elseif($o['status']==='menunggu_verifikasi' && $o['pay_status']!=='rejected'): ?><p class="tag">Bukti sudah dikirim — menunggu verifikasi admin</p><?php else: ?><form method="post" enctype="multipart/form-data"><?=csrf_field()?><input type="hidden" name="order_id" value="<?=$o['id']?>"><label>Unggah bukti pembayaran untuk pesanan ini</label><input type="file" name="proof" accept="image/jpeg,image/png,image/webp" required><small class="muted">JPG, PNG, WEBP · Maksimal 3 MB</small><br><button class="btn">Kirim Bukti Pembayaran</button></form><?php endif; ?></div>
<?php endforeach; ?><?php require 'footer.php'; ?>
<?php
$title='Checkout';require 'config.php';$u=need('pembeli');
$q=$pdo->prepare("SELECT c.qty,p.id product_id,p.name,p.price,p.stock,p.image,p.qris_image,p.store_id,s.name store_name FROM cart_items c JOIN products p ON p.id=c.product_id JOIN stores s ON s.id=p.store_id WHERE c.user_id=? AND p.is_active=1 AND s.status='aktif' ORDER BY s.id");$q->execute([$u['id']]);$items=$q->fetchAll();
if(!$items){flash('Keranjang kosong atau produk tidak tersedia.');go('cart.php');}
foreach($items as $it){if(empty($it['qris_image'])){flash('Produk '. $it['name'] .' belum memiliki QRIS. Minta penjual melengkapi QRIS pada produk tersebut.');go('cart.php');}}
$total=0;foreach($items as $it){$total+=(float)$it['price']*(int)$it['qty'];}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $recipient=trim($_POST['recipient_name']??'');$phone=trim($_POST['phone']??'');$address=trim($_POST['shipping_address']??'');
  if($recipient===''||$phone===''||$address==='')$error='Nama penerima, nomor telepon, dan alamat wajib diisi.';
  else{
    try{$pdo->beginTransaction();$orderIds=[];
      foreach($items as $it){
        if((int)$it['qty']>(int)$it['stock'])throw new RuntimeException('Stok produk '.$it['name'].' tidak mencukupi.');
        $itemTotal=(float)$it['price']*(int)$it['qty'];
        $code='BB'.date('ymd').strtoupper(bin2hex(random_bytes(3)));
        $shipAddress="Penerima: $recipient\nTelepon: $phone\nAlamat: $address";
        $pdo->prepare("INSERT INTO orders(code,buyer_id,store_id,total,shipping_address,status) VALUES(?,?,?,?,?,'menunggu_pembayaran')")->execute([$code,$u['id'],$it['store_id'],$itemTotal,$shipAddress]);
        $oid=(int)$pdo->lastInsertId();$orderIds[]=$oid;
        $pdo->prepare('INSERT INTO order_items(order_id,product_id,product_name,price,qty) VALUES(?,?,?,?,?)')->execute([$oid,$it['product_id'],$it['name'],$it['price'],$it['qty']]);
        $stockUpdate=$pdo->prepare('UPDATE products SET stock=stock-? WHERE id=? AND stock>=?');$stockUpdate->execute([$it['qty'],$it['product_id'],$it['qty']]);
        if($stockUpdate->rowCount()!==1)throw new RuntimeException('Stok produk '.$it['name'].' baru saja berubah. Silakan ulangi checkout.');
        $pdo->prepare("INSERT INTO payments(order_id,method,amount,status) VALUES(?,'qris',?,'pending')")->execute([$oid,$itemTotal]);
      }
      $pdo->prepare('DELETE FROM cart_items WHERE user_id=?')->execute([$u['id']]);$pdo->commit();go('payment.php?order='.$orderIds[0].'&batch='.implode(',',$orderIds));
    }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$error=$e instanceof RuntimeException?$e->getMessage():'Checkout gagal. Silakan coba kembali.';error_log('Checkout Belibeli: '.$e->getMessage());}
  }
}
require 'header.php';?>
<h2>Checkout</h2><div class="row"><section class="card" style="flex:2"><h3>Alamat Pengiriman</h3><?php if($error):?><div class="alert"><?=e($error)?></div><?php endif;?><form method="post"><?=csrf_field()?><label>Nama penerima</label><input name="recipient_name" value="<?=e($u['name'])?>" required><label>Nomor telepon</label><input name="phone" value="<?=e($u['phone']??'')?>" required><label>Alamat lengkap</label><textarea name="shipping_address" required><?=e($u['address']??'')?></textarea><h3>Produk yang dibeli</h3><?php foreach($items as $it):?><p><?=e($it['name'])?> × <?= (int)$it['qty']?> — <b><?=rp($it['price']*$it['qty'])?></b><br><small class="muted">Toko: <?=e($it['store_name'])?></small></p><?php endforeach;?><button class="btn">Buat Pesanan & Lanjut Bayar QRIS</button></form></section><aside class="card" style="flex:1"><h3>Ringkasan</h3><p>Total produk <b><?=rp($total)?></b></p><hr><h2 class="price"><?=rp($total)?></h2><p class="muted">Setiap produk dibuat sebagai pesanan terpisah agar QRIS dan bukti pembayaran masing-masing produk dapat diverifikasi dengan tepat.</p></aside></div><?php require 'footer.php';?>

<?php
$title='Produk Saya'; require 'config.php'; $u=need('penjual'); $s=store_of($u['id']);
if(!$s){flash('Lengkapi profil toko terlebih dahulu.');go('seller_store.php');}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['act']??'')==='delete'){
  $pdo->prepare('DELETE FROM products WHERE id=? AND store_id=?')->execute([(int)$_POST['id'],$s['id']]);
  flash('Produk dihapus.'); go('seller_products.php');
}
if($_SERVER['REQUEST_METHOD']==='POST'){
  $id=(int)($_POST['id']??0); $name=trim($_POST['name']??''); $description=trim($_POST['description']??'');
  $category=(int)($_POST['category_id']??0); $price=(int)($_POST['price']??0); $stock=(int)($_POST['stock']??0);
  $image=upload($_FILES['image']??null); $qris=upload($_FILES['qris_image']??null);
  if($name==='' || $price<0 || $stock<0){$error='Lengkapi nama produk, harga, dan stok dengan benar.';}
  elseif(!$id && !$image){$error='Foto produk wajib diunggah (JPG, PNG, WEBP maksimal 3 MB).';}
  elseif(!$id && !$qris){$error='QRIS pembayaran produk wajib diunggah (JPG, PNG, WEBP maksimal 3 MB).';}
  elseif(isset($_FILES['image']) && $_FILES['image']['error']!==UPLOAD_ERR_NO_FILE && !$image){$error='Foto produk tidak valid. Gunakan JPG, PNG, atau WEBP maksimal 3 MB.';}
  elseif(isset($_FILES['qris_image']) && $_FILES['qris_image']['error']!==UPLOAD_ERR_NO_FILE && !$qris){$error='Gambar QRIS tidak valid. Gunakan JPG, PNG, atau WEBP maksimal 3 MB.';}
  else{
    if($id){
      $sql='UPDATE products SET name=?,category_id=?,description=?,price=?,stock=?,image=COALESCE(?,image),qris_image=COALESCE(?,qris_image) WHERE id=? AND store_id=?';
      $pdo->prepare($sql)->execute([$name,$category?:null,$description,$price,$stock,$image,$qris,$id,$s['id']]);
    }else{
      $pdo->prepare('INSERT INTO products(store_id,category_id,name,description,price,stock,image,qris_image) VALUES(?,?,?,?,?,?,?,?)')->execute([$s['id'],$category?:null,$name,$description,$price,$stock,$image,$qris]);
    }
    flash('Produk dan QRIS pembayaran berhasil disimpan.'); go('seller_products.php');
  }
}
$edit=null; if(isset($_GET['edit'])){ $q=$pdo->prepare('SELECT * FROM products WHERE id=? AND store_id=?'); $q->execute([(int)$_GET['edit'],$s['id']]); $edit=$q->fetch(); }
$cats=$pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll(); $list=$pdo->prepare('SELECT * FROM products WHERE store_id=? ORDER BY id DESC'); $list->execute([$s['id']]);
require 'header.php'; ?>
<div class="row">
<div class="card" style="flex:1;min-width:300px"><h3><?= $edit?'Edit':'Tambah' ?> Produk</h3>
<?php if($error): ?><div class="alert"><?=e($error)?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data"><?=csrf_field()?>
<input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>">
<label>Nama Produk</label><input name="name" value="<?=e($edit['name']??'')?>" required>
<label>Kategori</label><select name="category_id"><option value="">Pilih kategori</option><?php foreach($cats as $c): ?><option value="<?=$c['id']?>" <?=($edit['category_id']??0)==$c['id']?'selected':''?>><?=e($c['name'])?></option><?php endforeach; ?></select>
<label>Harga (Rp)</label><input type="number" name="price" min="0" value="<?=e($edit['price']??'')?>" required>
<label>Stok</label><input type="number" name="stock" min="0" value="<?=e($edit['stock']??'')?>" required>
<label>Deskripsi</label><textarea name="description"><?=e($edit['description']??'')?></textarea>
<label>Foto Produk <?= $edit?'(opsional jika tidak diganti)':'*' ?></label><input type="file" name="image" accept="image/jpeg,image/png,image/webp" <?=$edit?'':'required'?>><small class="muted">JPG, PNG, WEBP · Maksimal 3 MB</small>
<label>QRIS Pembayaran Produk <?= $edit?'(opsional jika tidak diganti)':'*' ?></label><input type="file" name="qris_image" accept="image/jpeg,image/png,image/webp" <?=$edit?'':'required'?>><small class="muted">Unggah QRIS milik penjual untuk menerima pembayaran produk ini. JPG, PNG, WEBP · Maksimal 3 MB.</small>
<?php if(!empty($edit['qris_image'])): ?><p><small>QRIS saat ini:</small><br><img src="<?=img($edit['qris_image'])?>" alt="QRIS produk" style="width:150px;max-width:100%;border:1px solid #d6dcc4;border-radius:10px;padding:6px"></p><?php endif; ?>
<br><button class="btn">Simpan Produk</button> <?php if($edit): ?><a class="btn light" href="seller_products.php">Batal</a><?php endif; ?></form></div>
<div style="flex:2;min-width:320px"><div class="card"><h3>Daftar Produk</h3><div style="overflow-x:auto"><table><tr><th>Foto</th><th>Produk</th><th>Harga</th><th>Stok</th><th>QRIS</th><th>Aksi</th></tr>
<?php foreach($list as $p): ?><tr><td><img src="<?=img($p['image'])?>" width="60" alt=""></td><td><?=e($p['name'])?></td><td><?=rp($p['price'])?></td><td><?=$p['stock']?></td><td><?=!empty($p['qris_image'])?'<span class="tag">Tersedia</span>':'<span class="tag">Belum ada</span>'?></td><td><a href="?edit=<?=$p['id']?>">Edit</a> · <form method="post" style="display:inline" onsubmit="return confirm('Hapus produk?')"><?=csrf_field()?><input type="hidden" name="id" value="<?=$p['id']?>"><button class="btn sm red" name="act" value="delete">Hapus</button></form></td></tr><?php endforeach; ?></table></div></div></div></div>
<?php require 'footer.php'; ?>
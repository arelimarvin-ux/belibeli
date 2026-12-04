<?php
$title='Pengaturan Toko';require 'config.php';$u=need('penjual');$s=store_of($u['id']);
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=trim($_POST['name']??'');$description=trim($_POST['description']??'');$address=trim($_POST['address']??'');
  if($name===''){flash('Nama toko wajib diisi.');go('seller_store.php');}
  $logo=upload($_FILES['logo']??null) ?: ($s['logo']??null);$banner=upload($_FILES['banner']??null) ?: ($s['banner']??null);
  if($s){$pdo->prepare('UPDATE stores SET name=?,description=?,address=?,logo=?,banner=? WHERE id=? AND user_id=?')->execute([$name,$description,$address,$logo,$banner,$s['id'],$u['id']]);}
  else{$pdo->prepare("INSERT INTO stores(user_id,name,description,address,logo,banner,status) VALUES(?,?,?,?,?,?,'aktif')")->execute([$u['id'],$name,$description,$address,$logo,$banner]);}
  flash('Profil toko berhasil disimpan.');go('seller_store.php');
}
$s=store_of($u['id']) ?: ['id'=>0,'name'=>$u['name'].' Store','description'=>'','address'=>'','logo'=>null,'banner'=>null];
require 'header.php';?>
<div class="banner" style="background-image:url('<?=img($s['banner'])?>')"></div><div class="card form" style="max-width:720px"><h2>Pengaturan Toko</h2><p class="muted">Lengkapi informasi toko agar tampil pada halaman pembeli.</p><form method="post" enctype="multipart/form-data"><?=csrf_field()?><label>Logo toko</label><input type="file" name="logo" accept=".jpg,.jpeg,.png,.webp"><label>Banner toko</label><input type="file" name="banner" accept=".jpg,.jpeg,.png,.webp"><label>Nama toko</label><input name="name" value="<?=e($s['name'])?>" maxlength="120" required><label>Deskripsi</label><textarea name="description"><?=e($s['description'])?></textarea><label>Alamat toko</label><input name="address" value="<?=e($s['address'])?>"><br><button class="btn">Simpan</button></form></div><?php require 'footer.php';?>
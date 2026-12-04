<?php $title='Notifikasi'; require 'config.php'; $u=need();
$st=$pdo->prepare('SELECT * FROM notifications WHERE user_id=? ORDER BY id DESC LIMIT 50'); $st->execute([$u['id']]); $list=$st->fetchAll();
$pdo->prepare('UPDATE notifications SET is_read=1 WHERE user_id=?')->execute([$u['id']]);
require 'header.php'; ?>
<h2>Notifikasi</h2><table><?php foreach($list as $n): ?>
<tr class="<?= $n['is_read']?'':'unread' ?>"><td><b><?= e($n['title']) ?></b><br><?= e($n['body']) ?><br><small class="muted"><?= $n['created_at'] ?></small></td><td><?php if($n['link']): ?><a href="<?= e($n['link']) ?>">Buka</a><?php endif; ?></td></tr>
<?php endforeach; if(!$list) echo '<tr><td class="muted">Belum ada notifikasi.</td></tr>'; ?></table>
<?php require 'footer.php'; ?>

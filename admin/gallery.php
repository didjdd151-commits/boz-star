<?php require __DIR__.'/auth.php'; require __DIR__.'/../config/db.php'; $rows=$pdo->query('SELECT id,file_path,caption FROM images ORDER BY id DESC')->fetchAll(); ?>
<!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Galeri Yönetimi • BOZ STAR</title><link rel="stylesheet" href="/admin/css/admin.css"></head><body>
<div class="topbar"><div class="brand">BOZ STAR • Galeri</div><div class="nav"><a href="/admin/dashboard.php">Panel</a><a href="/admin/contacts.php">İletişim</a><a href="/admin/banner.php">Banner</a><a href="/admin/logout.php">Çıkış</a></div></div>
<div class="wrap">
<div class="panel"><h2>Yeni Resim Ekle</h2>
<form action="/admin/process_image.php" method="post" enctype="multipart/form-data">
<input type="hidden" name="action" value="create">
<input type="file" name="image" accept="image/*" required>
<input type="text" name="caption" placeholder="Açıklama">
<button type="submit">Kaydet</button>
</form></div>
<div class="panel"><h2>Mevcut Resimler</h2>
<div class="grid">
<?php foreach($rows as $r){ ?>
<div class="item">
<img src="<?php echo '/uploads/'.basename($r['file_path']) ?>" alt="">
<form action="/admin/process_image.php" method="post" enctype="multipart/form-data">
<input type="hidden" name="action" value="update">
<input type="hidden" name="id" value="<?php echo $r['id'] ?>">
<input type="text" name="caption" value="<?php echo htmlspecialchars($r['caption']) ?>" placeholder="Açıklama">
<input type="file" name="image" accept="image/*">
<button type="submit">Güncelle</button>
</form>
<form action="/admin/process_image.php" method="post" onsubmit="return confirm('Silinsin mi?')">
<input type="hidden" name="action" value="delete">
<input type="hidden" name="id" value="<?php echo $r['id'] ?>">
<button type="submit">Sil</button>
</form>
</div>
<?php } ?>
</div></div>
</div>
</body></html>

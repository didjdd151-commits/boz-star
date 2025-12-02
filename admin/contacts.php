<?php require __DIR__.'/auth.php'; require __DIR__.'/../config/db.php'; $rows=$pdo->query('SELECT id,type,value FROM contacts ORDER BY id DESC')->fetchAll(); ?>
<!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>İletişim Yönetimi • BOZ STAR</title><link rel="stylesheet" href="/admin/css/admin.css"></head><body>
<div class="topbar"><div class="brand">BOZ STAR • İletişim</div><div class="nav"><a href="/admin/dashboard.php">Panel</a><a href="/admin/gallery.php">Galeri</a><a href="/admin/banner.php">Banner</a><a href="/admin/logout.php">Çıkış</a></div></div>
<div class="wrap">
<div class="panel"><h2>Yeni İletişim Bilgisi</h2>
<form action="/admin/process_contact.php" method="post">
<input type="hidden" name="action" value="create">
<select name="type" required>
<option value="whatsapp">WhatsApp</option>
<option value="phone">Telefon</option>
</select>
<input type="text" name="value" placeholder="Numara" required>
<button type="submit">Ekle</button>
</form></div>
<div class="panel"><h2>Mevcut Bilgiler</h2>
<div class="grid">
<?php foreach($rows as $r){ ?>
<div class="item">
<form action="/admin/process_contact.php" method="post">
<input type="hidden" name="action" value="update">
<input type="hidden" name="id" value="<?php echo $r['id'] ?>">
<select name="type">
<option value="whatsapp" <?php echo $r['type']==='whatsapp'?'selected':'' ?>>WhatsApp</option>
<option value="phone" <?php echo $r['type']==='phone'?'selected':'' ?>>Telefon</option>
</select>
<input type="text" name="value" value="<?php echo htmlspecialchars($r['value']) ?>">
<button type="submit">Güncelle</button>
</form>
<form action="/admin/process_contact.php" method="post" onsubmit="return confirm('Silinsin mi?')">
<input type="hidden" name="action" value="delete">
<input type="hidden" name="id" value="<?php echo $r['id'] ?>">
<button type="submit">Sil</button>
</form>
</div>
<?php } ?>
</div></div>
</div>
</body></html>

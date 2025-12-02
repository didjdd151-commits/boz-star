<?php require __DIR__.'/auth.php'; require __DIR__.'/../config/db.php'; $stmt=$pdo->prepare('SELECT v FROM settings WHERE k=?'); $stmt->execute(['banner_text']); $row=$stmt->fetch(); $text=$row? $row['v'] : ''; ?>
<!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Banner Metni • BOZ STAR</title><link rel="stylesheet" href="/admin/css/admin.css"></head><body>
<div class="topbar"><div class="brand">BOZ STAR • Banner</div><div class="nav"><a href="/admin/dashboard.php">Panel</a><a href="/admin/gallery.php">Galeri</a><a href="/admin/contacts.php">İletişim</a><a href="/admin/logout.php">Çıkış</a></div></div>
<div class="wrap">
<div class="panel"><h2>Banner Metnini Değiştir</h2>
<form action="/admin/process_banner.php" method="post">
<input type="text" name="text" value="<?php echo htmlspecialchars($text) ?>" placeholder="Banner metni" required>
<button type="submit">Kaydet</button>
</form></div>
</div>
</body></html>

<?php
session_start();
require __DIR__.'/../config/setup.php';
if(isset($_SESSION['admin_id'])){header('Location: /admin/dashboard.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  require __DIR__.'/../config/db.php';
  $u=trim($_POST['username']??'');
  $p=trim($_POST['password']??'');
  $stmt=$pdo->prepare('SELECT id,password FROM admins WHERE username=?');
  $stmt->execute([$u]);
  $row=$stmt->fetch();
  if($row&&password_verify($p,$row['password'])){
    $_SESSION['admin_id']=$row['id'];
    $_SESSION['admin_user']=$u;
    header('Location: /admin/dashboard.php');
    exit;
  }else{$error='Hatalı giriş';}
}
?>
<!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Giriş • BOZ STAR</title><link rel="stylesheet" href="/admin/css/admin.css"></head><body>
<div class="login"><div class="login-card"><h1>BOZ STAR • Admin</h1><form method="post"><input name="username" placeholder="Kullanıcı adı" required><input type="password" name="password" placeholder="Şifre" required><button type="submit">Giriş</button></form><div class="error"><?php echo htmlspecialchars($error) ?></div></div></div>
</body></html>

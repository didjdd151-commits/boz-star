<?php
require __DIR__.'/auth.php';
require __DIR__.'/../config/db.php';
$t=trim($_POST['text']??'');
if($t!==''){
  $stmt=$pdo->prepare('INSERT INTO settings(k,v) VALUES(?,?) ON DUPLICATE KEY UPDATE v=VALUES(v)');
  $stmt->execute(['banner_text',$t]);
}
header('Location: /admin/banner.php');

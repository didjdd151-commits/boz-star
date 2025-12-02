<?php
require __DIR__.'/auth.php';
require __DIR__.'/../config/db.php';
$action=$_POST['action']??'';
if($action==='create'){
  if(isset($_FILES['image'])&&$_FILES['image']['error']===UPLOAD_ERR_OK){
    $ext=strtolower(pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION));
    $name=bin2hex(random_bytes(8)).'.'.$ext;
    $dir=__DIR__.'/../uploads';
    if(!is_dir($dir))mkdir($dir,0777,true);
    $path=$dir.'/'.$name;
    move_uploaded_file($_FILES['image']['tmp_name'],$path);
    $cap=trim($_POST['caption']??'');
    $stmt=$pdo->prepare('INSERT INTO images(file_path,caption) VALUES(?,?)');
    $stmt->execute([$path,$cap]);
  }
  header('Location: /admin/gallery.php');exit;
}
if($action==='update'){
  $id=(int)($_POST['id']??0);
  $cap=trim($_POST['caption']??'');
  $stmt=$pdo->prepare('SELECT file_path FROM images WHERE id=?');
  $stmt->execute([$id]);
  $row=$stmt->fetch();
  if(!$row){header('Location: /admin/gallery.php');exit;}
  $path=$row['file_path'];
  if(isset($_FILES['image'])&&$_FILES['image']['error']===UPLOAD_ERR_OK){
    $ext=strtolower(pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION));
    $name=bin2hex(random_bytes(8)).'.'.$ext;
    $dir=__DIR__.'/../uploads';
    if(!is_dir($dir))mkdir($dir,0777,true);
    $new=$dir.'/'.$name;
    move_uploaded_file($_FILES['image']['tmp_name'],$new);
    if(is_file($path))@unlink($path);
    $path=$new;
  }
  $stmt=$pdo->prepare('UPDATE images SET file_path=?,caption=? WHERE id=?');
  $stmt->execute([$path,$cap,$id]);
  header('Location: /admin/gallery.php');exit;
}
if($action==='delete'){
  $id=(int)($_POST['id']??0);
  $stmt=$pdo->prepare('SELECT file_path FROM images WHERE id=?');
  $stmt->execute([$id]);
  $row=$stmt->fetch();
  if($row){$path=$row['file_path'];if(is_file($path))@unlink($path);$pdo->prepare('DELETE FROM images WHERE id=?')->execute([$id]);}
  header('Location: /admin/gallery.php');exit;
}
header('Location: /admin/gallery.php');

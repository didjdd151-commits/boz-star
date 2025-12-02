<?php
require __DIR__.'/auth.php';
require __DIR__.'/../config/db.php';
$a=$_POST['action']??'';
if($a==='create'){
  $t=$_POST['type']??'';$v=trim($_POST['value']??'');
  if($t&&$v){$pdo->prepare('INSERT INTO contacts(type,value) VALUES(?,?)')->execute([$t,$v]);}
  header('Location: /admin/contacts.php');exit;
}
if($a==='update'){
  $id=(int)($_POST['id']??0);$t=$_POST['type']??'';$v=trim($_POST['value']??'');
  $pdo->prepare('UPDATE contacts SET type=?,value=? WHERE id=?')->execute([$t,$v,$id]);
  header('Location: /admin/contacts.php');exit;
}
if($a==='delete'){
  $id=(int)($_POST['id']??0);
  $pdo->prepare('DELETE FROM contacts WHERE id=?')->execute([$id]);
  header('Location: /admin/contacts.php');exit;
}
header('Location: /admin/contacts.php');

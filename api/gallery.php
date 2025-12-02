<?php
require __DIR__.'/../config/db.php';
$rows=$pdo->query('SELECT id,file_path,caption FROM images ORDER BY id DESC')->fetchAll();
$base=rtrim(APP_BASE_URL,'/');
$data=[];
foreach($rows as $r){
  $data[]=['id'=>$r['id'],'url'=>$base.'/uploads/'.basename($r['file_path']),'caption'=>$r['caption']];
}
header('Content-Type: application/json');
echo json_encode($data);

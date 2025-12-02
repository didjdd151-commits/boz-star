<?php
require __DIR__.'/../config/db.php';
$stmt=$pdo->prepare('SELECT v FROM settings WHERE k=?');
$stmt->execute(['banner_text']);
$row=$stmt->fetch();
header('Content-Type: application/json');
echo json_encode(['text'=>$row? $row['v'] : 'BOZ STAR']);

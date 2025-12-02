<?php
require __DIR__.'/../config/db.php';
$rows=$pdo->query('SELECT id,type,value FROM contacts ORDER BY id DESC')->fetchAll();
header('Content-Type: application/json');
echo json_encode($rows);

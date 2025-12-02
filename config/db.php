<?php
require __DIR__.'/env.php';
$dsn='mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4';
$options=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC];
try{$pdo=new PDO($dsn,DB_USER,DB_PASS,$options);}catch(PDOException $e){$tmp=new PDO('mysql:host='.DB_HOST.';charset=utf8mb4',DB_USER,DB_PASS,$options);$tmp->exec("CREATE DATABASE IF NOT EXISTS `".DB_NAME."` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");$pdo=new PDO($dsn,DB_USER,DB_PASS,$options);} 

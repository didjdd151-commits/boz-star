<?php
require __DIR__.'/db.php';
$pdo->exec("CREATE TABLE IF NOT EXISTS admins (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(64) UNIQUE, password VARCHAR(255)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$pdo->exec("CREATE TABLE IF NOT EXISTS images (id INT AUTO_INCREMENT PRIMARY KEY, file_path VARCHAR(255), caption VARCHAR(255)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$pdo->exec("CREATE TABLE IF NOT EXISTS contacts (id INT AUTO_INCREMENT PRIMARY KEY, type VARCHAR(16), value VARCHAR(64)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$pdo->exec("CREATE TABLE IF NOT EXISTS settings (k VARCHAR(64) PRIMARY KEY, v TEXT) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$stmt=$pdo->prepare('SELECT COUNT(*) c FROM admins');
$stmt->execute();
$count=$stmt->fetch()['c']??0;
if(!$count){
  $hash=password_hash('admin123',PASSWORD_DEFAULT);
  $stmt=$pdo->prepare('INSERT INTO admins(username,password) VALUES(?,?)');
  $stmt->execute(['admin',$hash]);
}
$stmt=$pdo->prepare('SELECT v FROM settings WHERE k=?');
$stmt->execute(['banner_text']);
$exists=$stmt->fetch();
if(!$exists){
  $stmt=$pdo->prepare('INSERT INTO settings(k,v) VALUES(?,?)');
  $stmt->execute(['banner_text','BOZ STAR — Çelik Yapı Çözümleri']);
}

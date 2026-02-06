<?php
$pdo = new PDO(
 "mysql:host=127.0.0.1;dbname=testdb;charset=utf8mb4",
 "admin","RaSk#5170"
);

$stmt = $pdo->prepare("UPDATE notes SET deleted=1 WHERE id=?");
$stmt->execute([$_POST['id']]);

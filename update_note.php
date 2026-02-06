<?php
$pdo = new PDO(
 "mysql:host=127.0.0.1;dbname=testdb;charset=utf8mb4",
 "admin","RaSk#5170"
);

$allowed = ['title','content'];
if (!in_array($_POST['field'],$allowed)) exit;

$stmt = $pdo->prepare(
 "UPDATE notes SET {$_POST['field']}=? WHERE id=?"
);
$stmt->execute([$_POST['value'], $_POST['id']]);

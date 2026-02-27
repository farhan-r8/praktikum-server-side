<?php
require 'config.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT status FROM products WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

$newStatus = ($data['status'] == 'Aktif') ? 'Nonaktif' : 'Aktif';

$stmt = $pdo->prepare("UPDATE products SET status=? WHERE id=?");
$stmt->execute([$newStatus, $id]);

header("Location: index.php");
exit;
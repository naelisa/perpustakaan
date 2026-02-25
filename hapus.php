<?php
require 'connection.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM buku WHERE id_buku = ?");
if ($stmt->execute([$id])) {
    header("Location: buku.php");
    exit;
}
?>
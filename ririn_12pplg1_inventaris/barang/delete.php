<?php
include '../config/db.php';
$id = $_GET['id'];

$conn->query("DELETE FROM barang WHERE id=$id");
echo "<script>alert('Barang berhasil dihapus'); window.location='index.php';</script>";
?>

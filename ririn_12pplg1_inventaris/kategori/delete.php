<?php
include '../config/db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM kategori WHERE id=$id");
echo "<script>alert('Kategori berhasil dihapus'); window.location='index.php';</script>";
?>

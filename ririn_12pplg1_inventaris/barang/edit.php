<?php
include '../config/db.php';
$id = $_GET['id'];

$barang = $conn->query("SELECT * FROM barang WHERE id=$id")->fetch_assoc();
$kategori = $conn->query("SELECT * FROM kategori");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama_barang'];
    $kategori_id = $_POST['kategori_id'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $tanggal = $_POST['tanggal_masuk'];

    $sql = "UPDATE barang SET 
            nama_barang='$nama',
            kategori_id='$kategori_id',
            stok='$stok',
            harga='$harga',
            tanggal_masuk='$tanggal'
            WHERE id=$id";
    if ($conn->query($sql)) {
        echo "<script>alert('Barang berhasil diperbarui'); window.location='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Barang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h2>Edit Barang</h2>
  <form method="POST">
    <div class="mb-3">
      <label>Nama Barang</label>
      <input type="text" name="nama_barang" class="form-control" value="<?= $barang['nama_barang'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Kategori</label>
      <select name="kategori_id" class="form-select" required>
        <?php while ($row = $kategori->fetch_assoc()): ?>
          <option value="<?= $row['id'] ?>" <?= $row['id'] == $barang['kategori_id'] ? 'selected' : '' ?>>
            <?= $row['nama_kategori'] ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Stok</label>
      <input type="number" name="stok" class="form-control" value="<?= $barang['stok'] ?>" required min="0">
    </div>
    <div class="mb-3">
      <label>Harga</label>
      <input type="number" name="harga" class="form-control" value="<?= $barang['harga'] ?>" required min="0">
    </div>
    <div class="mb-3">
      <label>Tanggal Masuk</label>
      <input type="date" name="tanggal_masuk" class="form-control" value="<?= $barang['tanggal_masuk'] ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>

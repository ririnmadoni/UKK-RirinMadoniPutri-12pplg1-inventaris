<?php
include '../config/db.php';
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM kategori WHERE id=$id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama_kategori'];
    $conn->query("UPDATE kategori SET nama_kategori='$nama' WHERE id=$id");
    echo "<script>alert('Kategori berhasil diupdate'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Kategori</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h2>Edit Kategori</h2>
  <form method="POST">
    <div class="mb-3">
      <label>Nama Kategori</label>
      <input type="text" name="nama_kategori" value="<?= $data['nama_kategori'] ?>" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>

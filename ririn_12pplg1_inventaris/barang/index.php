<?php
include '../config/db.php';

$kategoriList = $conn->query("SELECT * FROM kategori");

$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';

$sql = "SELECT barang.*, kategori.nama_kategori 
        FROM barang 
        LEFT JOIN kategori ON barang.kategori_id = kategori.id 
        WHERE 1";

if ($cari != '') {
    $sql .= " AND barang.nama_barang LIKE '%$cari%'";
}

if ($filter != '') {
    $sql .= " AND kategori_id = '$filter'";
}

$sql .= " ORDER BY barang.id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: #f5f7fb;
    }

    .page-title {
        font-weight: 700;
        color: #0d6efd;
    }

    .card-filter {
        border-radius: 12px;
    }

    .table thead th {
        background: #0d6efd !important;
        color: white;
        text-align: center;
    }

    .table tbody tr:hover {
        background: #eef3ff;
    }

    .btn-primary, .btn-success {
        border-radius: 10px;
        padding: 8px 14px;
    }

    .btn-warning, .btn-danger {
        border-radius: 8px;
        padding: 6px 12px;
    }
</style>

</head>
<body>

<div class="container mt-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title">📁 Daftar Barang</h2>
    <a href="../dashboard.php" class="btn btn-secondary">← Kembali</a>
  </div>

  <!-- Filter -->
  <div class="card shadow-sm p-3 mb-4 card-filter">
    <form method="GET" class="row g-3 align-items-center">
      
      <div class="col-md-4">
        <input type="text" name="cari" class="form-control" placeholder="🔍 Cari nama barang..." value="<?= $cari ?>">
      </div>

      <div class="col-md-4">
        <select name="filter" class="form-select">
          <option value="">📂 Semua Kategori</option>

          <?php while ($row = $kategoriList->fetch_assoc()): ?>
            <option value="<?= $row['id'] ?>" <?= ($row['id'] == $filter) ? 'selected' : '' ?>>
              <?= $row['nama_kategori'] ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="col-md-4 text-end">
        <button class="btn btn-primary">Terapkan</button>
        <a href="create.php" class="btn btn-success">+ Tambah Barang</a>
      </div>

    </form>
  </div>

  <!-- Table -->
  <div class="table-responsive shadow-sm rounded">
    <table class="table table-bordered table-striped">

      <thead>
        <tr>
          <th width="60">No</th>
          <th>Nama Barang</th>
          <th width="180">Kategori</th>
          <th width="80">Stok</th>
          <th width="150">Harga</th>
          <th width="140">Tanggal Masuk</th>
          <th width="140">Aksi</th>
        </tr>
      </thead>

      <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= $row['nama_barang'] ?></td>
                <td><?= $row['nama_kategori'] ?? '-' ?></td>
                <td class="text-center"><?= $row['stok'] ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                <td><?= $row['tanggal_masuk'] ?></td>

                <td class="text-center">
                  <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                  <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                     onclick="return confirm('Yakin hapus barang ini?')">Hapus</a>
                </td>
              </tr>
            <?php endwhile; ?>

        <?php else: ?>
          <tr>
            <td colspan="7" class="text-center text-muted py-3">Tidak ada data ditemukan.</td>
          </tr>
        <?php endif; ?>
      </tbody>

    </table>
  </div>

</div>

</body>
</html>

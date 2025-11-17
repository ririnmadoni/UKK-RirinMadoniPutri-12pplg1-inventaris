<?php

include "config/db.php"; 

$qBarang = mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang");
$totalBarang = mysqli_fetch_assoc($qBarang)['total'];

$qKategori = mysqli_query($conn, "SELECT COUNT(*) AS total FROM kategori");
$totalKategori = mysqli_fetch_assoc($qKategori)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7ff;
        }
        .card-dashboard {
            border-radius: 20px;
            padding: 25px;
            transition: 0.2s ease;
        }
        .card-dashboard:hover {
            transform: translateY(-5px);
            box-shadow: 0 1rem 2rem rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fs-4">📊 Dashboard Inventaris</a>
  </div>
</nav>

<div class="container py-5">

    <p class="text-muted mb-4">Selamat datang di dashboard sistem inventaris barang.</p>

    <div class="row g-4">

        <div class="col-md-6">
            <div class="card card-dashboard shadow-sm text-center">
                <h3 class="fw-bold">📦 <?= $totalBarang; ?></h3>
                <p class="text-muted">Jumlah Barang</p>
                <a href="barang/" class="btn btn-primary mt-2">Kelola Barang</a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-dashboard shadow-sm text-center">
                <h3 class="fw-bold">📂 <?= $totalKategori; ?></h3>
                <p class="text-muted">Jumlah Kategori</p>
                <a href="kategori/" class="btn btn-primary mt-2">Kelola Kategori</a>
            </div>
        </div>

    </div>

</div>

</body>
</html>

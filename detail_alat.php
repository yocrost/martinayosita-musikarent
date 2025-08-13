<?php
$alat = $_GET['alat'] ?? 'Gitar Akustik';
$jenis = $_GET['jenis'] ?? 'Gitar';
$harga = $_GET['harga'] ?? 50000;
$stok = $_GET['stok'] ?? 9;
$gambar = $_GET['gambar'] ?? 'gitar.jpg';
$tanggal = date('d M Y H:i');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $alat ?> - MusikaRent</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to bottom, #cbb8f2, #ffffff);
    }
    .card {
      margin-top: 40px;
      padding: 20px;
      border-radius: 15px;
    }
    footer {
      background: #000;
      color: white;
      padding: 30px;
      margin-top: 50px;
    }
    footer a {
      color: #ddd;
      text-decoration: none;
    }
    footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-light shadow-sm">
  <div class="container">
    <a class="navbar-brand text-primary fw-bold fst-italic" href="#">MusikaRent</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="daftar_alat_musik.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Kategori</a></li>
        <li class="nav-item"><a class="nav-link" href="form_peminjaman.php">Form Peminjaman</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Detail Alat -->
<div class="container">
  <div class="card shadow d-flex flex-md-row flex-column align-items-center">
    <img src="images/<?= $gambar ?>" class="img-fluid rounded mb-3 mb-md-0" style="max-width: 300px;" alt="<?= $alat ?>">
    <div class="ms-md-4">
      <h3><?= $alat ?></h3>
      <p><strong>Jenis:</strong> <?= $jenis ?></p>
      <p><strong>Harga Sewa per Hari:</strong> Rp <?= number_format($harga, 0, ',', '.') ?></p>
      <p><strong>Jumlah Tersedia:</strong> <?= $stok ?> unit</p>
      <p class="text-muted">Terakhir diperbarui: <?= $tanggal ?></p>
      <a href="form_peminjaman.php?alat=<?= urlencode($alat) ?>" class="btn btn-primary">Pinjam Sekarang</a>
    </div>
  </div>
</div>

<!-- Footer -->
<footer>
  <div class="container">
    <h5>Sistem Informasi Rental Alat Musik</h5>
    <p>Platform ini menyediakan kemudahan akses bagi pengguna dalam menyewa alat musik secara online.</p>
    <div class="row mt-4">
      <div class="col-md-4">
        <h6>Informasi</h6>
        <ul class="list-unstyled">
          <li><a href="#">Tentang Kami</a></li>
          <li><a href="#">Panduan</a></li>
          <li><a href="#">Syarat & Ketentuan</a></li>
        </ul>
      </div>
      <div class="col-md-4">
        <h6>Layanan</h6>
        <ul class="list-unstyled">
          <li><a href="#">Lihat Alat Musik</a></li>
          <li><a href="form_peminjaman.php">Formulir Peminjaman</a></li>
        </ul>
      </div>
      <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="#">Hubungi Kami</a>
      </div>
    </div>
    <div class="text-center mt-4">
      <small>&copy; 2025 Sistem Informasi Rental Alat Musik</small>
    </div>
  </div>
</footer>

</body>
</html>

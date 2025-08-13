<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Musika Rental</title>
  <link rel="icon" href="asset/foto/favicon.png" type="image/png" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Raleway:wght@500;700&display=swap" />
  <style>
    body {
      font-family: 'Raleway', sans-serif;
      background-color: #f8f9fa;
      color: #333;
    }

    .navbar {
      background-color: #fff;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .navbar-brand {
      font-weight: 700;
      color: #7B5ABF;
      font-style: italic;
    }

    .nav-link {
      color: #7B5ABF;
      font-weight: 600;
    }

    .nav-link:hover {
      color: #5c3ea8;
    }

    .btn-primary-custom {
      background: linear-gradient(to right, #7B5ABF, #C084FC);
      border: none;
      font-weight: bold;
      border-radius: 50px;
      padding: 0.5rem 1.5rem;
    }

    .btn-primary-custom:hover {
      background: linear-gradient(to right, #5c3ea8, #a175ea);
    }

    .hero {
      background-color: #7B5ABF;
      color: white;
      padding: 4rem 2rem;
    }

    .hero img {
      max-height: 400px;
      object-fit: cover;
      width: 100%;
    }

    .features img, .cta img {
      border-radius: 8px;
      width: 100%;
      height: 250px;
      object-fit: cover;
    }

    .footer {
      background-color: #000;
      color: #fff;
      padding: 3rem 0;
    }

    .footer a {
      color: #fff;
      text-decoration: none;
    }

    .footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
      <a class="navbar-brand">Musika<span style="color:#9B72F0">Rent</span></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="User/about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="User/daftar_alat_musik.php">Alat Musik</a></li>
          <li class="nav-item"><a class="nav-link" href="User/form_peminjaman.php">Form Peminjaman</a></li>
          <li class="nav-item"><a class="nav-link" href="mailto:cs.musikarent@gmail.com">Kontak</a></li>
          <li class="nav-item"><a class="btn btn-primary-custom ms-3" href="login.php">LOGIN</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero d-flex flex-wrap align-items-center">
    <div class="container d-flex flex-wrap align-items-center">
      <div class="col-md-6">
        <h1 class="display-4 fw-bold">MusikaRent, by Ave Mujika</h1>
        <p class="lead">Membantu Anda Untuk Mendapatkan Alat Musik yang Ingin Anda Gunakan</p>
        <a href="User/daftar_alat_musik.php" class="btn btn-light fw-bold mt-3">Lihat Lebih ↗</a>
      </div>
      <div class="col-md-6">
        <img src="https://bushiroad-store.com/cdn/shop/files/avm_bos_bunner_6_1200x.jpg?v=1737014815" alt="Ave Mujika">
      </div>
    </div>
  </section>

  <!-- Gambar Showcase -->
  <div class="container my-5">
    <img src="Asset/foto/halaman.jpeg" class="img-fluid rounded shadow-sm" alt="Showcase">
  </div>

  <!-- Features Section -->
  <section class="features py-5">
    <div class="container text-center my-5">
      <h2 class="fw-bold mb-4">Features</h2>
      <p class="text-muted mb-5">MusikaRent by Ave Mujika Menawarkan Beberapa Keunggulan yang Tidak Boleh Kalian Lewatkan</p>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full/catalog-image/94/MTA-73736202/brd-44261_alat-musik-gitar-jumbo-akustik-elektrik-versi-lowbudget-tanam-besi-senar-import-siap-buat-manggung-music-point-semarang_full01.jpg" class="card-img-top" alt="Detail Alat Musik">
            <div class="card-body">
              <h5 class="card-title fw-bold">Detail Alat Musik ↗</h5>
              <p class="card-text text-muted">Pastikan Alat Musik yang Ingin Anda Rental</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="https://i.cdn.newsbytesapp.com/ind/images/l50520250114230847.jpeg" class="card-img-top" alt="Perawatan Alat Musik">
            <div class="card-body">
              <h5 class="card-title fw-bold">Perawatan Alat Musik ↗</h5>
              <p class="card-text text-muted">Jaminan Alat Musik Dalam Kondisi Paling Optimal</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="https://blog.bankmega.com/wp-content/uploads/2025/01/Uang-Giral-Pengertian-Ciri-ciri-Kelebihan-dan-Jenisnya.jpg" class="card-img-top" alt="Harga Rental">
            <div class="card-body">
              <h5 class="card-title fw-bold">Transparansi Harga Rental ↗</h5>
              <p class="card-text text-muted">Anda Dapat Melihat Total Harga Rentalan</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="cta d-flex flex-wrap align-items-center">
    <div class="container d-flex flex-wrap align-items-center">
      <div class="col-md-6">
        <img src="https://img.freepik.com/premium-photo/guitars-showcase-with-guitars-hanging-row_207949-20.jpg" alt="Guitar Showcase">
      </div>
      <div class="col-md-6 bg-light p-5 rounded">
        <h2 class="fw-bold">Tunggu Apa Lagi? Segera</h2>
        <p class="mt-3">Rentallah Alat Musik di MusikaRent by Ave Mujika, Dijamin Tidak Rugi.</p>
        <a href="User/form_peminjaman.php" class="btn btn-primary-custom mt-3">Lihat Lebih ↗</a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer mt-5">
    <div class="container">
      <div class="row mb-4">
        <div class="col-md-6">
          <h5 class="fw-bold">Sistem Informasi Rental Alat Musik</h5>
          <p>Platform ini menyediakan kemudahan akses bagi pengguna dalam menyewa alat musik secara online.</p>
        </div>
        <div class="col-md-3">
          <h6 class="fw-bold">Informasi</h6>
          <ul class="list-unstyled">
            <li><a href="User/about.php">Tentang Kami</a></li>
            <li><a href="#">Panduan</a></li>
            <li><a href="#">Syarat & Ketentuan</a></li>
          </ul>
        </div>
        <div class="col-md-3">
          <h6 class="fw-bold">Layanan</h6>
          <ul class="list-unstyled">
            <li><a href="User/daftar_alat_musik.php">Lihat Alat Musik</a></li>
            <li><a href="User/form_peminjaman.php">Formulir Peminjaman</a></li>
            <li><a href="mailto:cs.musikarent@gmail.com">Hubungi Kami</a></li>
          </ul>
        </div>
      </div>
      <div class="d-flex justify-content-between border-top pt-3">
        <div>
          &copy; 2025 Sistem Informasi Rental Alat Musik
        </div>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

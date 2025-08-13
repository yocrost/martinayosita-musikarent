<?php
// Include registration backend if needed
// include 'register_back.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Daftar - MusikaRent</title>
  <link rel="icon" type="image/png" href="asset/foto/favicon.png" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@500;700&display=swap" rel="stylesheet" />
  <style>
    body {
      background: url('https://img.freepik.com/premium-photo/guitars-showcase-with-guitars-hanging-row_207949-20.jpg?ga=GA1.1.1752012835.1716390889&semt=ais_hybrid&w=740')
        no-repeat center center fixed;
      background-size: cover;
      font-family: 'Raleway', sans-serif;
    }

    .overlay {
      background-color: rgba(0, 0, 0, 0.5);
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
    }

    .register-wrapper {
      position: relative;
      z-index: 2;
    }

    .card {
      background-color: rgba(255, 255, 255, 0.95);
      border-radius: 15px;
      border: none;
    }

    .form-label {
      font-weight: 500;
    }

    .btn-register {
      background: linear-gradient(to right, #28a745, #20c997);
      border: none;
      font-weight: bold;
      border-radius: 50px;
      padding: 0.6rem 1.5rem;
    }

    .btn-register:hover {
      background: linear-gradient(to right, #218838, #1aa179);
    }

    .login-link {
      color: #7B5ABF;
      text-decoration: none;
      font-weight: 500;
    }

    .login-link:hover {
      text-decoration: underline;
    }

    @media (max-width: 576px) {
      .card {
        margin: 20px;
        padding: 20px;
      }
    }
  </style>
</head>
<body class="position-relative">

  <!-- Overlay -->
  <div class="overlay"></div>

  <!-- Register Box -->
  <div class="register-wrapper d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow p-4 w-100" style="max-width: 500px;">
      <div class="text-center mb-4">
        <img src="asset/foto/logo.png" alt="MusikaRent Logo" class="mb-3" style="width: 200px; height: auto;" />
        <h3 class="fw-bold">Buat Akun Baru</h3>
      </div>

      <form method="POST">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="first_name" class="form-label">Nama Depan</label>
            <input type="text" class="form-control" name="first_name" id="first_name" required />
          </div>
          <div class="col-md-6 mb-3">
            <label for="last_name" class="form-label">Nama Belakang</label>
            <input type="text" class="form-control" name="last_name" id="last_name" required />
          </div>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Alamat Email</label>
          <input type="email" class="form-control" name="email" id="email" required />
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Kata Sandi</label>
          <input type="password" class="form-control" name="password" id="password" required />
        </div>

        <div class="mb-3">
          <label for="confirm_password" class="form-label">Konfirmasi Kata Sandi</label>
          <input type="password" class="form-control" name="confirm_password" id="confirm_password" required />
        </div>

        <div class="mb-3 form-check">
          <input type="checkbox" class="form-check-input" id="terms" required />
          <label class="form-check-label" for="terms">Saya menyetujui <a href="#" style="color: #7B5ABF;">Syarat dan Ketentuan</a></label>
        </div>

        <?php if (!empty($message)): ?>
        <div class="mb-3 text-danger">
          <?= $message ?>
        </div>
        <?php endif; ?>

        <div class="d-grid mb-3">
          <button type="submit" class="btn btn-register text-white">Daftar</button>
        </div>

        <div class="text-center">
          <p>Sudah punya akun? <a href="login.php" class="login-link">Masuk disini</a></p>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
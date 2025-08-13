<?php
include 'login_back.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - MusikaRent</title>
  <link rel="icon" type="image/png" href="asset/foto/favicon.png" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/sgds-govtech@2.4.0/css/sgds.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@500;700&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Raleway', sans-serif;
      background: url('https://img.freepik.com/premium-photo/guitars-showcase-with-guitars-hanging-row_207949-20.jpg?ga=GA1.1.1752012835.1716390889&semt=ais_hybrid&w=740')
        no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
    }

    .overlay {
      background-color: rgba(0, 0, 0, 0.6);
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      z-index: 1;
    }

    .login-wrapper {
      position: relative;
      z-index: 2;
    }

    .card {
      background-color: rgba(255, 255, 255, 0.97);
      border-radius: 15px;
      border: none;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .form-label {
      font-weight: 600;
      color: #555;
    }

    .form-control {
      border-radius: 8px;
      padding: 10px 15px;
      border: 1px solid #ddd;
    }

    .form-control:focus {
      border-color: #7B5ABF;
      box-shadow: 0 0 0 0.25rem rgba(123, 90, 191, 0.25);
    }

    .btn-login {
      background: linear-gradient(to right, #7B5ABF, #C084FC);
      border: none;
      font-weight: 600;
      border-radius: 50px;
      padding: 10px 20px;
      transition: all 0.3s ease;
    }

    .btn-login:hover {
      background: linear-gradient(to right, #6a4aac, #b077e6);
      transform: translateY(-2px);
    }

    .forgot-password {
      color: #7B5ABF;
      text-decoration: none;
      font-size: 0.9rem;
    }

    .forgot-password:hover {
      text-decoration: underline;
    }

    .register-link {
      color: #28a745;
      font-weight: 600;
      text-decoration: none;
    }

    .register-link:hover {
      text-decoration: underline;
    }

    @media (max-width: 576px) {
      .card {
        margin: 20px;
        padding: 20px;
      }

      .logo-img {
        width: 200px !important;
      }
    }
  </style>
</head>
<body class="position-relative">

  <!-- Overlay -->
  <div class="overlay"></div>

  <!-- Login Box -->
  <div class="login-wrapper d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow p-4 w-100" style="max-width: 450px;">
      <div class="text-center mb-4">
        <img src="Asset/foto/logo.png" alt="MusikaRent Logo" class="logo-img mb-3" style="width: 250px; height: auto;" />
        <h4 class="fw-bold" style="color: #7B5ABF;">Masuk ke Akun Anda</h4>
      </div>

      <form method="POST">
        <div class="mb-3">
          <label for="email" class="form-label">Alamat Email</label>
          <input type="email" class="form-control" name="email" id="email" required autofocus />
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Kata Sandi</label>
          <input type="password" class="form-control" name="password" id="password" required />
          <div class="text-end mt-2">
            <a href="#" class="forgot-password">Lupa password?</a>
          </div>
        </div>

        <div class="mb-3 form-check">
          <input type="checkbox" class="form-check-input" id="remember">
          <label class="form-check-label" for="remember">Ingat saya</label>
        </div>

        <?php if (!empty($message)): ?>
        <div class="alert alert-danger mb-3">
          <?= htmlspecialchars($message) ?>
        </div>
        <?php endif; ?>

        <div class="d-grid mb-3">
          <button type="submit" class="btn btn-login text-white">Masuk</button>
        </div>

        <div class="text-center pt-3">
          <p class="mb-0">Belum punya akun? <a href="register.php" class="register-link">Daftar sekarang</a></p>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sgds-govtech@2.4.0/js/sgds.js"></script>
</body>
</html>
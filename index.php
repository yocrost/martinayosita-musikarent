<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Selamat Datang | Musika Rental</title>
  <link rel="icon" href="asset/foto/favicon.png" type="image/png" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Raleway:wght@500;700&display=swap" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    :root {
      --primary: #7B5ABF;
      --primary-dark: #5c3ea8;
      --secondary: #C084FC;
      --success: #28a745;
      --dark: #212529;
    }
    
    body {
      font-family: 'Raleway', sans-serif;
      background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                  url('asset/foto/music-studio-bg.jpg') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
      margin: 0;
      color: white;
      position: relative;
    }
    
    .welcome-container {
      position: relative;
      z-index: 2;
      text-align: center;
      padding: 3rem 2rem;
      max-width: 1200px;
      margin: 0 auto;
    }
    
    .welcome-logo {
      max-width: 280px;
      margin-bottom: 1.5rem;
      animation: fadeIn 1.5s ease-in-out;
      filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3));
    }
    
    .welcome-title {
      font-size: 3.2rem;
      font-weight: 700;
      margin-bottom: 1rem;
      color: #fff;
      text-shadow: 0 2px 8px rgba(0,0,0,0.5);
      animation: slideUp 1s ease-in-out;
      background: linear-gradient(to right, #C084FC, #7B5ABF);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    
    .welcome-subtitle {
      font-size: 1.5rem;
      margin-bottom: 0.5rem;
      animation: slideUp 1.2s ease-in-out;
      color: rgba(255,255,255,0.9);
    }
    
    .creator-info {
      font-size: 1rem;
      margin-bottom: 2rem;
      color: rgba(255,255,255,0.7);
      animation: slideUp 1.4s ease-in-out;
    }
    
    .auth-buttons {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 1rem;
      margin-bottom: 3rem;
      animation: fadeIn 2s ease-in-out;
    }
    
    .auth-btn {
      border: none;
      font-weight: bold;
      border-radius: 50px;
      padding: 0.9rem 2.2rem;
      font-size: 1.1rem;
      color: white;
      text-decoration: none;
      transition: all 0.3s ease;
      min-width: 280px;
      text-align: center;
      display: inline-block;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    
    .login-btn {
      background: linear-gradient(to right, var(--primary), var(--secondary));
    }
    
    .register-btn {
      background: linear-gradient(to right, var(--success), #20c997);
    }
    
    .guest-btn {
      background: linear-gradient(to right, #6c757d, #495057);
    }
    
    .auth-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.3);
    }
    
    .btn-divider {
      display: flex;
      align-items: center;
      margin: 1.2rem 0;
      color: rgba(255,255,255,0.7);
      font-size: 0.9rem;
    }
    
    .btn-divider::before,
    .btn-divider::after {
      content: "";
      flex: 1;
      border-bottom: 1px solid rgba(255,255,255,0.3);
      margin: 0 1.2rem;
    }
    
    /* Features Section */
    .features {
      background: rgba(0,0,0,0.5);
      backdrop-filter: blur(10px);
      border-radius: 15px;
      padding: 2.5rem;
      margin: 2rem auto;
      max-width: 1000px;
      animation: fadeIn 2.5s ease-in-out;
    }
    
    .features-title {
      font-size: 1.8rem;
      margin-bottom: 1.5rem;
      color: var(--secondary);
      text-align: center;
    }
    
    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
    }
    
    .feature-item {
      background: rgba(123, 90, 191, 0.15);
      border-radius: 10px;
      padding: 1.5rem;
      transition: transform 0.3s ease;
      border: 1px solid rgba(123, 90, 191, 0.3);
    }
    
    .feature-item:hover {
      transform: translateY(-5px);
      background: rgba(123, 90, 191, 0.25);
    }
    
    .feature-icon {
      font-size: 2.5rem;
      margin-bottom: 1rem;
      color: var(--secondary);
    }
    
    .feature-title {
      font-size: 1.2rem;
      font-weight: 700;
      margin-bottom: 0.8rem;
      color: white;
    }
    
    .feature-desc {
      font-size: 0.95rem;
      color: rgba(255,255,255,0.8);
      line-height: 1.5;
    }
    
    .welcome-footer {
      position: relative;
      width: 100%;
      text-align: center;
      font-size: 0.9rem;
      padding: 1.5rem 0;
      margin-top: 2rem;
      color: rgba(255,255,255,0.7);
    }
    
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    
    @keyframes slideUp {
      from { 
        opacity: 0;
        transform: translateY(20px);
      }
      to { 
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    @media (max-width: 768px) {
      .welcome-title {
        font-size: 2.4rem;
      }
      
      .welcome-subtitle {
        font-size: 1.2rem;
      }
      
      .welcome-logo {
        max-width: 220px;
      }
      
      .auth-btn {
        min-width: 220px;
        padding: 0.8rem 1.8rem;
      }
      
      .features {
        padding: 1.5rem;
      }
      
      .features-title {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <div class="welcome-container">
    <img src="asset/foto/logo.png" alt="MusikaRent Logo" class="welcome-logo">
    <h1 class="welcome-title">Selamat Datang di MusikaRent</h1>
    <p class="welcome-subtitle">Temukan alat musik impian Anda untuk disewa</p>
    <p class="creator-info">Oleh Martina Yosita || NIM 236661016</p>
    
    <div class="auth-buttons">
      <a href="login.php" class="auth-btn login-btn">Masuk</a>
      <a href="register.php" class="auth-btn register-btn">Daftar</a>
      
      <div class="btn-divider">atau</div>
      
      <a href="home.php" class="auth-btn guest-btn">Lanjut sebagai Tamu</a>
    </div>
    
    <!-- Features Section -->
    <div class="features">
      <h2 class="features-title">Kenapa Memilih MusikaRent?</h2>
      <div class="features-grid">
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-guitar"></i>
          </div>
          <h3 class="feature-title">Alat Musik Berkualitas</h3>
          <p class="feature-desc">Kami menyediakan berbagai alat musik terbaik dengan kondisi prima dan siap digunakan.</p>
        </div>
        
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-tag"></i>
          </div>
          <h3 class="feature-title">Harga Terjangkau</h3>
          <p class="feature-desc">Harga sewa yang kompetitif dengan berbagai pilihan paket untuk kebutuhan Anda.</p>
        </div>
        
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-shield-alt"></i>
          </div>
          <h3 class="feature-title">Garansi Perawatan</h3>
          <p class="feature-desc">Setiap alat musik mendapatkan perawatan rutin untuk menjaga kualitas terbaik.</p>
        </div>
        
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-headset"></i>
          </div>
          <h3 class="feature-title">Dukungan 24/7</h3>
          <p class="feature-desc">Tim support kami siap membantu Anda kapan saja selama masa penyewaan.</p>
        </div>
      </div>
    </div>
  </div>
  
  <div class="welcome-footer">
    &copy; 2025 MusikaRent by Ave Mujika | All Rights Reserved
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
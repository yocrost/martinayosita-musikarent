<?php
require '../session.php';
include '../Database/database.php';
// Simulasi data $alat_musik dari database, ganti dengan query real di produksi
$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM alat_musiks WHERE id = :id");
$stmt->execute(['id' => $id]);
$alat_musik = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Edit Alat Musik - MusikaRent</title>
  <link rel="icon" type="image/png" href="../asset/foto/favicon.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
        :root {
            --primary-color: rgb(126, 87, 194);
            --secondary-color: rgb(126, 120, 216);
            --dark-color: #2d3436;
            --light-color: #f5f6fa;
            --warning-color: #fdcb6e;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            display: flex;
            min-height: 100vh;
            color: var(--dark-color);
        }
        
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 25px 20px;
            position: fixed;
            height: 100vh;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            z-index: 1000;
        }
        
        .sidebar h2 {
            font-weight: 700;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
            text-align: center;
        }
        
        .sidebar a {
            display: flex;
            align-items: center;
            color: white;
            padding: 12px 15px;
            margin-bottom: 5px;
            text-decoration: none;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .sidebar a i {
            margin-right: 10px;
            font-size: 1.1rem;
        }
        
        .sidebar a:hover, .sidebar a.active {
            background-color: rgba(255, 255, 255, 0.2);
            transform: translateX(5px);
        }
        
        .main-content {
            margin-left: 280px;
            padding: 30px;
            width: calc(100% - 280px);
            transition: all 0.3s;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
        }
        
        .card-header {
            background-color: white;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            font-weight: 600;
            border-radius: 12px 12px 0 0 !important;
        }
        
        .btn-warning {
            background-color: var(--warning-color);
            border-color: var(--warning-color);
            color: var(--dark-color);
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .logout-btn {
            background-color: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            padding: 10px;
            border-radius: 8px;
            width: 100%;
            font-weight: 500;
            transition: all 0.3s;
            margin-top: 20px;
        }
        
        .logout-btn:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }
        
        .hamburger-menu {
            display: none;
            cursor: pointer;
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                width: 260px;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                width: 100%;
            }
            
            .hamburger-menu {
                display: block;
            }
        }
  </style>
</head>
<body>

    <div class="sidebar">
        <h2>𝑴𝙪𝒔𝙞𝒌𝙖𝑹𝙚𝒏𝙩</h2>
        <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="alat_musik.php" class="active"><i class="bi bi-box2-heart"></i> Daftar Alat Musik</a>
        <a href="peminjaman.php"><i class="bi bi-calendar-check"></i> Peminjaman</a>
        <a href="laporan.php"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
        <form method="POST" action="../logout.php">
            <button type="submit" class="logout-btn"><i class="bi bi-box-arrow-left"></i> Logout</button>
        </form>
    </div>

    <div class="main-content">
      <div class="container-fluid">
        <div class="hamburger-menu">
            <i class="bi bi-list"></i>
        </div>
          
        <div class="card">
          <div class="card-header">
            <h4 class="mb-0">Edit Alat Musik</h4>
            <form action="alat_musik_update.php?id=<?= $alat_musik['id'] ?>" method="POST">
                <input type="hidden" name="_method" value="PUT">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Alat Musik</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($alat_musik['nama']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="jenis" class="form-label">Jenis Alat Musik</label>
                    <input type="text" class="form-control" id="jenis" name="jenis" value="<?= htmlspecialchars($alat_musik['jenis']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="harga_sewa_per_hari" class="form-label">Harga Sewa per Hari (IDR)</label>
                    <input type="number" class="form-control" id="harga_sewa_per_hari" name="harga_sewa_per_hari" value="<?= $alat_musik['harga_sewa_per_hari'] ?>" required>
                </div>
                <div class="mb-3">
                    <label for="jumlah_unit_tersedia" class="form-label">Jumlah Unit Tersedia</label>
                    <input type="number" class="form-control" id="jumlah_unit_tersedia" name="jumlah_unit_tersedia" value="<?= $alat_musik['jumlah_unit_tersedia'] ?>" required>
                </div>
                <button type="submit" class="btn btn-warning">
                  <i class="bi bi-pencil-square"></i> Update</button>
                <a href="alat_musik.php" class="btn btn-secondary"> 
                  <i class="bi bi-x-circle"></i>Batal</a>
            </form>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Hamburger menu toggle for mobile
        document.querySelector('.hamburger-menu').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar');
            const hamburger = document.querySelector('.hamburger-menu');
            
            if (window.innerWidth <= 992 && 
                !sidebar.contains(event.target) && 
                !hamburger.contains(event.target)) {
                sidebar.classList.remove('active');
            }
        });
    </script>
</body>
</html>

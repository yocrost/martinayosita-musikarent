<?php
require '../session.php';
include '../Database/database.php';
// Simulasi data dari database
$sql = "SELECT 
            p.id,
            a.nama AS nama_alat,
            p.peminjam,
            p.tanggal_pinjam,
            p.status
        FROM peminjaman p
        JOIN alat_musiks a ON p.alat_musik_id = a.id
        WHERE p.status = 'Dipinjam'
        ORDER BY p.tanggal_pinjam DESC";

$conn = new mysqli($host, $username, $password, $dbname);
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MusikaRent Dashboard</title>
  <link rel="icon" type="image/png" href="../asset/foto/favicon.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
        :root {
            --primary-color: rgb(126, 87, 194);
            --secondary-color: rgb(126, 120, 216);
            --dark-color: #2d3436;
            --light-color: #f5f6fa;
            --success-color: #00b894;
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
        
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 500;
            border: none;
            padding: 15px;
        }
        
        .table tbody tr {
            transition: all 0.2s;
        }
        
        .table tbody tr:hover {
            background-color: rgba(108, 92, 231, 0.05);
        }
        
        .table tbody td {
            padding: 12px 15px;
            vertical-align: middle;
            border-color: rgba(0, 0, 0, 0.05);
        }
        
        .badge {
            padding: 6px 10px;
            font-weight: 500;
            border-radius: 8px;
        }
        
        .badge-warning {
            background-color: rgba(253, 203, 110, 0.1);
            color: #e17055;
        }
        
        .btn-sm {
          padding: 5px 10px;
          font-size: 0.875rem;
          border-radius: 6px;
          display: inline-flex;
          align-items: center;
          gap: 5px;
          transition: all 0.2s;
        }

        .btn-success {
            background-color: var(--success-color);
            border-color: var(--success-color);
        }
        .btn-success:hover {
          background-color: #00a884;
          border-color: #00a884;
          transform: translateY(-1px);
          box-shadow: 0 2px 8px rgba(0, 184, 148, 0.3);
        }

        .btn-success:active {
          transform: translateY(0);
        }

        .table form {
          margin: 0;
          padding: 0;
          display: inline;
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
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 20px;
            color: #dee2e6;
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
        <a href="alat_musik.php"><i class="bi bi-box2-heart"></i> Daftar Alat Musik</a>
        <a href="peminjaman.php" class="active"><i class="bi bi-calendar-check"></i> Peminjaman</a>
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
          <h4 class="mb-0">Daftar Peminjaman</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
             <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Id Peminjaman</th>
                        <th>Nama Alat</th>
                        <th>Peminjam</th>
                        <th>Tanggal Pinjam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($item = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $item['id'] ?></td>
                        <td><?= htmlspecialchars($item['nama_alat']) ?></td>
                        <td><?= htmlspecialchars($item['peminjam']) ?></td>
                        <td><?= $item['tanggal_pinjam'] ?></td>
                        <td> <span class="badge badge-warning"><?= $item['status'] ?></span></td>
                        <td>
                            <form action="pengembalian.php?id=<?= $item['id'] ?>" method="POST">
                                <button type="submit"  class="btn btn-success btn-sm"><i class="bi bi-check-circle"></i>Kembalikan</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
             </table>
            </div>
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

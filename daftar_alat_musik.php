<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MusikaRent – Alat Musik</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to bottom, #a58de4, #fff);
      margin: 0;
    }
    header {
      background: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h2 {
      color: #7b57d3;
      font-style: italic;
    }
    nav a {
      margin-left: 20px;
      text-decoration: none;
      color: #7b57d3;
      font-weight: bold;
    }
    .container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 20px;
    }
    h3 {
      margin-bottom: 20px;
      color: #333;
    }
    .grid-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }
    .card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      overflow: hidden;
      text-align: center;
      transition: transform .3s;
    }
    .card:hover {
      transform: scale(1.03);
    }
    .card img {
      width: 100%;
      height: 200px;
      object-fit: contain;
      background-color: #f0f0f0;
      padding: 10px;
    }
    .card p {
      font-weight: bold;
      margin-top: 10px;
    }
    .card small {
      display: block;
      color: #888;
      margin-bottom: 10px;
    }
    .card a {
      background: #007bff;
      color: white;
      text-decoration: none;
      padding: 10px 20px;
      border-radius: 6px;
      display: inline-block;
      margin-bottom: 15px;
    }
    footer {
      background: #000;
      color: #fff;
      padding: 30px 20px;
      margin-top: 40px;
    }
    footer .columns {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
    }
    footer h4 {
      margin-bottom: 10px;
    }
    footer p {
      color: #ccc;
      font-size: 14px;
    }
  </style>
</head>
<body>

<header>
  <h2><em>MusikaRent</em></h2>
  <nav>
    <a href="/trk3a_2024/Kel_Pak.Hanip/MusikaRental_php/">Home</a>
    <a href="form_peminjaman.php">Form Peminjaman</a>
  </nav>
</header>

<div class="container">
  <h3>Daftar Alat Musik Tersedia</h3>
  <div class="grid-container">
    <?php
    $alat_musik = [
      ["file" => "gitar_akustik.jpg", "nama" => "Gitar Akustik", "jenis" => "Gitar", "harga" => 50000, "stok" => 9],
      ["file" => "gitar_listrik.jpg", "nama" => "Gitar Listrik", "jenis" => "Gitar", "harga" => 75000, "stok" => 6],
      ["file" => "bass_elektrik.jpg", "nama" => "Bass Elektrik", "jenis" => "Bass", "harga" => 80000, "stok" => 4],
      ["file" => "drum_set.jpg", "nama" => "Drum Set", "jenis" => "Drum", "harga" => 200000, "stok" => 2],
      ["file" => "keyboard.jpg", "nama" => "Keyboard", "jenis" => "Keyboard", "harga" => 150000, "stok" => 3],
      ["file" => "amplifier_gitar.jpg", "nama" => "Amplifier Gitar", "jenis" => "Amplifier", "harga" => 100000, "stok" => 5],
      ["file" => "mikrofon.jpg", "nama" => "Mikrofon", "jenis" => "Mikrofon", "harga" => 30000, "stok" => 10],
      ["file" => "mixer_audio.jpg", "nama" => "Mixer Audio", "jenis" => "Mixer", "harga" => 120000, "stok" => 2],
      ["file" => "speaker_aktif.jpg", "nama" => "Speaker Aktif", "jenis" => "Speaker", "harga" => 100000, "stok" => 4],
      ["file" => "violin.jpg", "nama" => "Violin", "jenis" => "Violin", "harga" => 100000, "stok" => 1]
    ];

    foreach ($alat_musik as $alat) {
      echo "
      <div class='card'>
        <img src='images/{$alat['file']}' alt='{$alat['nama']}'>
        <p>{$alat['nama']}</p>
        <small>Rp" . number_format($alat['harga'], 0, ',', '.') . " / hari</small>
        <a href='detail_alat.php?alat=" . urlencode($alat['nama']) . "&jenis=" . urlencode($alat['jenis']) . "&harga={$alat['harga']}&stok={$alat['stok']}&gambar={$alat['file']}'>Pinjam Sekarang</a>
      </div>
      ";
    }
    ?>
  </div>
</div>

<footer>
  <div class="columns">
    <div>
      <h4>Sistem Informasi Rental Alat Musik</h4>
      <p>Platform untuk menyewa alat musik secara online.</p>
    </div>
    <div>
      <h4>Informasi</h4>
      <p>Tentang Kami</p>
      <p>Panduan</p>
    </div>
    <div>
      <h4>Layanan</h4>
      <p>Formulir Peminjaman</p>
    </div>
  </div>
  <p style="margin-top:20px; text-align:center;">&copy; 2025 MusikaRent</p>
</footer>

</body>
</html>

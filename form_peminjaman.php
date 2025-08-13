<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Peminjaman</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to bottom, #a58de4, #fff);
            margin:0;
            padding:0;
        }
        header {
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            padding: 1rem 2rem;
            display:flex; justify-content:space-between;
            align-items:center;
        }
        header h2 { color:#7b57d3; font-style:italic; }
        nav a {
            margin-left:20px; text-decoration:none; color:#7b57d3;
            font-weight:bold; transition:color .3s;
        }
        nav a:hover { color:#5e3fc0; }
        .container {
            max-width:800px;
            margin:40px auto;
            background:#fff;
            padding:30px;
            border-radius:10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            display:block;
            margin-top:15px;
        }
        input, select, textarea {
            width:100%;
            padding:10px;
            margin-top:5px;
            border:1px solid #ccc;
            border-radius:6px;
        }
        .actions {
            margin-top:20px;
        }
        .actions button, .actions a {
            padding:10px 20px;
            border:none;
            border-radius:6px;
            background:#7b57d3;
            color:#fff;
            cursor:pointer;
            text-decoration:none;
        }
        .actions a {
            background:#ccc;
            margin-right:10px;
            color:#333;
        }
        footer {
            background:#000;
            color:#fff;
            padding:30px 20px;
            margin-top:40px;
        }
        footer .columns {
            display:flex;
            justify-content:space-between;
            flex-wrap:wrap;
        }
        footer h4 {
            margin-bottom:10px;
        }
        footer p, footer a {
            color:#ccc;
            font-size:14px;
            text-decoration:none;
        }
    </style>
</head>
<body>

<?php
$alat_terpilih = isset($_GET['alat']) ? $_GET['alat'] : '';
?>

<header>
    <h2><em>MusikaRent</em></h2>
    <nav>
        <a href="/trk3a_2024/Kel_Pak.Hanip/MusikaRental_php/">Home</a>
        <a href="#">Form Peminjaman</a>
    </nav>
</header>

<div class="container">
    <h2>Form Peminjaman Alat Musik</h2>
    <p>Silakan isi data berikut untuk melakukan peminjaman alat musik.</p>
    <form action="simpan_peminjaman.php" method="post">
        <label for="alat">Pilih Alat Musik</label>
        <select name="alat" id="alat" required>
            <option value="">-- Pilih Alat Musik --</option>
            <option value="Gitar Akustik" <?= $alat_terpilih == 'Gitar Akustik' ? 'selected' : '' ?>>Gitar Akustik</option>
            <option value="Gitar Listrik" <?= $alat_terpilih == 'Gitar Listrik' ? 'selected' : '' ?>>Gitar Listrik</option>
            <option value="Bass Elektrik" <?= $alat_terpilih == 'Bass Elektrik' ? 'selected' : '' ?>>Bass Elektrik</option>
            <option value="Drum Set" <?= $alat_terpilih == 'Drum Set' ? 'selected' : '' ?>>Drum Set</option>
            <option value="Keyboard" <?= $alat_terpilih == 'Keyboard' ? 'selected' : '' ?>>Keyboard</option>
            <option value="Amplifier Gitar" <?= $alat_terpilih == 'Amplifier Gitar' ? 'selected' : '' ?>>Amplifier Gitar</option>
            <option value="Mikrofon" <?= $alat_terpilih == 'Mikrofon' ? 'selected' : '' ?>>Mikrofon</option>
            <option value="Mixer Audio" <?= $alat_terpilih == 'Mixer Audio' ? 'selected' : '' ?>>Mixer Audio</option>
            <option value="Speaker Aktif" <?= $alat_terpilih == 'Speaker Aktif' ? 'selected' : '' ?>>Speaker Aktif</option>
            <option value="Violin" <?= $alat_terpilih == 'Violin' ? 'selected' : '' ?>>Violin</option>
        </select>

        <label for="nama">Nama Peminjam</label>
        <input type="text" name="nama" id="nama" required>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" required>

        <label for="tgl_pinjam">Tanggal Pinjam</label>
        <input type="date" name="tgl_pinjam" id="tgl_pinjam" required>

        <label for="tgl_kembali">Tanggal Kembali</label>
        <input type="date" name="tgl_kembali" id="tgl_kembali" required>

        <label for="catatan">Catatan Tambahan</label>
        <textarea name="catatan" id="catatan" placeholder="Opsional..."></textarea>

        <label>
            <input type="checkbox" required> Saya menyetujui syarat dan ketentuan peminjaman
        </label>

        <div class="actions">
            <a href="daftar_alat_musik.php">Cancel</a>
            <button type="submit">Submit</button>
        </div>
    </form>
</div>

<footer>
    <div class="columns">
        <div>
            <h4>Sistem Informasi Rental Alat Musik</h4>
            <p>Platform ini menyediakan kemudahan akses bagi pengguna dalam menyewa alat musik secara online.</p>
        </div>
        <div>
            <h4>Informasi</h4>
            <p>Tentang Kami</p>
            <p>Panduan</p>
            <p>Syarat & Ketentuan</p>
        </div>
        <div>
            <h4>Layanan</h4>
            <p>Lihat Alat Musik</p>
            <p>Formulir Peminjaman</p>
        </div>
    </div>
    <p style="margin-top:20px; text-align:center;">&copy; 2025 Sistem Informasi Rental Alat Musik</p>
</footer>

</body>
</html>

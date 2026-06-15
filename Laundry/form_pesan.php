<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Pemesanan - Laundry Tel-U</title>
<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:'Segoe UI', sans-serif;
    }
    body {
        background:#f4f4f4;
    }
    .navbar {
        width:100%;
        background:white;
        box-shadow:0 2px 15px rgba(0,0,0,0.08);
        position:fixed;
        top:0;
        left:0;
        z-index:1000;
    }
    .nav-container {
        width:90%;
        max-width:1200px;
        margin:auto;
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:18px 0;
    }
    .logo {
        font-size:28px;
        font-weight:bold;
        color:#E1251B;
    }
    .menu a{
        text-decoration:none;
        color:white;
        margin-left:25px;
        font-weight:500;
        transition:.3s;
    }   
    .main {
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        padding:120px 20px 40px;
    }
    .form-card {
        width:100%;
        max-width:500px;
        background:white;
        border-radius:25px;
        padding:30px;
        box-shadow:0 10px 35px rgba(0,0,0,0.08);
    }
    .form-title {
        text-align:center;
        margin-bottom:30px;
    }.form-title h1 {
        color:#E1251B;
        font-size:35px;
        margin-bottom:8px;
    }
    .form-title p {
        color:#777;
        font-size:15px;
    }
    .input-group {
        margin-bottom:20px;
    }.input-group label {
        display:block;
        margin-bottom:8px;
        font-weight:600;color:#444;
    }
    .input-group input, .input-group select, .input-group textarea {
        width:100%;
        padding:15px;
        border:1px solid #ddd;
        border-radius:14px;
        font-size:15px;
    }
    textarea {
        resize:none;
        height:100px;
    }
    .btn-submit {
        width:100%;
        border:none;
        background:#E1251B;
        color:white;
        padding:16px;
        border-radius:14px;
        font-size:16px;
        font-weight:bold;
        cursor:pointer;
        margin-top:10px;
    }
    .btn-submit:hover {
        background:#c91d15;
    }
    .btn-danger {
        background-color: #dc3545;
        color: white;
        padding: 6px 12px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 14px;
    }   
    .btn-danger:hover {
        background-color: #bd2130;
    }

</style>
</head>
<body>
<nav class="navbar">
    <div class="nav-container">
        <div class="logo">Laundry Tel-U</div>
        <div class="menu"><a href="index.php" class="btn-danger">Home</a></div>
    </div>
</nav>

<section class="main">
    <div class="form-card">
        <div class="form-title">
            <h1>Form Pemesanan Laundry</h1>
            <p>Isi data pelanggan di bawah</p>
        </div>

        <form action="pembayaran.php" method="POST">
            <div class="input-group">
                <label>Nama Pelanggan</label>
                <input type="text" name="nama" placeholder="Masukkan nama pelanggan" required>
            </div>

            <div class="input-group">
                <label>No HP</label>
                <input type="tel" name="nohp" placeholder="08xxxxxxxxxx" required>
            </div>

            <div class="input-group">
                <label>Jenis Layanan</label>
                <select name="id_layanan" required>
                    <option value="">-- Pilih Layanan --</option>    
                    <?php
                    $query = "SELECT * FROM services";
                    $result = mysqli_query($conn, $query);
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='".$row['id']."'>".$row['nama_layanan']." (Rp ".number_format($row['harga_per_kg'], 0, ',', '.')."/kg)</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="input-group">
                <label>Estimasi Waktu</label>
                <select name="estimasi_paket" required>
                    <option value="">-- Pilih Estimasi --</option>
                    <option value="Reguler|0">Reguler (3 Hari) [+ Rp 0]</option>
                    <option value="Express|5000">Express (1 Hari) [+ Rp 5.000]</option>
                    <option value="Instan|10000">Instan (6 Jam) [+ Rp 10.000]</option>
                </select>
            </div>

            <div class="input-group">
                <label>Estimasi Berat (Kg)</label>
                <input type="number" name="berat" placeholder="Contoh: 3" min="1" step="0.1" required>
            </div>

            <div class="input-group">
                <label>Alamat</label>
                <textarea name="alamat" placeholder="Masukkan alamat lengkap" required></textarea>
            </div>

            <button type="submit" name="proses_pemesanan" class="btn-submit">Lanjut Pembayaran</button>
        </form>
    </div>
</section>

</body>
</html>
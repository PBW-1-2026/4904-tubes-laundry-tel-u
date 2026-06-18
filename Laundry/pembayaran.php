<?php 
include 'koneksi.php'; 

if (isset($_POST['proses_pemesanan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $nohp = mysqli_real_escape_string($conn, $_POST['nohp']);
    $id_layanan = intval($_POST['id_layanan']);
    $berat = floatval($_POST['berat']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    
    $estimasi_data = explode('|', $_POST['estimasi_paket']);
    $nama_estimasi = $estimasi_data[0];
    $harga_estimasi = intval($estimasi_data[1]);

    $query_layanan = "SELECT * FROM services WHERE id = $id_layanan";
    $res_layanan = mysqli_query($conn, $query_layanan);
    $data_layanan = mysqli_fetch_assoc($res_layanan);
    $harga_layanan = $data_layanan['harga_per_kg'];

    //rumus total
    $total_harga = ($harga_layanan * $berat) + $harga_estimasi;
}

if (isset($_POST['final_bayar'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $nohp = mysqli_real_escape_string($conn, $_POST['nohp']);
    $id_layanan = intval($_POST['id_layanan']);
    $berat = floatval($_POST['berat']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $total_harga = intval($_POST['total_harga']);
    $metode_bayar = mysqli_real_escape_string($conn, $_POST['metode_bayar']);

    $query_order = "INSERT INTO orders (nama_pelanggan, no_hp, id_layanan, alamat, berat, total_harga, status_pesanan) 
                    VALUES ('$nama', '$nohp', '$id_layanan', '$alamat', '$berat', '$total_harga', 'Baru')";
    
    if (mysqli_query($conn, $query_order)) {
        $id_order_baru = mysqli_insert_id($conn);

        $query_payment = "INSERT INTO payments (id_order, metode, bukti_foto, status_bayar) 
                          VALUES ('$id_order_baru', '$metode_bayar', NULL, 'Belum Bayar')";
        mysqli_query($conn, $query_payment);

        echo "<script>
                window.location.href = 'history.php';
              </script>";
        exit();
    } else {
        echo "Error pencatatan database: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pembayaran Laundry</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }
        body {
            font-family:'Segoe UI', sans-serif;
            background:#f5f5f5;
        }
        .navbar { 
            position:fixed;
            top:0;
            width:100%;
            background:white;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            z-index:1000;
        }
        .container {
            width:90%;
            max-width:1200px;
            margin:auto;
        }
        .nav-content {
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:20px 0;
        }
        .logo {
            font-size:28px;
            font-weight:bold;
            color:#E1251B;
        }
        .page {
            min-height:100vh;
            padding:110px 20px 40px;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(rgba(0,0,0,.55), rgba(0,0,0,.55)), url('aset/Laundry home.jpeg');
            background-size:cover;
        }
        .form-box {
            background:white;
            width:100%;
            max-width:620px;
            padding:40px;
            border-radius:20px;
        }
        h2 {
            text-align:center;
            color:#E1251B;
            margin-bottom:25px;
        }
        .summary-box {
            background:#fff5f5;
            border:1px solid #f2c7c2;
            border-radius:12px;
            padding:16px;
            margin:20px 0;
        }
        .summary-box h3 {
            color:#E1251B;
            margin-bottom:8px;
        }
        .summary-box p {
            margin:6px 0;
            color:#444;
        }
        .input-group {
            margin-bottom:18px;
        }
        label {
            display:block;
            margin-bottom:8px;
            font-weight:600;
        }
        select {
            width:100%;
            padding:14px;
            border:1px solid #ddd;
            border-radius:10px;
        }
        button {
            width:100%;
            background:#E1251B;
            color:white;
            border:none;
            padding:15px;
            border-radius:10px;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
        }
        button:hover {
            background:#c91d15;
        }
        .button-group{
            display:flex;
            gap:10px;
            margin-top:15px;
        }

        .btn-edit,
        .btn-delete{
            flex:1;
            padding:8px 12px;
            border:none;
            border-radius:8px;
            font-size:13px;
            font-weight:600;
            cursor:pointer;
            color:white;
        }

        .btn-edit{
            background:#3498db;
        }

        .btn-edit:hover{
            background:#2980b9;
        }

        .btn-delete{
            background:#e74c3c;
        }

        .btn-delete:hover{
            background:#c0392b;
        }
        button[type="submit"]{
            margin-top:10px;
            padding:12px;
            font-size:15px;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container nav-content">
        <div class="logo">Laundry Tel-U</div>
    </div>
</nav>

<div class="page">
    <div class="form-box">
        <h2>Form Pembayaran Laundry</h2>

        <form action="pembayaran.php" method="POST">
            <input type="hidden" name="nama" value="<?php echo htmlspecialchars($nama); ?>">
            <input type="hidden" name="nohp" value="<?php echo htmlspecialchars($nohp); ?>">
            <input type="hidden" name="id_layanan" value="<?php echo $id_layanan; ?>">
            <input type="hidden" name="berat" value="<?php echo $berat; ?>">
            <input type="hidden" name="alamat" value="<?php echo htmlspecialchars($alamat); ?>">
            <input type="hidden" name="total_harga" value="<?php echo $total_harga; ?>">

            <div class="summary-box">
                <h3>Ringkasan Pembayaran</h3>
                <p><strong>Nama:</strong> <?php echo htmlspecialchars($nama); ?></p>
                <p><strong>No HP:</strong> <?php echo htmlspecialchars($nohp); ?></p>
                <p><strong>Jenis Layanan:</strong> <?php echo htmlspecialchars($data_layanan['nama_layanan']); ?> (Rp <?php echo number_format($harga_layanan, 0, ',', '.'); ?>/kg)</p>
                <p><strong>Paket Estimasi:</strong> <?php echo $nama_estimasi; ?> (+ Rp <?php echo number_format($harga_estimasi, 0, ',', '.'); ?>)</p>
                <p><strong>Berat:</strong> <?php echo $berat; ?> kg</p>
                <p><strong>Alamat:</strong> <?php echo htmlspecialchars($alamat); ?></p>
                <hr style="margin:10px 0; border:0; border-top:1px dashed #f2c7c2;">
                <p style="font-size:18px;"><strong>Total Harga Akhir:</strong> <span style="color:#E1251B; font-weight:bold;">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></span></p>
            </div>

            <div class="input-group">
                <label for="pembayaran">Metode Pembayaran</label>
                <select id="pembayaran" name="metode_bayar">
                    <option value="Transfer">Transfer</option>
                    <option value="Tunai">Tunai</option>
                </select>
            </div>

            <div class="button-group">

                <button type="button"
                        class="btn-edit"
                        onclick="history.back()">
                    Edit
                </button>

                <button type="button"
                        class="btn-delete"
                        onclick="if(confirm('Yakin ingin membatalkan pesanan?')) window.location.href='index.php';">
                    Delete
                </button>

            </div>

            <button type="submit" name="final_bayar">
                Bayar Sekarang
            </button>
                    </form>
                </div>
</div>
</body>
</html>
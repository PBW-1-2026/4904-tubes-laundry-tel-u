<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}

include 'koneksi.php';
$id = $_SESSION['id'];

$sql = "SELECT nama_lengkap FROM tb_user WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$nama_lengkap = $row['nama_lengkap'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>BubbleWash - Jasa Laundry Profesional</title>
    <style>
        /* RESET DASAR CSS */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body { 
            font-family: Arial, Helvetica, sans-serif; 
            color: #333; 
            padding-top: 70px; /* Menghilangkan space kosong & memberi ruang bagi navbar fixed */
            background-color: #ffffff;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* NAVBAR (Fixed di atas) */
        .navbar { 
            background: white; 
            box-shadow: 0 2px 15px rgba(0,0,0,0.1); 
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 70px;
            z-index: 1000;
            display: flex;
            align-items: center;
        }
        .navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 24px;
            color: #E1251B;
            text-decoration: none;
        }
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .navbar-user {
            font-weight: 600;
            color: #333;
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

        /* HERO BANNER (Warna Merah Tel-U) */
        .hero { 
            background: linear-gradient(rgba(225, 37, 27, 0.9), rgba(225, 37, 27, 0.9));
            padding: 100px 0;
            color: white;
            text-align: center;
        }
        .hero h1 {
            font-size: 38px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .hero p {
            font-size: 16px;
            margin-bottom: 30px;
        }
        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
        }
        .btn-light {
            background-color: white;
            color: #E1251B;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }
        .btn-outline-light {
            background-color: transparent;
            color: white;
            border: 1px solid white;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
        }

        /* LACAK STATUS */
        .track-section {
            margin-top: -40px;
            position: relative;
            z-index: 10;
        }
        .track-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 0 auto;
        }
        .track-form {
            display: flex;
            gap: 15px;
        }
        .input-group {
            flex: 1;
            display: flex;
            border: 1px solid #ccc;
            border-radius: 6px;
            overflow: hidden;
        }
        .input-icon {
            background-color: #fff;
            padding: 0 15px;
            display: flex;
            align-items: center;
            color: #666;
        }
        .track-input {
            width: 100%;
            border: none;
            padding: 12px;
            outline: none;
            font-size: 15px;
        }
        .btn-dark {
            background-color: #212529;
            color: white;
            border: none;
            padding: 0 30px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
        }

        /* SECTION LAYANAN UNGGULAN */
        .layanan-section {
            padding: 80px 0;
            text-align: center;
        }
        .section-title {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .section-subtitle {
            color: #6c757d;
            margin-bottom: 50px;
        }
        .row-layanan {
            display: flex;
            gap: 30px;
            justify-content: center;
        }
        .col-layanan {
            flex: 1;
            max-width: 360px;
        }
        
        /* CARD SERVICE (Border dipertebal jadi 3px) */
        .card-service {
            background: white;
            border: 3px solid #e0e0e0; 
            border-radius: 15px;
            padding: 20px;
            height: 100%; 
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            transition: 0.3s;
            box-sizing: border-box;
        }
        .card-service:hover {
            background-color: #f8f9fa;
            border-color: #E1251B; 
        }
        
        .service-img {
            width: 100%;
            height: 160px;
            object-fit: contain; 
            background-color: #ffffff;
            border-radius: 10px;
            margin-bottom: 15px;
            display: block;
        }
        .card-service h4 {
            font-size: 20px;
            margin-bottom: 10px;
        }
        .card-service p {
            color: #6c757d;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 15px;
        }
        .price {
            color: #E1251B;
            font-weight: bold;
            font-size: 18px;
            margin-top: auto; 
        }

        /* FOOTER */
        footer { 
            background: #f8f9fa; 
            padding: 50px 0; 
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        footer h4 {
            color: #E1251B;
            margin-bottom: 10px;
            font-size: 22px;
        }
        footer p {
            color: #6c757d;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="#">Laundry Tel-U</a>
            <div class="navbar-right">
                <div class="navbar-user">
                    Welcome, <?php echo htmlspecialchars($nama_lengkap); ?>!
                </div>
                <a href="logout.php" class="btn-danger">Logout</a>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <h1>Laundry Wangi & Bersih</h1>
            <p>Cukup isi form, kami jemput, kami cuci, dan kami antar kembali ke depan pintu Anda.</p>
            <div class="hero-buttons">
                <a href="form_pesan.php" class="btn-light">Mulai Laundry</a>
                <a href="#layanan" class="btn-outline-light">Lihat Layanan</a>
            </div>
        </div>
    </section>

    <section class="track-section">
        <div class="container">
            <div class="track-card">
                <form action="status.php" method="GET" class="track-form">
                    <div class="input-group">
                        <input type="text" name="kode" class="track-input" placeholder="Masukkan Kode Order (Contoh: LND-1234)" required>
                    </div>
                    <button type="submit" class="btn-dark">Lacak Status</button>
                </form>
            </div>
        </div>
    </section>

    <section id="layanan" class="layanan-section">
        <div class="container">
            <h2 class="section-title">Layanan Unggulan Kami</h2>
            <p class="section-subtitle">Pilih jenis layanan yang sesuai dengan kebutuhan pakaian Anda</p>
            
            <div class="row-layanan">
                <div class="col-layanan">
                    <div class="card-service">
                        <div>
                            <img src="aset/Laundry Service free icons designed by GOWI.jpeg" alt="Cuci Kering" class="service-img">
                            <h4>Cuci Kering</h4>
                            <p>Cuci bersih dan kering siap pakai hanya dalam 24 jam.</p>
                        </div>
                        <div class="price">Rp 6.000 /kg</div>
                    </div>
                </div>

                <div class="col-layanan">
                    <div class="card-service"> <div>
                            <img src="aset/download (22).jpeg" alt="Cuci Setrika" class="service-img">
                            <h4>Cuci Setrika</h4>
                            <p>Pakaian bersih, harum, dan rapi disetrika satu per satu.</p>
                        </div>
                        <div class="price">Rp 8.000 /kg</div>
                    </div>
                </div>

                <div class="col-layanan">
                    <div class="card-service">
                        <div>
                            <img src="aset/download (21).jpeg" alt="Cuci Spesial" class="service-img">
                            <h4>Cuci Spesial</h4>
                            <p>Perawatan khusus untuk jas, kebaya, atau sepatu.</p>
                        </div>
                        <div class="price">Mulai Rp 15.000</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <h4>Laundry Tel-U</h4>
            <p>Solusi laundry praktis untuk mahasiswa dan keluarga.</p>
        </div>
    </footer>

</body>
</html>
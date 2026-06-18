<?php
session_start();
if (!isset($_SESSION['id_admin'])) {
    header('Location: login.php');
    exit();
}

include 'koneksi.php';
$id_admin = $_SESSION['id_admin'];

$sql = "SELECT nama_admin FROM admin WHERE id_admin = $id_admin";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$nama_admin = $row['nama_admin'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laundry Tel-U - Jasa Laundry Profesional</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body { 
            font-family: Arial, Helvetica, sans-serif; 
            color: #333; 
            padding-top: 70px; 
            background-color: #ffffff;
        }
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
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
        .hero { 
            background-image: url('aset/Laundry home.jpeg');
            padding: 100px 0;
            color: white;
            text-align: center;
            width: 100%;
            height: 400px;
        }
        .hero-img{
            width: 300px;
            margin-bottom: 20px;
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
        .btn-light:hover {
            background-color: #f4efef;
        }
        .btn-outline-light {
            background-color: transparent;
            color: white;
            border: 1px solid white;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
        }
        .btn-outline-light:hover {
            background-color: rgba(255, 255, 255, 0.15);
            border-color: #ffffff;
        }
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
            box-sizing: border-box;

            transition: all 0.3s ease;
            cursor: pointer;
        }
        .card-service:hover {
            background-color: #f8f9fa;
            border-color: #E1251B;

            transform: translateY(-10px); /* naik ke atas */
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15); /* bayangan */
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
        .footer-social {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        .footer-social a {
            font-size: 32px;
            color: #E1251B;
            transition: 0.3s;
        }

        .footer-social a:hover {
            transform: scale(1.2);
            color: #c01d15;
        }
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
                    Welcome, <?php echo htmlspecialchars($nama_admin); ?>!
                </div>
                <a href="logout.php" class="btn-danger">Logout</a>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <h1>Laundry Wangi & Bersih</h1>
            <div class="hero-buttons">
                <a href="form_pesan.php" class="btn-light">Mulai Laundry</a>
                <a href="history.php" class="btn-outline-light">History</a>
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
                            <p>Cuci bersih dan kering siap pakai.</p>
                            <p>est 1 Hari</p>
                        </div>
                        <div class="price">Rp 6.000 /kg</div>
                    </div>
                </div>

                <div class="col-layanan">
                    <div class="card-service"> <div>
                            <img src="aset/cuci strika.jpeg" alt="Cuci Setrika" class="service-img">
                            <h4>Cuci Setrika</h4>
                            <p>Pakaian bersih, harum, dan rapi disetrika.</p>
                            <p>est 1 Hari</p>
                        </div>
                        <div class="price">Rp 9.000 /kg</div>
                    </div>
                </div>

                <div class="col-layanan">
                    <div class="card-service">
                        <div>
                            <img src="aset/download (21).jpeg" alt="Cuci Spesial" class="service-img">
                            <h4>Cuci Spesial</h4>
                            <p>Perawatan khusus untuk jas, kebaya, atau sepatu.</p>
                            <p> est 2 - 3 Hari</p>
                        </div>
                        <div class="price">Mulai Rp 15.000</div>
                    </div>
                </div>

                <div class="col-layanan">
                    <div class="card-service"> <div>
                            <img src="aset/download (22).jpeg" alt="Cuci Setrika" class="service-img">
                            <h4>Setrika Saja</h4>
                            <p>Pakaian bersih, harum, dan rapi disetrika.</p>
                            <p>est 2 Hari</p>
                        </div>
                        <div class="price">Rp 8.000 /kg</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
    <div class="container">
        <h4>Laundry Tel-U</h4>
        <p>Solusi laundry praktis untuk mahasiswa dan keluarga.</p>

        <div class="footer-social">
            <a href="https://wa.me/6282123376984" target="_blank" title="WhatsApp">
                <i class="fab fa-whatsapp"></i>
            </a>

            <a href="https://www.instagram.com/queueyyyy" target="_blank" title="Instagram">
                <i class="fab fa-instagram"></i>
            </a>
        </div>
    </div>
</footer>

</body>
</html>
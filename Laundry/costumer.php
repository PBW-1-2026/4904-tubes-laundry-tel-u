<?php

$json = file_get_contents("http://localhost/4904-tubes-laundry-tel-u/rest/layanan.php");
$response = json_decode($json, true);

$gambar = [
    1 => "aset/Laundry Service free icons designed by GOWI.jpeg",
    2 => "aset/cuci strika.jpeg",
    3 => "aset/download (21).jpeg",
    4 => "aset/download (22).jpeg"
];

$deskripsi = [
    1 => "Cuci bersih dan kering siap pakai.",
    2 => "Pakaian bersih, harum, dan rapi disetrika.",
    3 => "Perawatan khusus untuk jas, kebaya, atau sepatu.",
    4 => "Layanan setrika tanpa pencucian."
];

$estimasi = [
    1 => "Est. 1 Hari",
    2 => "Est. 1 Hari",
    3 => "Est. 2 - 3 Hari",
    4 => "Est. 2 Hari"
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laundry Tel-U - Customer</title>

<style>

*{
    box-sizing:border-box;
    margin:0;
    padding:0;
}

body{
    font-family:Arial, Helvetica, sans-serif;
    color:#333;
    background:#fff;
    
}

.container{
    width:100%;
    max-width:1200px;
    margin:auto;
    padding:0 20px;
}

.navbar{ 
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

.navbar-brand{
    font-weight:bold;
    font-size:24px;
    color:#E1251B;
}

.hero{ 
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

.layanan-section{
    padding:80px 0;
    text-align:center;
}

.section-title{
    font-size:32px;
    margin-bottom:10px;
}

.section-subtitle{
    color:#777;
    margin-bottom:50px;
}

.row-layanan{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:25px;
}

.col-layanan{
    width:260px;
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

.service-img{
    width:100%;
    height:160px;
    object-fit:contain;
    margin-bottom:15px;
}

.card-service h4{
    margin-bottom:10px;
}

.card-service p{
    color:#666;
    font-size:14px;
    margin-bottom:10px;
}

.price{
    color:#E1251B;
    font-size:18px;
    font-weight:bold;
    margin-top:15px;
}

footer{
    background:#f8f9fa;
    padding:40px 0;
    text-align:center;
    margin-top:50px;
}

footer h4{
    color:#E1251B;
    margin-bottom:10px;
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

</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<nav class="navbar">
    <div class="container">
        <div class="navbar-brand">
            Laundry Tel-U
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <h1>Laundry Wangi & Bersih</h1>
        <p>Jl. Telekomunikasi No.87, Sukapura</p>
    </div>
</section>

<section class="layanan-section">

    <div class="container">

        <h2 class="section-title">Daftar Layanan</h2>

        <p class="section-subtitle">
            Pilih jenis layanan yang sesuai dengan kebutuhan pakaian Anda
        </p>

        <div class="row-layanan">

            <?php foreach($response['data'] as $layanan){ ?>

                <div class="col-layanan">

                    <div class="card-service">

                        <img
                            src="<?php echo $gambar[$layanan['id']]; ?>"
                            class="service-img"
                            alt="<?php echo htmlspecialchars($layanan['nama_layanan']); ?>"
                        >                   
                        <h4>
                            <?php echo htmlspecialchars($layanan['nama_layanan']); ?>
                        </h4>

                        <p>
                            <?php echo $deskripsi[$layanan['id']] ?? 'Layanan Laundry'; ?>
                        </p>

                        <p>
                            <?php echo $estimasi[$layanan['id']] ?? ''; ?>
                        </p>

                        <div class="price">
                            Rp <?php echo number_format($layanan['harga_per_kg'],0,',','.'); ?>/kg
                        </div>

                    </div>

                </div>

            <?php } ?>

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
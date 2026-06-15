<?php 
include 'koneksi.php'; 

$bulan_indo = [
    '01' => 'Januari',   '02' => 'Februari', '03' => 'Maret',
    '04' => 'April',     '05' => 'Mei',      '06' => 'Juni',
    '07' => 'Juli',      '08' => 'Agustus',  '09' => 'September',
    '10' => 'Oktober',   '11' => 'November', '12' => 'Desember'
];

$hari_indo = [
    'Sunday'    => 'Minggu',
    'Monday'    => 'Senin',
    'Tuesday'   => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday'  => 'Kamis',
    'Friday'    => 'Jumat',
    'Saturday'  => 'Sabtu'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>History Pemesanan</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}
body{
    background:#f5f5f5;
}
.navbar{
    width:100%;
    background:white;
    box-shadow:0 2px 15px rgba(0,0,0,0.08);
    position:fixed;
    top:0;
    z-index:1000;
}
.nav-container{
    width:90%;
    max-width:1200px;
    margin:auto;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 0;
}
.logo{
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
.main{
    width:90%;
    max-width:1200px;
    margin:auto;
    padding-top:120px;
    padding-bottom:50px;
}
.page-header{
    margin-bottom:35px;
}
.page-header h1{
    font-size:42px;
    color:#222;
    margin-bottom:10px;
}
.page-header span{
    color:#E1251B;
}
.history-box{
    background:white;
    border-radius:30px;
    padding:35px;
    box-shadow:0 10px 40px rgba(0,0,0,0.08);
}
.date-section{
    margin-bottom:40px;
}
.date-section:last-child{
    margin-bottom: 0;
}
.date-title{
    font-size:22px;
    font-weight:bold;
    color:#444;
    border-left:5px solid #E1251B;
    padding-left:14px;
    margin-bottom:20px;
}
.order-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}
.order-card{
    background:#fff;
    border:1px solid #eee;
    border-radius:20px;
    padding:20px;
    transition:.3s;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.order-card:hover{
    border-color:#E1251B;
}
.order-card h3{
    color:#E1251B;
    margin-bottom:12px;
}
.order-card p{
    color:#555;
    margin-bottom:8px;
    font-size:15px;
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
.price{
    margin-top:15px;
    font-size:20px;
    font-weight:bold;
    color:#E1251B;
}
.empty{
    text-align:center;
    padding:50px;
    color:#777;
    font-size:18px;
}

@media(max-width:768px){
    .page-header h1{
        font-size:34px;
    }
    .menu a{
        margin-left:15px;
        font-size:14px;
    }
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

    <div class="page-header">
        <h1>History <span>Pemesanan</span></h1>
    </div>

    <div class="history-box">
        <?php
        $query_history = "SELECT orders.*, services.nama_layanan 
                          FROM orders 
                          JOIN services ON orders.id_layanan = services.id 
                          ORDER BY orders.created_at DESC";
        
        $result_history = mysqli_query($conn, $query_history);

        if(mysqli_num_rows($result_history) > 0) {
            
            $tanggal_sebelumnya = "";

            while($row = mysqli_fetch_assoc($result_history)) {
                
                $waktu_transaksi = strtotime($row['created_at']); 
                $hari_format = date('l', $waktu_transaksi);
                $nama_hari   = $hari_indo[$hari_format];
                $tgl_angka   = date('d', $waktu_transaksi);
                $kode_bulan  = date('m', $waktu_transaksi);
                $nama_bulan  = $bulan_indo[$kode_bulan];
                $tahun       = date('Y', $waktu_transaksi);
                $tanggal_sekarang = $nama_hari . ", " . $tgl_angka . " " . $nama_bulan . " " . $tahun;
                $jam_menit        = date('H:i', $waktu_transaksi);

                if ($tanggal_sekarang != $tanggal_sebelumnya) {
                    if ($tanggal_sebelumnya != "") {
                        echo '</div></div>'; 
                    }
                    ?>
                    <div class="date-section">
                        <div class="date-title">
                            <?php echo $tanggal_sekarang; ?>
                        </div>
                        <div class="order-grid">
                    <?php
                    $tanggal_sebelumnya = $tanggal_sekarang;
                }
                ?>
                
                <div class="order-card">
                    <div>
                        <h3><?php echo htmlspecialchars($row['nama_pelanggan']); ?></h3>
                        <p><strong>Jenis Layanan :</strong> <?php echo htmlspecialchars($row['nama_layanan']); ?></p>
                        <p><strong>Est. Berat :</strong> <?php echo $row['berat']; ?> Kg</p>
                        <p><strong>Jam :</strong> <?php echo $jam_menit; ?></p>
                        
                        <p>
                            <strong>Status :</strong>

                            <span class="statusPesanan">

                            <?php if ($row['status_pesanan'] == 'Selesai') { ?>

                                <span style="color:#28a745;font-weight:bold;background:#e8f5e9;padding:2px 8px;border-radius:6px;">
                                    Selesai
                                </span>

                            <?php } else { ?>

                                <span style="color:#fd7e14;font-weight:bold;background:#fff3cd;padding:2px 8px;border-radius:6px;">
                                    Proses
                                </span>

                            <?php } ?>

                            </span>
                        </p>
                        
                        <div class="price">
                            Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?>
                        </div>
                    </div>

                    <div style="margin-top: 20px;">
                        <?php if ($row['status_pesanan'] != 'Selesai') { ?>
                            <button
                                class="btnSelesai"
                                data-id="<?php echo $row['id']; ?>"
                                style="
                                display:block;
                                width:100%;
                                text-align:center;
                                background:#fd7e14;
                                color:white;
                                border:none;
                                padding:10px;
                                border-radius:10px;
                                font-size:14px;
                                font-weight:bold;
                                cursor:pointer;
                                transition:.3s;
                                ">
                                Tandai Selesai
                            </button>
                        <?php } else { ?>
                            <div style="text-align: center; color: #28a745; font-size: 13px; font-style: italic; padding: 9px; border: 1px dashed #28a745; border-radius: 10px; background: #f4fff4; font-weight: 500;">
                                Laundry Selesai & Diambil
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <?php 
            }
            echo '</div></div>'; 
        } else {
            echo "<div class='empty'>Belum ada riwayat transaksi pemesanan di database.</div>";
        }
        ?>
    </div>

</section>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="ajax.js"></script>
</body>
</html>
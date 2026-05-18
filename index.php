<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BubbleWash - Jasa Laundry Profesional</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; color: #333; }
        .navbar { background: white; box-shadow: 0 2px 15px rgba(0,0,0,0.1); }
        .hero { 
            background: linear-gradient(rgba(13, 110, 253, 0.8), rgba(13, 110, 253, 0.8)), url('https://images.unsplash.com/photo-1545173168-9f1947eebd01?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80');
            background-size: cover;
            background-position: center;
            padding: 100px 0;
            color: white;
        }
        .card-service {
            border: none;
            transition: 0.3s;
            border-radius: 15px;
        }
        .card-service:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .icon-box {
            width: 60px;
            height: 60px;
            background: #e7f1ff;
            color: #0d6efd;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .track-section {
            margin-top: -50px;
            z-index: 10;
            position: relative;
        }
        footer { background: #f8f9fa; padding: 50px 0; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#"><i class="bi bi-droplet-fill"></i> Laundry Tel-U</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-link">Home</li>
                    <li class="nav-link">Layanan</li>
                    <li class="nav-link">Harga</li>
                    <li class="nav-item">
                        <a class="btn btn-primary ms-lg-3 px-4" href="form_pesan.php">Pesan Sekarang</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Laundry Wangi & Bersih <br></h1>
            <p class="lead mb-5">Cukup isi form, kami jemput, kami cuci, dan kami antar kembali ke depan pintu Anda.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="form_pesan.php" class="btn btn-light btn-lg px-4 fw-bold text-primary">Mulai Laundry</a>
                <a href="#layanan" class="btn btn-outline-light btn-lg px-4">Lihat Layanan</a>
            </div>
        </div>
    </section>

    <!-- Track Order Section -->
    <section class="track-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow-sm p-4 border-0">
                        <form action="status.php" method="GET" class="row g-3 align-items-center">
                            <div class="col-md-8">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                                    <input type="text" name="kode" class="form-control border-start-0 shadow-none" placeholder="Masukkan Kode Order (Contoh: LND-1234)" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-dark w-100 py-2">Lacak Status</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="layanan" class="py-5 mt-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Layanan Unggulan Kami</h2>
                <p class="text-muted">Pilih jenis layanan yang sesuai dengan kebutuhan pakaian Anda</p>
            </div>
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="card card-service p-4">
                        <div class="icon-box mx-auto">
                            <i class="bi bi-wind"></i>
                        </div>
                        <h4>Cuci Kering</h4>
                        <p class="text-muted">Cuci bersih dan kering siap pakai hanya dalam 24 jam.</p>
                        <h5 class="text-primary fw-bold">Rp 6.000 /kg</h5>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-service p-4">
                        <div class="icon-box mx-auto">
                            <i class="bi bi-layers"></i>
                        </div>
                        <h4>Cuci Setrika</h4>
                        <p class="text-muted">Pakaian bersih, harum, dan rapi disetrika satu per satu.</p>
                        <h5 class="text-primary fw-bold">Rp 8.000 /kg</h5>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-service p-4">
                        <div class="icon-box mx-auto">
                            <i class="bi bi-stars"></i>
                        </div>
                        <h4>Cuci Spesial</h4>
                        <p class="text-muted">Perawatan khusus untuk jas, kebaya, atau sepatu kesayangan.</p>
                        <h5 class="text-primary fw-bold">Mulai Rp 15.000</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <h4 class="fw-bold text-primary mb-3">BubbleWash</h4>
            <p class="text-muted mb-4">Solusi laundry praktis untuk mahasiswa dan keluarga.</p>
            <div class="d-flex justify-content-center gap-3 mb-4">
                <a href="#" class="btn btn-outline-primary btn-sm rounded-circle"><i class="bi bi-instagram"></i></a>
                <a href="#" class="btn btn-outline-primary btn-sm rounded-circle"><i class="bi bi-whatsapp"></i></a>
                <a href="#" class="btn btn-outline-primary btn-sm rounded-circle"><i class="bi bi-facebook"></i></a>
            </div>
            <hr class="w-25 mx-auto">
            <p class="small text-muted mt-3 mb-0">&copy; 2023 BubbleWash. Dibuat untuk Tugas Besar Pemrograman Web.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kha Hotel - Experience Excellence</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fff; }

        /* Navbar Custom */
        .navbar { background-color: rgba(0,0,0,0.9) !important; backdrop-filter: blur(10px); }
        .navbar-brand img { height: 45px; object-fit: contain; }

        /* User Dropdown Styling */
        .dropdown-menu { border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-radius: 12px; min-width: 200px; }
        .dropdown-item { padding: 10px 20px; transition: 0.3s; font-size: 0.9rem; }
        .dropdown-item:hover { background-color: #f8f9fa; color: #4e73df; }

        /* Modern Carousel Slider */
        .carousel-item {
            height: 85vh;
            min-height: 500px;
            background: no-repeat center center scroll;
            background-size: cover;
        }
        .carousel-caption {
            bottom: 35%;
            z-index: 2;
            text-shadow: 2px 2px 15px rgba(0,0,0,0.6);
        }
        .carousel-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
        }

        /* Section Informasi Fasilitas */
        .info-section { padding: 80px 0; background: #fdfdfd; }
        .section-title { font-weight: 600; margin-bottom: 50px; position: relative; }
        .section-title::after {
            content: '';
            width: 60px;
            height: 3px;
            background: #4e73df;
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
        }

        .facility-card {
            border: none;
            padding: 30px;
            text-align: center;
            border-radius: 20px;
            transition: all 0.4s ease;
            background: #fff;
        }
        .facility-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.05);
        }
        .facility-icon {
            font-size: 3rem;
            color: #4e73df;
            margin-bottom: 20px;
            display: inline-block;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="assets/img/logo.png" alt="Logo"> 
            <span class="ms-2 fw-bold text-uppercase">Kha Hotel</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="ms-auto d-flex align-items-center">
                <a href="rooms.php" class="btn btn-outline-light me-3 px-4">Lihat Kamar</a>

                <?php 
                // Cek apakah ada session nama (baik admin maupun user)
                $displayName = $_SESSION['admin_name'] ?? $_SESSION['user_name'] ?? null;
                
                if($displayName) { ?>
                    <div class="dropdown">
                        <button class="btn btn-warning dropdown-toggle fw-bold px-3 shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-circle-user me-2"></i>Halo, <?php echo htmlspecialchars($displayName); ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end mt-2">
                            <li>
                                <a class="dropdown-item" href="profil.php">
                                    <i class="fa-solid fa-user me-2 text-muted"></i>Profil Saya
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="riwayat_pesanan.php">
                                    <i class="fa-solid fa-clock-rotate-left me-2 text-muted"></i>Riwayat Pesanan
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger fw-bold" href="logout.php">
                                    <i class="fa-solid fa-sign-out-alt me-2"></i>Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php } else { ?>
                    <a href="login.php" class="btn btn-warning px-4 fw-bold shadow-sm">Login</a>
                <?php } ?>
            </div>
        </div>
    </div>
</nav>

<div id="hotelCarousel" class="carousel slide carousel-fade shadow" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#hotelCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#hotelCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#hotelCarousel" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active" style="background-image: url('assets/img/gambar hotel.jpeg');">
            <div class="carousel-overlay"></div>
            <div class="carousel-caption text-center">
                <h1 class="display-2 fw-bold">Kemewahan Tak Terbatas</h1>
                <p class="lead">Nikmati istirahat berkualitas dengan pelayanan bintang lima kami.</p>
            </div>
        </div>
        <div class="carousel-item" style="background-image: url('assets/img/pemandangan.jpeg');">
            <div class="carousel-overlay"></div>
            <div class="carousel-caption text-center">
                <h1 class="display-2 fw-bold">Pemandangan Menakjubkan</h1>
                <p class="lead">Lokasi strategis di pusat kota dengan akses ke berbagai tempat wisata.</p>
            </div>
        </div>
        <div class="carousel-item" style="background-image: url('assets/img/kenyamanan.jpeg');">
            <div class="carousel-overlay"></div>
            <div class="carousel-caption text-center">
                <h1 class="display-2 fw-bold">Kenyamanan Prioritas Kami</h1>
                <p class="lead">Didesain khusus untuk memenuhi kebutuhan bisnis dan liburan Anda.</p>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#hotelCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#hotelCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<section class="info-section">
    <div class="container">
        <div class="text-center">
            <h2 class="section-title">Fasilitas Eksklusif</h2>
            <p class="text-muted mb-5">Kami menyediakan berbagai fasilitas unggulan untuk kenyamanan menginap Anda</p>
        </div>
        
        <div class="row g-4 text-center">
            <div class="col-md-3 col-sm-6">
                <div class="facility-card shadow-sm border h-100">
                    <i class="fa-solid fa-wifi facility-icon"></i>
                    <h5 class="fw-bold">Free Wi-Fi</h5>
                    <p class="small text-muted">Koneksi internet super cepat di seluruh area hotel.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="facility-card shadow-sm border h-100">
                    <i class="fa-solid fa-person-swimming facility-icon"></i>
                    <h5 class="fw-bold">Pool & Spa</h5>
                    <p class="small text-muted">Kolam renang rooftop dan layanan spa relaksasi.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="facility-card shadow-sm border h-100">
                    <i class="fa-solid fa-utensils facility-icon"></i>
                    <h5 class="fw-bold">Restaurant</h5>
                    <p class="small text-muted">Hidangan lokal dan internasional dari chef ternama.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="facility-card shadow-sm border h-100">
                    <i class="fa-solid fa-dumbbell facility-icon"></i>
                    <h5 class="fw-bold">Gym Center</h5>
                    <p class="small text-muted">Pusat kebugaran lengkap untuk menjaga stamina Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="bg-dark text-white text-center py-4 mt-auto">
    <div class="container">
        <p class="mb-0 opacity-75">&copy; 2026 Kha Hotel Luxury. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
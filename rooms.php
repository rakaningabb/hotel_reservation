<?php
session_start();

// --- 1. KONEKSI DATABASE ORACLE ---
$username = "system";
$password = "rakha9806"; 
$database = "//localhost:1522/FREE";

$conn = oci_connect($username, $password, $database);

if (!$conn) {
    $e = oci_error();
    die("Koneksi Gagal: " . htmlentities($e['message'], ENT_QUOTES));
}

// --- 2. QUERY AMBIL DATA KAMAR ---
// Mengambil data real dari tabel rooms yang Anda tunjukkan
$query = "SELECT * FROM rooms ORDER BY price ASC";
$stid = oci_parse($conn, $query);
oci_execute($stid);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Kamar - Kha Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .room-hero {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('assets/img/gambar hotel.jpeg');
            background-size: cover; background-position: center; height: 300px;
            display: flex; align-items: center; justify-content: center; color: white; margin-bottom: 50px;
        }
        .room-card { border: none; border-radius: 20px; overflow: hidden; transition: all 0.4s ease; background: #fff; height: 100%; }
        .room-card:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important; }
        
        .carousel-item { height: 250px; }
        .carousel-item img { width: 100%; height: 100%; object-fit: cover; }
        
        .badge-status {
            position: absolute; top: 15px; right: 15px; z-index: 5;
            padding: 8px 15px; border-radius: 50px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase;
        }
        .room-content { padding: 25px; }
        .room-price { color: #4e73df; font-size: 1.25rem; font-weight: 600; }
        .btn-book { border-radius: 12px; padding: 12px; font-weight: 600; }
        .btn-back { position: absolute; top: 20px; left: 20px; z-index: 10; }
    </style>
</head>
<body>

<section class="room-hero text-center position-relative">
    <a href="index.php" class="btn btn-outline-light btn-back">
        <i class="fa-solid fa-arrow-left me-2"></i>Kembali
    </a>
    <div>
        <h1 class="display-4 fw-bold">Koleksi Kamar Kami</h1>
        <p class="lead">Geser gambar untuk melihat detail interior kamar</p>
    </div>
</section>

<div class="container mb-5">
    <div class="row g-4">
        <?php 
        $counter = 0; 
        while (($room = oci_fetch_array($stid, OCI_ASSOC)) != false): 
            $counter++;
            $tipe = strtoupper($room['TYPE']);
            
            // Logika gambar berdasarkan data di database
            if (strpos($tipe, 'DELUXE') !== false) {
                $img1 = "assets/img/deluxe.jpeg"; $img2 = "assets/img/deluxe2.jpeg";
            } elseif (strpos($tipe, 'SUITE') !== false) {
                $img1 = "assets/img/suite.jpeg"; $img2 = "assets/img/suite2.jpeg";
            } else {
                $img1 = "assets/img/standart.jpeg"; $img2 = "assets/img/standart2.jpeg";
            }

            $harga_format = number_format($room['PRICE'], 0, ',', '.');
            $is_available = (strtolower($room['STATUS']) == 'available');
            $carouselID = "carouselRoom" . $counter;
        ?>
        <div class="col-lg-4 col-md-6">
            <div class="card room-card shadow-sm position-relative">
                
                <div id="<?php echo $carouselID; ?>" class="carousel slide" data-bs-ride="carousel">
                    <span class="badge <?php echo $is_available ? 'bg-success' : 'bg-danger'; ?> badge-status shadow-sm">
                        <i class="fa-solid <?php echo $is_available ? 'fa-check-circle' : 'fa-times-circle'; ?> me-1"></i>
                        <?php echo $room['STATUS']; ?>
                    </span>
                    
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="<?php echo $img1; ?>" onerror="this.src='https://via.placeholder.com/800x600?text=Kamar+Kha+Hotel'">
                        </div>
                        <div class="carousel-item">
                            <img src="<?php echo $img2; ?>" onerror="this.src='https://via.placeholder.com/800x600?text=Interior+Kha+Hotel'">
                        </div>
                    </div>
                    
                    <button class="carousel-control-prev" type="button" data-bs-target="#<?php echo $carouselID; ?>" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#<?php echo $carouselID; ?>" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                </div>

                <div class="room-content text-center">
                    <h4 class="fw-bold mb-2"><?php echo $room['TYPE']; ?> Room</h4>
                    <p class="room-price mb-4">
                        Rp <?php echo $harga_format; ?> <span class="text-muted small fw-normal">/ malam</span>
                    </p>
                    
                    <div class="d-flex justify-content-center gap-2 mb-3 text-muted small">
                        <span><i class="fa-solid fa-wifi me-1"></i> WiFi</span>
                        <span><i class="fa-solid fa-bath me-1"></i> Bath</span>
                        <span><i class="fa-solid fa-tv me-1"></i> TV</span>
                    </div>

                    <a href="booking.php?room_id=<?php echo $room['ID']; ?>" 
                       class="btn <?php echo $is_available ? 'btn-primary' : 'btn-secondary disabled'; ?> w-100 btn-book shadow-sm">
                        <i class="fa-solid <?php echo $is_available ? 'fa-calendar-check' : 'fa-lock'; ?> me-2"></i>
                        <?php echo $is_available ? 'Pesan Kamar Ini' : 'Penuh'; ?>
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<footer class="bg-dark text-white text-center py-4">
    <div class="container">
        <p class="mb-0 opacity-75">&copy; 2026 Kha Hotel Luxury. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
oci_free_statement($stid);
oci_close($conn);
?>
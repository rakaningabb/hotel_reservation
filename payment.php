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

// --- 2. LOGIKA DATA PESANAN DINAMIS ---
// Ambil ID Booking dari session yang dibuat di proses_booking.php
$booking_id_raw = isset($_SESSION['current_booking_id']) ? $_SESSION['current_booking_id'] : '';

if (!empty($booking_id_raw)) {
    /**
     * EKSEKUSI QUERY JOIN:
     * Mengambil ID Booking dari tabel 'bookings'
     * Mengambil Type dan Price dari tabel 'rooms' berdasarkan room_id
     */
    $query = "SELECT b.booking_id, r.type, r.price 
              FROM bookings b 
              JOIN rooms r ON b.room_id = r.id 
              WHERE b.booking_id = :bid";
    
    $stid = oci_parse($conn, $query);
    oci_bind_by_name($stid, ":bid", $booking_id_raw);
    oci_execute($stid);

    $row = oci_fetch_array($stid, OCI_ASSOC);
    
    if ($row) {
        // Data berhasil ditarik dari database
        $tipe_kamar = $row['TYPE'];
        $total_bayar = number_format($row['PRICE'], 0, ',', '.');
        $display_id = "KHA-" . $row['BOOKING_ID'];
    } else {
        // Jika ID session ada tapi data tidak ditemukan di DB
        $tipe_kamar = "Data Tidak Ditemukan";
        $total_bayar = "0";
        $display_id = "N/A";
    }
} else {
    // Fallback/Cadangan jika user langsung akses file tanpa booking dulu
    $tipe_kamar = "Standard";
    $total_bayar = "1.200.000";
    $display_id = "KHA-" . rand(1000, 9999);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran QRIS - Kha Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --qris-magenta: #e1197e;
            --qris-blue: #0094d9;
            --primary: #4e73df;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f9fc;
            color: #333;
        }

        .payment-card {
            max-width: 500px;
            margin: 50px auto;
            border: none;
            border-radius: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            background: #fff;
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .qris-header {
            background: #fff;
            padding: 20px;
            text-align: center;
            border-bottom: 2px solid #f0f0f0;
        }

        .qris-logo {
            width: 120px;
            margin-bottom: 10px;
        }

        .qr-container {
            padding: 30px;
            text-align: center;
            background: #fff;
        }

        .qr-frame {
            border: 2px solid #eee;
            border-radius: 20px;
            padding: 15px;
            display: inline-block;
            background: #fff;
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .qr-frame:hover {
            transform: scale(1.02);
        }

        .qr-image {
            width: 250px;
            height: 250px;
            object-fit: contain;
            border-radius: 10px;
        }

        .timer-box {
            background: #fff3f3;
            color: #d9534f;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 700;
            display: inline-block;
            margin-bottom: 20px;
            font-size: 0.9rem;
            border: 1px solid #ffcccc;
        }

        .amount-display {
            background: #f4f7fe;
            padding: 20px;
            border-radius: 20px;
            margin: 0 30px 30px 30px;
            text-align: center;
            border: 1px dashed #4e73df;
        }

        .btn-confirm {
            background: linear-gradient(135deg, var(--primary), #224abe);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 15px;
            width: 85%;
            font-weight: 700;
            margin-bottom: 20px;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.3);
        }

        .btn-confirm:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(78, 115, 223, 0.4);
            color: white;
        }

        .step-item {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 12px;
            text-align: left;
            display: flex;
            align-items: flex-start;
        }

        .step-number {
            background: #4e73df;
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            margin-right: 10px;
            flex-shrink: 0;
            margin-top: 2px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="payment-card">
        <div class="qris-header">
            <img src="https://upload.wikimedia.org/wikipedia/commons/a/a2/Logo_QRIS.svg" class="qris-logo" alt="QRIS Logo">
            <p class="text-muted small mb-0">ID Pesanan: <span class="fw-bold text-dark"><?php echo $display_id; ?></span></p>
        </div>

        <div class="qr-container">
            <div class="timer-box">
                <i class="fa-regular fa-clock me-2"></i>Selesaikan dalam <span id="timer">15:00</span>
            </div>
            
            <div class="qr-frame shadow-sm">
                <img src="assets/img/qris_hotel.png" class="qr-image" alt="QRIS Resmi Kha Hotel">
            </div>
            
            <p class="fw-bold mb-1 text-uppercase">Kha Hotel Luxury</p>
            <p class="small text-muted mb-0">Tipe Kamar: <strong><?php echo $tipe_kamar; ?> Room</strong></p>
            <p class="text-xs text-muted" style="font-size: 0.7rem;">NMU ID: ID1234567890</p>
        </div>

        <div class="amount-display">
            <p class="small text-muted mb-1">Total yang Harus Dibayar</p>
            <h2 class="fw-bold text-primary mb-0">Rp <?php echo $total_bayar; ?></h2>
        </div>

        <div class="text-center px-4 pb-4">
            <form action="proses_konfirmasi.php" method="POST">
                <input type="hidden" name="booking_id" value="<?php echo $booking_id_raw; ?>">
                <button type="submit" class="btn-confirm">
                    <i class="fa-solid fa-check-double me-2"></i>SAYA SUDAH BAYAR
                </button>
            </form>
            
            <div class="px-3 mb-4">
                <div class="step-item">
                    <div class="step-number">1</div>
                    <span>Buka aplikasi m-banking atau e-wallet (Gopay, OVO, Dana, dll).</span>
                </div>
                <div class="step-item">
                    <div class="step-number">2</div>
                    <span>Pilih menu <b>Scan/Bayar</b> dan arahkan kamera ke QR Code di atas.</span>
                </div>
                <div class="step-item">
                    <div class="step-number">3</div>
                    <span>Masukkan PIN dan klik tombol di atas jika sudah berhasil transfer.</span>
                </div>
            </div>

            <a href="rooms.php" class="text-decoration-none small text-muted mt-2 d-inline-block">
                <i class="fa-solid fa-chevron-left me-1"></i> Kembali ke Pilih Kamar
            </a>
        </div>
    </div>
</div>

<script>
    // Script Countdown 15 Menit
    let time = 900; 
    const timerElement = document.getElementById('timer');

    const countdown = setInterval(() => {
        let minutes = Math.floor(time / 60);
        let seconds = time % 60;
        
        minutes = minutes < 10 ? '0' + minutes : minutes;
        seconds = seconds < 10 ? '0' + seconds : seconds;
        
        timerElement.innerHTML = `${minutes}:${seconds}`;
        
        if (time <= 0) {
            clearInterval(countdown);
            timerElement.innerHTML = "EXPIRED";
        }
        
        time--;
    }, 1000);
</script>

</body>
</html>

<?php
// Bebaskan statement dan tutup koneksi di akhir file
if(isset($stid)) oci_free_statement($stid);
oci_close($conn);
?>
<?php
session_start();
// Koneksi Oracle
$username = "system";
$password = "rakha9806"; 
$database = "//localhost:1522/FREE";
$conn = oci_connect($username, $password, $database);

// Mengambil ID dari URL (Contoh: booking.php?room_id=21)
$room_id_url = isset($_GET['room_id']) ? $_GET['room_id'] : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - Kha Hotel Luxury</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <style>
        :root { --primary-color: #4e73df; --accent-color: #224abe; --glass-bg: rgba(255, 255, 255, 0.85); }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('assets/img/gambar hotel.jpeg');
            background-size: cover; background-position: center; background-attachment: fixed;
            min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;
        }
        .booking-card {
            background: var(--glass-bg); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);
            border-radius: 30px; border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2); padding: 50px; width: 100%; max-width: 600px;
        }
        .form-label { font-weight: 600; font-size: 0.85rem; color: #444; margin-bottom: 8px; }
        .form-control, .form-select { border-radius: 15px; padding: 12px 15px; border: 1px solid #ddd; }
        .btn-confirm {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            border: none; border-radius: 15px; padding: 15px; font-weight: 700; color: white; width: 100%;
        }
    </style>
</head>
<body>

<div class="booking-card">
    <div class="header-section text-center mb-5">
        <i class="fa-solid fa-hotel fa-3x text-primary mb-3"></i>
        <h2>Formulir Reservasi</h2>
        <p class="text-muted small">Lengkapi data perjalanan Anda.</p>
    </div>

    <form action="proses_booking.php" method="POST">
        <input type="hidden" name="room_id" value="<?php echo htmlspecialchars($room_id_url); ?>">

        <div class="mb-3">
            <label class="form-label">Tipe Kamar Terpilih (ID)</label>
            <input type="text" class="form-control bg-light" value="<?php echo ($room_id_url == '21') ? 'Suite Room' : (($room_id_url == '2') ? 'Deluxe Room' : 'Standard Room'); ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Lengkap Sesuai ID</label>
            <input type="text" name="customer_name" class="form-control" placeholder="Contoh: Rakha Andika" required>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label">Check-in</label>
                <input type="text" name="check_in" id="checkin_date" class="form-control" placeholder="Pilih Tanggal" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Check-out</label>
                <input type="text" name="check_out" id="checkout_date" class="form-control" placeholder="Pilih Tanggal" required>
            </div>
        </div>

        <button type="submit" name="submit_booking" class="btn btn-confirm">
            <i class="fa-solid fa-paper-plane me-2"></i> Konfirmasi Pesanan
        </button>

        <div class="text-center mt-4">
            <a href="rooms.php" class="text-muted text-decoration-none small">
                <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Galeri
            </a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    flatpickr("#checkin_date", { minDate: "today", dateFormat: "Y-m-d" });
    flatpickr("#checkout_date", { minDate: "today", dateFormat: "Y-m-d" });
</script>
</body>
</html>
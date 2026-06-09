<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = "system";
$password = "rakha9806"; 
$database = "//localhost:1522/FREE";
$conn = oci_connect($username, $password, $database);

$user_id = $_SESSION['user_id'];

$sql = "SELECT b.booking_id, r.type, b.check_in, b.check_out, b.status, r.price 
        FROM bookings b 
        JOIN rooms r ON b.room_id = CAST(r.id AS VARCHAR2(50))
        WHERE b.user_id = :v_uid 
        ORDER BY b.booking_id DESC";

$stid = oci_parse($conn, $sql);
oci_bind_by_name($stid, ":v_uid", $user_id);
oci_execute($stid);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Kha Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #fcfcfc; font-family: 'Plus Jakarta Sans', sans-serif; color: #333; }
        .header-section {
            background: #1a1a1a;
            color: white;
            padding: 60px 0;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
            margin-bottom: -50px;
        }
        .order-card {
            background: white;
            border-radius: 20px;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0,0,0,0.03);
            margin-bottom: 20px;
        }
        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        .status-badge {
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        .badge-pending { background: #fff8e1; color: #ffa000; }
        .badge-success { background: #e8f5e9; color: #2e7d32; }
        .price-text { color: #1a1a1a; font-weight: 700; font-size: 1.2rem; }
        .date-box { background: #f8f9fa; border-radius: 12px; padding: 10px; }
    </style>
</head>
<body>

    <div class="header-section text-center">
        <div class="container">
            <h2 class="fw-bold">Riwayat Pesanan</h2>
            <p class="opacity-75">Kelola dan lihat detail perjalanan menginap Anda</p>
        </div>
    </div>

    <div class="container mb-5" style="position: relative; z-index: 10;">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <?php 
                $count = 0;
                while ($row = oci_fetch_array($stid, OCI_ASSOC)): 
                    $count++;
                ?>
                <div class="card order-card p-3 p-md-4">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center border-end d-none d-md-block">
                            <div class="small text-muted">ORDER ID</div>
                            <div class="fw-bold text-primary">#<?php echo $row['BOOKING_ID']; ?></div>
                        </div>
                        <div class="col-md-4">
                            <h5 class="fw-bold mb-1"><?php echo $row['TYPE']; ?> Room</h5>
                            <div class="d-flex align-items-center mt-3 date-box">
                                <div class="text-center flex-grow-1">
                                    <small class="d-block text-muted">Check In</small>
                                    <span class="small fw-bold"><?php echo $row['CHECK_IN']; ?></span>
                                </div>
                                <div class="px-3"><i class="fa-solid fa-arrow-right text-muted"></i></div>
                                <div class="text-center flex-grow-1">
                                    <small class="d-block text-muted">Check Out</small>
                                    <span class="small fw-bold"><?php echo $row['CHECK_OUT']; ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 text-center mt-3 mt-md-0">
                            <div class="small text-muted mb-1">Total Pembayaran</div>
                            <div class="price-text">Rp <?php echo number_format($row['PRICE'], 0, ',', '.'); ?></div>
                        </div>
                        <div class="col-md-3 text-md-end text-center mt-3 mt-md-0">
                            <?php 
                                $status = strtoupper($row['STATUS']);
                                $class = ($status == 'PENDING') ? 'badge-pending' : 'badge-success';
                            ?>
                            <span class="status-badge <?php echo $class; ?>">
                                <i class="fa-solid fa-circle fa-2xs me-1"></i> <?php echo $status; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>

                <?php if($count == 0): ?>
                    <div class="text-center bg-white p-5 rounded-4 shadow-sm">
                        <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" style="width: 100px; opacity: 0.3;" alt="">
                        <h5 class="mt-4 text-muted">Belum ada riwayat pesanan.</h5>
                        <a href="rooms.php" class="btn btn-primary mt-3 px-4 rounded-pill">Pesan Sekarang</a>
                    </div>
                <?php endif; ?>

                <div class="mt-5 text-center">
                    <a href="index.php" class="btn btn-outline-dark px-5 rounded-pill shadow-sm">
                        <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
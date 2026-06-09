<?php
session_start();
$booking_id = isset($_GET['id']) ? $_GET['id'] : 'N/A';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil - Kha Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f7fe;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .success-card {
            background: white;
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 450px;
            width: 100%;
        }
        .icon-box {
            width: 80px;
            height: 80px;
            background: #d4edda;
            color: #28a745;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: 0 auto 20px;
            animation: bounceIn 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        @keyframes bounceIn {
            0% { transform: scale(0); }
            100% { transform: scale(1); }
        }
        .booking-id-badge {
            background: #eef2ff;
            color: #4e73df;
            padding: 5px 15px;
            border-radius: 50px;
            font-weight: 700;
            display: inline-block;
            margin-bottom: 20px;
        }
        .btn-home {
            background: #4e73df;
            color: white;
            border-radius: 12px;
            padding: 12px 30px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            display: block;
        }
        .btn-home:hover {
            background: #224abe;
            color: white;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="success-card">
    <div class="icon-box">
        <i class="fa-solid fa-check"></i>
    </div>
    
    <h2 class="fw-bold mb-2">Pembayaran Berhasil!</h2>
    <p class="text-muted mb-4">Terima kasih telah melakukan pembayaran. Kamar Anda telah resmi dipesan.</p>
    
    <div class="booking-id-badge">
        ID PESANAN: KHA-<?php echo htmlspecialchars($booking_id); ?>
    </div>

    <div class="text-start mb-4 p-3 border rounded-3 bg-light">
        <small class="text-muted d-block">Metode Pembayaran</small>
        <span class="fw-bold">QRIS Dinamis</span>
        <hr class="my-2">
        <small class="text-muted d-block">Status</small>
        <span class="badge bg-success">Sudah Dibayar</span>
    </div>

    <a href="index.php" class="btn-home">
        <i class="fa-solid fa-house me-2"></i> Kembali ke Beranda
    </a>
    
    <p class="mt-4 small text-muted">E-Receipt telah dikirimkan ke email Anda.</p>
</div>

</body>
</html>
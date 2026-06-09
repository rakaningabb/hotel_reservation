<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Koneksi Database
$username = "system";
$password = "rakha9806"; 
$database = "//localhost:1522/FREE";
$conn = oci_connect($username, $password, $database);

$user_id = $_SESSION['user_id'];

$sql = "SELECT name, email, role FROM users WHERE id = :v_uid";
$stid = oci_parse($conn, $sql);
oci_bind_by_name($stid, ":v_uid", $user_id);
oci_execute($stid);
$user = oci_fetch_array($stid, OCI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Kha Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .profile-card { 
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 30px; 
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        .profile-header {
            background: #1a1a1a;
            padding: 40px;
            text-align: center;
            color: white;
        }
        .avatar-circle { 
            width: 110px; 
            height: 110px; 
            background: #f39c12; 
            color: white; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 45px; 
            border-radius: 50%; 
            margin: 0 auto 15px;
            border: 5px solid rgba(255,255,255,0.2);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .info-label { color: #888; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; }
        .info-value { color: #2d3436; font-weight: 600; font-size: 1.1rem; }
        .btn-back {
            border-radius: 15px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-back:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card profile-card">
                    <div class="profile-header">
                        <div class="avatar-circle">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <h3 class="fw-bold mb-0"><?php echo htmlspecialchars($user['NAME']); ?></h3>
                        <span class="badge bg-light text-dark mt-2 px-3 rounded-pill"><?php echo htmlspecialchars($user['ROLE']); ?></span>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <div class="mb-4">
                            <label class="info-label">Alamat Email</label>
                            <div class="info-value d-flex align-items-center">
                                <i class="fa-regular fa-envelope me-3 text-primary"></i>
                                <?php echo htmlspecialchars($user['EMAIL']); ?>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="info-label">ID Pengguna</label>
                            <div class="info-value d-flex align-items-center">
                                <i class="fa-solid fa-fingerprint me-3 text-primary"></i>
                                #USR-<?php echo str_pad($user_id, 4, "0", STR_PAD_LEFT); ?>
                            </div>
                        </div>
                        <hr class="my-4" style="opacity: 0.1;">
                        <div class="d-grid">
                            <a href="index.php" class="btn btn-dark btn-back">
                                <i class="fa-solid fa-house me-2"></i> Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
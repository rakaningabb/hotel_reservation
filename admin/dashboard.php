<?php
session_start();

// Proteksi Keamanan: Jika bukan admin, tendang keluar ke folder utama
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Dashboard | Kha Hotel Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-main: #f8fafc;
            --sidebar-bg: #0f172a; 
            --sidebar-hover: #1e293b;
            --accent-primary: #3b82f6; 
            --accent-gradient: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --card-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.04), 0 2px 6px -1px rgba(15, 23, 42, 0.02);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        #sidebar {
            min-width: 260px;
            max-width: 260px;
            background: var(--sidebar-bg);
            color: #fff;
            min-height: 100vh;
            position: fixed;
            transition: all 0.3s;
            box-shadow: 4px 0 20px rgba(0,0,0,0.05);
            z-index: 999;
        }

        #content {
            width: 100%;
            padding: 2.5rem;
            min-height: 100vh;
            margin-left: 260px;
            transition: all 0.3s;
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid #1e293b;
        }

        .sidebar-header h4 {
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(to right, #fff, #94a3b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        ul.components {
            padding: 1.5rem 1rem;
        }

        ul li {
            list-style: none;
            margin-bottom: 0.4rem;
        }

        ul li a {
            padding: 0.8rem 1.2rem;
            font-size: 0.95rem;
            font-weight: 500;
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.2s ease;
        }

        ul li a:hover, ul li.active a {
            color: #fff;
            background: var(--sidebar-hover);
        }

        ul li.active a {
            background: var(--accent-gradient);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        ul li a i {
            font-size: 1.1rem;
            width: 24px;
        }

        .main-header {
            margin-bottom: 3rem;
        }

        .main-header h2 {
            font-weight: 800;
            letter-spacing: -1px;
        }

        .action-card {
            background: white;
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 24px;
            padding: 2.5rem 2rem;
            text-align: center;
            box-shadow: var(--card-shadow);
            text-decoration: none;
            color: var(--text-dark);
            display: block;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .action-card:hover {
            transform: translateY(-6px);
            border-color: var(--accent-primary);
            box-shadow: 0 20px 25px -5px rgba(59, 130, 246, 0.08), 0 10px 10px -5px rgba(59, 130, 246, 0.03);
            color: var(--accent-primary);
        }

        .action-icon-box {
            width: 68px;
            height: 68px;
            border-radius: 20px;
            background: #eff6ff;
            color: var(--accent-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 1.6rem;
            transition: all 0.25s ease;
        }

        .action-card:hover .action-icon-box {
            background: var(--accent-gradient);
            color: white;
            transform: scale(1.05);
        }

        .action-card h5 {
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #0f172a;
        }
        
        .action-card:hover h5 {
            color: var(--accent-primary);
        }

        .action-card p {
            font-size: 0.88rem;
            color: var(--text-muted);
            margin-bottom: 0;
        }

        @media(max-width: 768px) {
            #sidebar { margin-left: -260px; }
            #content { margin-left: 0; padding: 1.5rem; }
        }
    </style>
</head>
<body>

    <div class="wrapper">
        <nav id="sidebar">
            <div class="sidebar-header d-flex align-items-center gap-2">
                <i class="fa-solid fa-hotel text-primary fs-5"></i>
                <h4 class="mb-0">KHA HOTEL</h4>
            </div>

            <ul class="components">
                <li class="active">
                    <a href="dashboard.php"><i class="fa-solid fa-chart-pie"></i>Dashboard</a>
                </li>
                <li>
                    <a href="manage_reservations.php"><i class="fa-solid fa-calendar-check"></i>Total Reservasi</a>
                </li>
                <li>
                    <a href="manage_rooms.php"><i class="fa-solid fa-bed"></i>Status Kamar</a>
                </li>
                <li>
                    <a href="manage_users.php"><i class="fa-solid fa-users"></i>Data User</a>
                </li>
                <li style="margin-top: 4rem;">
                    <a href="../logout.php" class="text-danger"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
                </li>
            </ul>
        </nav>

        <div id="content">
            
            <header class="main-header">
                <h2 class="mb-1 text-dark">Selamat Datang, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>! ✨</h2>
                <p class="text-muted mb-0">Kelola data hotel Anda melalui panel kontrol modern ini.</p>
            </header>

            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <a href="manage_reservations.php" class="action-card">
                        <div class="action-icon-box">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <h5>Total Reservasi</h5>
                        <p>Lihat semua pesanan kamar, verifikasi check-in, dan log masuk tamu hotel.</p>
                    </a>
                </div>

                <div class="col-12 col-md-4">
                    <a href="manage_rooms.php" class="action-card">
                        <div class="action-icon-box" style="background: #ecfdf5; color: #10b981;">
                            <i class="fa-solid fa-bed"></i>
                        </div>
                        <h5>Status Kamar</h5>
                        <p>Pantau 100 ketersediaan unit kamar terisi atau kosong secara real-time otomatis.</p>
                    </a>
                </div>

                <div class="col-12 col-md-4">
                    <a href="manage_users.php" class="action-card">
                        <div class="action-icon-box" style="background: #fff7ed; color: #f97316;">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <h5>Data User</h5>
                        <p>Manajemen data akun pelanggan, hak akses sistem, dan direktori tamu terdaftar.</p>
                    </a>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
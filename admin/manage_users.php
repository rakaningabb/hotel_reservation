<?php
session_start();
include "../koneksi.php";

// Proteksi Keamanan: Gunakan strtolower agar toleran terhadap huruf besar/kecil (ADMIN / admin)
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Inisialisasi array penampung data untuk mencegah halaman blank jika query gagal
$users_list = [];

if (isset($conn) && $conn) {
    // Ambil data user dari database Oracle
    $query = "SELECT ID, NAME, EMAIL, ROLE FROM USERS ORDER BY ID ASC";
    $stid = oci_parse($conn, $query);
    
    if ($stid && @oci_execute($stid)) {
        while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS)) {
            $users_list[] = [
                'ID'    => $row['ID'],
                'NAME'  => $row['NAME']  ?? 'No Name',
                'EMAIL' => $row['EMAIL'] ?? '-',
                'ROLE'  => strtolower($row['ROLE'] ?? 'user')
            ];
        }
        oci_free_statement($stid);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User | Kha Hotel Admin</title>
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

        .table-card {
            background: white;
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 24px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
        }

        .custom-table {
            margin-bottom: 0;
            vertical-align: middle;
        }

        .custom-table thead th {
            background-color: #f8fafc;
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 1.2rem 1rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .custom-table tbody tr {
            transition: background-color 0.2s ease;
        }

        .custom-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .custom-table tbody td {
            padding: 1.2rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            font-size: 0.95rem;
        }

        .avatar-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e0f2fe;
            color: #0369a1;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
        }

        .badge-role {
            font-size: 0.75rem;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 50px;
            display: inline-block;
            letter-spacing: 0.5px;
        }

        .role-admin {
            background-color: #fee2e2;
            color: #ef4444;
        }

        .role-user {
            background-color: #e0f2fe;
            color: #0284c7;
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
                <li>
                    <a href="dashboard.php"><i class="fa-solid fa-chart-pie"></i>Dashboard</a>
                </li>
                <li>
                    <a href="manage_reservations.php"><i class="fa-solid fa-calendar-check"></i>Total Reservasi</a>
                </li>
                <li>
                    <a href="manage_rooms.php"><i class="fa-solid fa-bed"></i>Status Kamar</a>
                </li>
                <li class="active">
                    <a href="manage_users.php"><i class="fa-solid fa-users"></i>Data User</a>
                </li>
                <li style="margin-top: 4rem;">
                    <a href="../logout.php" class="text-danger"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
                </li>
            </ul>
        </nav>

        <div id="content">
            
            <header class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-extrabold mb-1" style="font-weight: 800; letter-spacing: -1px;">Manajemen Akun</h2>
                    <p class="text-muted mb-0">Total list hak akses akun terdaftar pada sistem hotel.</p>
                </div>
            </header>

            <div class="table-card">
                <div class="table-responsive">
                    <table class="table custom-table table-hover">
                        <thead>
                            <tr>
                                <th style="width: 80px;">ID</th>
                                <th>Pengguna</th>
                                <th>Alamat Email</th>
                                <th style="width: 150px;">Hak Akses</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($users_list)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Tidak ada data user ditemukan atau koneksi bermasalah.</td>
                            </tr>
                            <?php else: ?>
                                <?php 
                                foreach ($users_list as $user): 
                                    $initial = strtoupper(substr($user['NAME'], 0, 1));
                                ?>
                                <tr>
                                    <td class="fw-semibold text-secondary">#<?php echo $user['ID']; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar-circle"><?php echo $initial; ?></div>
                                            <div>
                                                <span class="fw-bold d-block text-dark"><?php echo htmlspecialchars($user['NAME']); ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-muted"><?php echo htmlspecialchars($user['EMAIL']); ?></span>
                                    </td>
                                    <td>
                                        <?php if ($user['ROLE'] === 'admin'): ?>
                                            <span class="badge-role role-admin">
                                                <i class="fa-solid fa-user-shield me-1"></i> ADMIN
                                            </span>
                                        <?php else: ?>
                                            <span class="badge-role role-user">
                                                <i class="fa-solid fa-user me-1"></i> USER
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
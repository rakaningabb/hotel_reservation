<?php
session_start();
include "../koneksi.php";

// Proteksi akses admin
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Query sinkronisasi dengan tabel BOOKINGS + JOIN untuk data lengkap
$query = "SELECT b.booking_id, u.name as customer_name, u.email as customer_email, 
                 r.type as room_type, b.check_in, b.check_out, b.status, r.price 
          FROM bookings b
          LEFT JOIN users u ON b.user_id = u.id
          LEFT JOIN rooms r ON b.room_id = CAST(r.id AS VARCHAR2(50))
          ORDER BY b.booking_id DESC";

$stid = oci_parse($conn, $query);
oci_execute($stid);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Reservations | Kha Hotel Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --admin-bg: #f8fafc;
            --sidebar-color: #1e293b;
            --accent-color: #3b82f6;
        }

        body { 
            background-color: var(--admin-bg); 
            font-family: 'Inter', sans-serif;
            color: #334155;
        }

        .admin-header {
            background: white;
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 2rem;
        }

        .page-title h2 { font-weight: 700; color: #0f172a; margin-bottom: 0; }
        
        .table-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .table { margin-bottom: 0; }
        .table thead { background-color: #f1f5f9; }
        .table thead th { 
            padding: 1rem; 
            font-size: 0.75rem; 
            text-transform: uppercase; 
            letter-spacing: 0.05em;
            color: #64748b;
            border: none;
        }

        .table tbody td { 
            padding: 1.25rem 1rem; 
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        .table tbody tr:hover { background-color: #f8fafc; }

        .status-pill {
            padding: 0.4rem 1rem;
            border-radius: 99px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .status-paid { background: #dcfce7; color: #166534; }
        .status-pending { background: #fef9c3; color: #854d0e; }

        .user-info .name { font-weight: 600; color: #1e293b; display: block; }
        .user-info .email { font-size: 0.8rem; color: #64748b; }

        .room-tag {
            background: #eff6ff;
            color: #1d4ed8;
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <header class="admin-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col">
                    <div class="page-title">
                        <h2>Reservations Master</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0" style="font-size: 0.8rem;">
                                <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none">Admin</a></li>
                                <li class="breadcrumb-item active">Manage Reservations</li>
                            </ol>
                        </nav>
                    </div>
                </div>
                <div class="col-auto">
                    <a href="dashboard.php" class="btn btn-outline-dark rounded-pill px-4 btn-sm fw-semibold text-decoration-none">
                        <i class="fa-solid fa-arrow-left me-2"></i>Dashboard
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="container-fluid px-4 mb-5">
        <div class="table-container">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Active Reservations</h5>
                <button class="btn btn-sm btn-light border" onclick="window.location.reload()">
                    <i class="fa-solid fa-rotate"></i>
                </button>
            </div>
            
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Customer</th>
                            <th>Room Info</th>
                            <th>Stay Period</th>
                            <th>Revenue</th>
                            <th class="text-center pe-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $hasData = false;
                        while ($row = oci_fetch_array($stid, OCI_ASSOC)): 
                            $hasData = true;
                            $status = strtoupper($row['STATUS']);
                            $statusClass = ($status == 'PAID' || $status == 'SUCCESS') ? 'status-paid' : 'status-pending';
                        ?>
                        <tr>
                            <td class="ps-4 fw-bold text-muted">#<?php echo $row['BOOKING_ID']; ?></td>
                            <td>
                                <div class="user-info">
                                    <span class="name"><?php echo htmlspecialchars($row['CUSTOMER_NAME'] ?? 'Guest User'); ?></span>
                                    <span class="email"><?php echo htmlspecialchars($row['CUSTOMER_EMAIL'] ?? '-'); ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="room-tag"><?php echo htmlspecialchars($row['ROOM_TYPE']); ?></span>
                            </td>
                            <td>
                                <div class="small fw-semibold">
                                    <i class="fa-regular fa-calendar-check text-primary me-1"></i> <?php echo $row['CHECK_IN']; ?>
                                    <br>
                                    <i class="fa-regular fa-calendar-xmark text-danger me-1"></i> <?php echo $row['CHECK_OUT']; ?>
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold text-dark">Rp <?php echo number_format($row['PRICE'], 0, ',', '.'); ?></span>
                            </td>
                            <td class="text-center pe-4">
                                <span class="status-pill <?php echo $statusClass; ?>">
                                    <i class="fa-solid fa-circle fa-2xs"></i> <?php echo $status; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        
                        <?php if (!$hasData): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fa-solid fa-folder-open fs-1 text-muted opacity-25 mb-3"></i>
                                <h6 class="text-muted">No reservations found in the system.</h6>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="p-3 bg-light border-top text-end px-4">
                <small class="text-muted">Kha Hotel Management System v1.0</small>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
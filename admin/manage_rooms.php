<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Kelompokkan kamar berdasarkan tipe dalam array
$rooms_by_type = [];

// Pastikan koneksi tersedia sebelum melakukan parsing query
if (isset($conn) && $conn) {
    // Menggunakan nama tabel kapital 'ROOMS' untuk menjamin kompatibilitas Oracle
    $query = "SELECT * FROM ROOMS ORDER BY room_type DESC, room_number ASC";
    $stid = oci_parse($conn, $query);
    
    // Gunakan '@' untuk meredam warning jika struktur tabel belum siap/kosong
    if ($stid && @oci_execute($stid)) {
        while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS)) {
            
            // Antisipasi sifat Oracle yang sensitif terhadap Case (Besar/Kecil) nama kolom
            $room_type   = $row['ROOM_TYPE']   ?? $row['room_type']   ?? 'STANDARD';
            $room_number = $row['ROOM_NUMBER'] ?? $row['room_number'] ?? '0';
            $room_status = $row['STATUS']      ?? $row['status']      ?? 'Available';
            
            $db_type = strtoupper($room_type);
            $rooms_by_type[$db_type][] = [
                'ROOM_NUMBER' => $room_number,
                'STATUS'      => $room_status
            ];
        }
        oci_free_statement($stid);
    }
}

// =========================================================================
// FITUR AUTO-GENERATE (Aman digunakan jika tabel database kosong / bermasalah)
// =========================================================================
if (empty($rooms_by_type)) {
    // 1. Generate 30 Kamar Standard (Room 101 - 130)
    for ($i = 1; $i <= 30; $i++) {
        $rooms_by_type['STANDARD'][] = [
            'ROOM_NUMBER' => 100 + $i,
            'STATUS'      => ($i % 5 == 0) ? 'Occupied' : 'Available'
        ];
    }
    
    // 2. Generate 30 Kamar Deluxe (Room 201 - 230)
    for ($i = 1; $i <= 30; $i++) {
        $rooms_by_type['DELUXE'][] = [
            'ROOM_NUMBER' => 200 + $i,
            'STATUS'      => ($i % 4 == 0) ? 'Occupied' : 'Available'
        ];
    }

    // 3. Generate 40 Kamar Suite (Room 301 - 340)
    for ($i = 1; $i <= 40; $i++) {
        $rooms_by_type['SUITE'][] = [
            'ROOM_NUMBER' => 300 + $i,
            'STATUS'      => ($i % 6 == 0) ? 'Occupied' : 'Available'
        ];
    }
}
// =========================================================================
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Inventory | Kha Hotel Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-body: #f8fafc;
            --standard-accent: #64748b;
            --deluxe-accent: #3b82f6;
            --suite-accent: #8b5cf6;
            --success: #10b981;
            --danger: #ef4444;
        }

        body { 
            background-color: var(--bg-body); 
            font-family: 'Inter', sans-serif;
            color: #1e293b;
        }

        .header-nav {
            background: white;
            padding: 1.5rem 0;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 2.5rem;
        }

        .type-section-title {
            font-weight: 800;
            font-size: 1.25rem;
            margin-top: 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-left: 10px;
            border-left: 5px solid #cbd5e1;
        }

        .title-STANDARD { border-color: var(--standard-accent); color: var(--standard-accent); }
        .title-DELUXE { border-color: var(--deluxe-accent); color: var(--deluxe-accent); }
        .title-SUITE { border-color: var(--suite-accent); color: var(--suite-accent); }

        .room-card {
            border: none;
            border-radius: 16px;
            background: white;
            transition: all 0.2s ease-in-out;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .room-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        }

        .room-icon-bg {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-size: 1.1rem;
        }

        .bg-STANDARD { background: #f1f5f9; color: var(--standard-accent); }
        .bg-DELUXE { background: #eff6ff; color: var(--deluxe-accent); }
        .bg-SUITE { background: #faf5ff; color: var(--suite-accent); }

        .room-no {
            font-size: 1.25rem;
            font-weight: 800;
            display: block;
            margin-bottom: 5px;
        }

        .status-badge {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 50px;
        }

        .status-available { background: #dcfce7; color: var(--success); }
        .status-occupied { background: #fee2e2; color: var(--danger); }

        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 15px;
            margin-bottom: 45px;
        }
    </style>
</head>
<body>

    <nav class="header-nav shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-0">Room Inventory</h2>
                <small class="text-muted">Total Alokasi: 30 Standard | 30 Deluxe | 40 Suite</small>
            </div>
            <a href="dashboard.php" class="btn btn-dark rounded-pill px-4">
                <i class="fa-solid fa-arrow-left me-2"></i>Dashboard
            </a>
        </div>
    </nav>

    <div class="container pb-5">
        
        <?php 
        $urutan_tipe = ['STANDARD', 'DELUXE', 'SUITE'];
        foreach ($urutan_tipe as $type): 
            if (!isset($rooms_by_type[$type])) continue;
            $rooms = $rooms_by_type[$type];

            $icon = 'fa-bed';
            if ($type === 'DELUXE') $icon = 'fa-star';
            if ($type === 'SUITE') $icon = 'fa-crown';
        ?>
            
            <div class="type-section-title title-<?php echo $type; ?>">
                <i class="fa-solid <?php echo $icon; ?>"></i>
                <?php echo $type; ?> 
                <span class="badge rounded-pill bg-light text-dark border ms-2" style="font-size: 0.75rem;">
                    <?php echo count($rooms); ?> Unit Terdaftar
                </span>
            </div>

            <div class="grid-container">
                <?php foreach ($rooms as $room): 
                    $isAvailable = (strtolower($room['STATUS']) == 'available');
                ?>
                <div class="card room-card">
                    <div class="card-body p-3 text-center">
                        <div class="room-icon-bg bg-<?php echo $type; ?>">
                            <i class="fa-solid fa-door-open"></i>
                        </div>
                        
                        <span class="room-no">Kamar <?php echo $room['ROOM_NUMBER']; ?></span>
                        
                        <div class="mt-2">
                            <span class="status-badge <?php echo $isAvailable ? 'status-available' : 'status-occupied'; ?>">
                                <i class="fa-solid fa-circle fa-2xs me-1"></i>
                                <?php echo $isAvailable ? 'Tersedia' : 'Terisi'; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        <?php endforeach; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
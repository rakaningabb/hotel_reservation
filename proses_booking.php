<?php
session_start();

$username = "system";
$password = "rakha9806"; 
$database = "//localhost:1522/FREE";
$conn = oci_connect($username, $password, $database);

if (!$conn) {
    $e = oci_error();
    die("Koneksi Gagal: " . $e['message']);
}

if (isset($_POST['submit_booking'])) {
    // Menangkap data dari form (Sesuaikan name di booking.php)
    $room_id   = $_POST['room_id']; 
    $check_in  = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $user_id   = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1; 

    // Query INSERT (Memperbaiki ORA-01745 dengan prefix v_ pada bind variable)
    $sql = "INSERT INTO bookings (user_id, room_id, check_in, check_out, status) 
            VALUES (:v_uid, :v_rid, TO_DATE(:v_cin, 'YYYY-MM-DD'), TO_DATE(:v_cout, 'YYYY-MM-DD'), 'PENDING')
            RETURNING booking_id INTO :v_last_id";
    
    $parse = oci_parse($conn, $sql);
    
    oci_bind_by_name($parse, ":v_uid", $user_id);
    oci_bind_by_name($parse, ":v_rid", $room_id);
    oci_bind_by_name($parse, ":v_cin", $check_in);
    oci_bind_by_name($parse, ":v_cout", $check_out);
    
    // Variabel penampung ID yang baru dibuat
    $new_id = 0;
    oci_bind_by_name($parse, ":v_last_id", $new_id, 32);

    if (oci_execute($parse)) {
        oci_commit($conn); 
        $_SESSION['current_booking_id'] = $new_id;
        header("Location: payment.php");
        exit();
    } else {
        $e = oci_error($parse);
        echo "<script>alert('Gagal: " . htmlentities($e['message']) . "'); window.history.back();</script>";
    }

    oci_free_statement($parse);
    oci_close($conn);
}
?>
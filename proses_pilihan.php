<?php
session_start();
if (isset($_POST['room_id'])) {
    $_SESSION['selected_room_id'] = $_POST['room_id'];
    header("Location: payment.php");
    exit();
} else {
    header("Location: rooms.php");
}
?>
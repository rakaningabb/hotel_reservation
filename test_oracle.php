<?php

$conn = oci_connect("system", "rakha9806", "localhost:1522/FREE");

if ($conn) {
    echo "Koneksi Oracle berhasil!";
} else {
    $e = oci_error();
    echo "Gagal koneksi:<br>";
    print_r($e);
}

?>
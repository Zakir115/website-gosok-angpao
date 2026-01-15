<?php
$host = "localhost";
$user = "root";
$pass = ""; // Default XAMPP biasanya kosong
$db   = "db_angpao";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Gagal koneksi database: " . mysqli_connect_error());
}

// Fungsi bantu ambil pengaturan
function ambilPengaturan($conn) {
    $result = mysqli_query($conn, "SELECT * FROM pengaturan LIMIT 1");
    return mysqli_fetch_assoc($result);
}
?>
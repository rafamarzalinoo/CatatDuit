<?php
// data untuk masuk ke database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_catatduit";

// sambungkan ke database
$koneksi = mysqli_connect($host, $user, $pass, $db);

// kalau gagal, tampilkan pesan
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
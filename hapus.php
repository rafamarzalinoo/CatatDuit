<?php
include "koneksi.php";

// ambil id dari alamat
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM transaksi WHERE id=$id");
}

// balik ke halaman daftar
header("Location: transaksi.php");
exit;
?>
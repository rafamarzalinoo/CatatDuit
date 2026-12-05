<?php
include "koneksi.php";

// ambil id dari alamat
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM investasi WHERE id=$id");
}

// balik ke halaman daftar
header("Location: investasi.php");
exit;
?>
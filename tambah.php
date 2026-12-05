<?php
include "koneksi.php";

// kalau tombol simpan ditekan
if (isset($_POST['simpan'])) {
    $jenis      = mysqli_real_escape_string($koneksi, $_POST['jenis']);
    $kategori   = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $jumlah     = (int) $_POST['jumlah'];
    $tanggal    = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    // simpan ke database
    mysqli_query($koneksi, "INSERT INTO transaksi (jenis, kategori, jumlah, tanggal, keterangan)
                            VALUES ('$jenis', '$kategori', $jumlah, '$tanggal', '$keterangan')");

    // balik ke halaman daftar
    header("Location: transaksi.php");
    exit;
}

include "header.php";
?>

<h2>Tambah Catatan</h2>

<form method="post" class="form-isi">
    <label>Jenis</label>
    <select name="jenis" required>
        <option value="Pemasukan">Pemasukan</option>
        <option value="Pengeluaran">Pengeluaran</option>
    </select>

    <label>Kategori</label>
    <input type="text" name="kategori" placeholder="Contoh: Uang Saku, Makan, Transport" maxlength="50" required>

    <label>Jumlah (Rp)</label>
    <input type="number" name="jumlah" min="1" placeholder="Contoh: 50000" required>

    <label>Tanggal</label>
    <input type="date" name="tanggal" value="<?php echo date('Y-m-d'); ?>" required>

    <label>Keterangan (boleh kosong)</label>
    <input type="text" name="keterangan" maxlength="200">

    <button type="submit" name="simpan">Simpan</button>
    <a href="transaksi.php" class="tombol abu-btn">Batal</a>
</form>

<?php include "footer.php"; ?>
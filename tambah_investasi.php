<?php
include "koneksi.php";

// kalau tombol simpan ditekan
if (isset($_POST['simpan'])) {
    $jenis_aset  = mysqli_real_escape_string($koneksi, $_POST['jenis_aset']);
    $kode_aset   = mysqli_real_escape_string($koneksi, strtoupper($_POST['kode_aset']));
    $nama_aset   = mysqli_real_escape_string($koneksi, $_POST['nama_aset']);
    $jumlah_unit = (float) $_POST['jumlah_unit'];
    $harga_beli  = (float) $_POST['harga_beli'];

    // simpan ke database
    mysqli_query($koneksi, "INSERT INTO investasi (jenis_aset, kode_aset, nama_aset, jumlah_unit, harga_beli)
                            VALUES ('$jenis_aset', '$kode_aset', '$nama_aset', $jumlah_unit, $harga_beli)");

    header("Location: investasi.php");
    exit;
}

include "header.php";
?>

<h2>Tambah Aset Investasi</h2>

<form method="post" class="form-isi">
    <label>Jenis Aset</label>
    <select name="jenis_aset" required>
        <option value="Saham">Saham</option>
        <option value="Crypto">Crypto</option>
        <option value="Forex">Forex</option>
    </select>

    <label>Kode Aset</label>
    <input type="text" name="kode_aset" placeholder="Contoh: BTC, USD, BBCA" maxlength="20" required>

    <label>Nama Aset</label>
    <input type="text" name="nama_aset" placeholder="Contoh: Bitcoin" maxlength="100" required>

    <label>Jumlah Unit</label>
    <input type="number" name="jumlah_unit" step="any" min="0" placeholder="Contoh: 0.0015" required>

    <label>Harga Beli per Unit (Rp)</label>
    <input type="number" name="harga_beli" step="any" min="0" placeholder="Contoh: 1500000000" required>

    <button type="submit" name="simpan">Simpan</button>
    <a href="investasi.php" class="tombol abu-btn">Batal</a>
</form>

<?php include "footer.php"; ?>
<?php
include "koneksi.php";

// kalau tombol update ditekan
if (isset($_POST['update'])) {
    $id          = (int) $_POST['id'];
    $jenis_aset  = mysqli_real_escape_string($koneksi, $_POST['jenis_aset']);
    $kode_aset   = mysqli_real_escape_string($koneksi, strtoupper($_POST['kode_aset']));
    $nama_aset   = mysqli_real_escape_string($koneksi, $_POST['nama_aset']);
    $jumlah_unit = (float) $_POST['jumlah_unit'];
    $harga_beli  = (float) $_POST['harga_beli'];

    // ubah data di database
    mysqli_query($koneksi, "UPDATE investasi SET
                            jenis_aset='$jenis_aset',
                            kode_aset='$kode_aset',
                            nama_aset='$nama_aset',
                            jumlah_unit=$jumlah_unit,
                            harga_beli=$harga_beli
                            WHERE id=$id");

    // harga terakhir hanya diisi manual untuk saham
    if ($jenis_aset == "Saham") {
        $harga_terakhir = (float) $_POST['harga_terakhir'];
        mysqli_query($koneksi, "UPDATE investasi SET harga_terakhir=$harga_terakhir, waktu_update=NOW() WHERE id=$id");
    }

    header("Location: investasi.php");
    exit;
}

// ambil id dari alamat
$id = 0;
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
}

// ambil data lama
$data = mysqli_query($koneksi, "SELECT * FROM investasi WHERE id=$id");
$r = mysqli_fetch_assoc($data);

// kalau data tidak ada, balik ke daftar
if (!$r) {
    header("Location: investasi.php");
    exit;
}

// rapikan angka pecahan untuk ditampilkan di form
$unit    = rtrim(rtrim($r['jumlah_unit'], '0'), '.');
$beli    = rtrim(rtrim($r['harga_beli'], '0'), '.');
$terakhir = rtrim(rtrim($r['harga_terakhir'], '0'), '.');

include "header.php";
?>

<h2>Edit Aset Investasi</h2>

<form method="post" class="form-isi">
    <input type="hidden" name="id" value="<?php echo $r['id']; ?>">

    <label>Jenis Aset</label>
    <select name="jenis_aset" required>
        <option value="Saham" <?php if ($r['jenis_aset'] == 'Saham') { echo "selected"; } ?>>Saham</option>
        <option value="Crypto" <?php if ($r['jenis_aset'] == 'Crypto') { echo "selected"; } ?>>Crypto</option>
        <option value="Forex" <?php if ($r['jenis_aset'] == 'Forex') { echo "selected"; } ?>>Forex</option>
    </select>

    <label>Kode Aset</label>
    <input type="text" name="kode_aset" value="<?php echo htmlspecialchars($r['kode_aset']); ?>" maxlength="20" required>

    <label>Nama Aset</label>
    <input type="text" name="nama_aset" value="<?php echo htmlspecialchars($r['nama_aset']); ?>" maxlength="100" required>

    <label>Jumlah Unit</label>
    <input type="number" name="jumlah_unit" step="any" min="0" value="<?php echo $unit; ?>" required>

    <label>Harga Beli per Unit (Rp)</label>
    <input type="number" name="harga_beli" step="any" min="0" value="<?php echo $beli; ?>" required>

    <label>Harga Terakhir per Unit (Rp) - isi manual hanya untuk Saham</label>
    <input type="number" name="harga_terakhir" step="any" min="0" value="<?php echo $terakhir; ?>">

    <button type="submit" name="update">Simpan Perubahan</button>
    <a href="investasi.php" class="tombol abu-btn">Batal</a>
</form>

<?php include "footer.php"; ?>
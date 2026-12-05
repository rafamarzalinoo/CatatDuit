<?php
include "koneksi.php";

// kalau tombol update ditekan
if (isset($_POST['update'])) {
    $id         = (int) $_POST['id'];
    $jenis      = mysqli_real_escape_string($koneksi, $_POST['jenis']);
    $kategori   = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $jumlah     = (int) $_POST['jumlah'];
    $tanggal    = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    // ubah data di database
    mysqli_query($koneksi, "UPDATE transaksi SET
                            jenis='$jenis',
                            kategori='$kategori',
                            jumlah=$jumlah,
                            tanggal='$tanggal',
                            keterangan='$keterangan'
                            WHERE id=$id");

    header("Location: transaksi.php");
    exit;
}

// ambil id dari alamat
$id = 0;
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
}

// ambil data lama
$data = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id=$id");
$r = mysqli_fetch_assoc($data);

// kalau data tidak ada, balik ke daftar
if (!$r) {
    header("Location: transaksi.php");
    exit;
}

include "header.php";
?>

<h2>Edit Catatan</h2>

<form method="post" class="form-isi">
    <input type="hidden" name="id" value="<?php echo $r['id']; ?>">

    <label>Jenis</label>
    <select name="jenis" required>
        <option value="Pemasukan" <?php if ($r['jenis'] == 'Pemasukan') { echo "selected"; } ?>>Pemasukan</option>
        <option value="Pengeluaran" <?php if ($r['jenis'] == 'Pengeluaran') { echo "selected"; } ?>>Pengeluaran</option>
    </select>

    <label>Kategori</label>
    <input type="text" name="kategori" value="<?php echo htmlspecialchars($r['kategori']); ?>" maxlength="50" required>

    <label>Jumlah (Rp)</label>
    <input type="number" name="jumlah" min="1" value="<?php echo $r['jumlah']; ?>" required>

    <label>Tanggal</label>
    <input type="date" name="tanggal" value="<?php echo $r['tanggal']; ?>" required>

    <label>Keterangan (boleh kosong)</label>
    <input type="text" name="keterangan" value="<?php echo htmlspecialchars($r['keterangan']); ?>" maxlength="200">

    <button type="submit" name="update">Simpan Perubahan</button>
    <a href="transaksi.php" class="tombol abu-btn">Batal</a>
</form>

<?php include "footer.php"; ?>
<?php
include "koneksi.php";

// ambil kata pencarian dan filter dari alamat
$cari = "";
$jenis = "";
if (isset($_GET['cari'])) {
    $cari = $_GET['cari'];
}
if (isset($_GET['jenis'])) {
    $jenis = $_GET['jenis'];
}

// supaya aman dari karakter aneh
$cari_aman = mysqli_real_escape_string($koneksi, $cari);
$jenis_aman = mysqli_real_escape_string($koneksi, $jenis);

// susun query
$sql = "SELECT * FROM transaksi WHERE (kategori LIKE '%$cari_aman%' OR keterangan LIKE '%$cari_aman%')";
if ($jenis_aman != "") {
    $sql = $sql . " AND jenis='$jenis_aman'";
}
$sql = $sql . " ORDER BY tanggal DESC, id DESC";

$hasil = mysqli_query($koneksi, $sql);

include "header.php";
?>

<h2>Daftar Catatan</h2>

<form method="get" action="transaksi.php" class="form-cari">
    <input type="text" name="cari" placeholder="Cari kategori / keterangan" value="<?php echo htmlspecialchars($cari); ?>">
    <select name="jenis">
        <option value="">Semua</option>
        <option value="Pemasukan" <?php if ($jenis == 'Pemasukan') { echo "selected"; } ?>>Pemasukan</option>
        <option value="Pengeluaran" <?php if ($jenis == 'Pengeluaran') { echo "selected"; } ?>>Pengeluaran</option>
    </select>
    <button type="submit">Cari</button>
    <a href="tambah.php" class="tombol hijau-btn">+ Tambah Catatan</a>
</form>

<div class="tabel-wrap">
    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Jenis</th>
            <th>Kategori</th>
            <th>Keterangan</th>
            <th>Jumlah</th>
            <th>Aksi</th>
        </tr>
        <?php
        if (mysqli_num_rows($hasil) == 0) {
            echo "<tr><td colspan='7'>Data tidak ditemukan.</td></tr>";
        }

        $no = 1;
        while ($r = mysqli_fetch_assoc($hasil)) {
            echo "<tr>";
            echo "<td>" . $no . "</td>";
            echo "<td>" . $r['tanggal'] . "</td>";
            echo "<td class='" . strtolower($r['jenis']) . "'>" . $r['jenis'] . "</td>";
            echo "<td>" . htmlspecialchars($r['kategori']) . "</td>";
            echo "<td>" . htmlspecialchars($r['keterangan']) . "</td>";
            echo "<td>Rp " . number_format($r['jumlah'], 0, ',', '.') . "</td>";
            echo "<td>";
            echo "<a href='edit.php?id=" . $r['id'] . "' class='tombol kuning-btn'>Edit</a> ";
            echo "<a href='hapus.php?id=" . $r['id'] . "' class='tombol merah-btn' onclick=\"return confirm('Yakin mau hapus?')\">Hapus</a>";
            echo "</td>";
            echo "</tr>";
            $no++;
        }
        ?>
    </table>
</div>

<?php include "footer.php"; ?>
<?php
include "koneksi.php";

// supaya tanggal sesuai waktu Indonesia
date_default_timezone_set('Asia/Jakarta');

// hitung total pemasukan
$q1 = mysqli_query($koneksi, "SELECT SUM(jumlah) AS total FROM transaksi WHERE jenis='Pemasukan'");
$d1 = mysqli_fetch_assoc($q1);
$pemasukan = (int) $d1['total'];

// hitung total pengeluaran
$q2 = mysqli_query($koneksi, "SELECT SUM(jumlah) AS total FROM transaksi WHERE jenis='Pengeluaran'");
$d2 = mysqli_fetch_assoc($q2);
$pengeluaran = (int) $d2['total'];

// sisa saldo = pemasukan - pengeluaran
$saldo = $pemasukan - $pengeluaran;

// hitung nilai investasi sekarang (hanya aset yang sudah punya harga)
$q3 = mysqli_query($koneksi, "SELECT SUM(jumlah_unit * harga_beli) AS modal, SUM(jumlah_unit * harga_terakhir) AS nilai FROM investasi WHERE harga_terakhir > 0");
$d3 = mysqli_fetch_assoc($q3);
$modal_investasi = (float) $d3['modal'];
$nilai_investasi = (float) $d3['nilai'];
$untung_investasi = $nilai_investasi - $modal_investasi;

// warna kartu untung/rugi
$warna_untung = "hijau";
if ($untung_investasi < 0) {
    $warna_untung = "merah";
}

// total kekayaan = saldo + nilai investasi
$total_kekayaan = $saldo + $nilai_investasi;

// simpan kekayaan hari ini ke tabel kekayaan (satu baris per hari)
// kalau hari ini sudah ada, barisnya diperbarui
$hari_ini = date("Y-m-d");
mysqli_query($koneksi, "INSERT INTO kekayaan (tanggal, total_saldo, total_investasi, total_kekayaan)
                        VALUES ('$hari_ini', $saldo, $nilai_investasi, $total_kekayaan)
                        ON DUPLICATE KEY UPDATE
                        total_saldo=$saldo,
                        total_investasi=$nilai_investasi,
                        total_kekayaan=$total_kekayaan");

// ambil kekayaan hari ini dari tabel kekayaan
$ambil = mysqli_query($koneksi, "SELECT * FROM kekayaan WHERE tanggal='$hari_ini'");
$kek = mysqli_fetch_assoc($ambil);

// ambil riwayat kekayaan 7 hari terakhir
$riwayat = mysqli_query($koneksi, "SELECT * FROM kekayaan ORDER BY tanggal DESC LIMIT 7");

// ambil 5 catatan terbaru
$terbaru = mysqli_query($koneksi, "SELECT * FROM transaksi ORDER BY tanggal DESC, id DESC LIMIT 5");

include "header.php";
?>

<h2>Dashboard</h2>

<div class="kartu-wrap">
    <div class="kartu hijau">
        <span>Total Pemasukan</span>
        <b>Rp <?php echo number_format($pemasukan, 0, ',', '.'); ?></b>
    </div>
    <div class="kartu merah">
        <span>Total Pengeluaran</span>
        <b>Rp <?php echo number_format($pengeluaran, 0, ',', '.'); ?></b>
    </div>
    <div class="kartu biru">
        <span>Sisa Saldo</span>
        <b>Rp <?php echo number_format($saldo, 0, ',', '.'); ?></b>
    </div>
</div>

<h3>Investasi</h3>

<div class="kartu-wrap">
    <div class="kartu biru">
        <span>Nilai Investasi Sekarang</span>
        <b>Rp <?php echo number_format($nilai_investasi, 0, ',', '.'); ?></b>
    </div>
    <div class="kartu <?php echo $warna_untung; ?>">
        <span>Untung / Rugi Investasi</span>
        <b>Rp <?php echo number_format($untung_investasi, 0, ',', '.'); ?></b>
    </div>
    <div class="kartu hijau">
        <span>Total Kekayaan (Saldo + Investasi)</span>
        <b>Rp <?php echo number_format($kek['total_kekayaan'], 0, ',', '.'); ?></b>
    </div>
</div>

<h3>Riwayat Kekayaan</h3>

<div class="tabel-wrap">
    <table>
        <tr>
            <th>Tanggal</th>
            <th>Total Saldo</th>
            <th>Total Investasi</th>
            <th>Total Kekayaan</th>
        </tr>
        <?php
        while ($r = mysqli_fetch_assoc($riwayat)) {
            echo "<tr>";
            echo "<td>" . $r['tanggal'] . "</td>";
            echo "<td>Rp " . number_format($r['total_saldo'], 0, ',', '.') . "</td>";
            echo "<td>Rp " . number_format($r['total_investasi'], 0, ',', '.') . "</td>";
            echo "<td><b>Rp " . number_format($r['total_kekayaan'], 0, ',', '.') . "</b></td>";
            echo "</tr>";
        }
        ?>
    </table>
</div>

<h3>5 Catatan Terbaru</h3>

<div class="tabel-wrap">
    <table>
        <tr>
            <th>Tanggal</th>
            <th>Jenis</th>
            <th>Kategori</th>
            <th>Keterangan</th>
            <th>Jumlah</th>
        </tr>
        <?php
        if (mysqli_num_rows($terbaru) == 0) {
            echo "<tr><td colspan='5'>Belum ada catatan.</td></tr>";
        }

        while ($r = mysqli_fetch_assoc($terbaru)) {
            echo "<tr>";
            echo "<td>" . $r['tanggal'] . "</td>";
            echo "<td class='" . strtolower($r['jenis']) . "'>" . $r['jenis'] . "</td>";
            echo "<td>" . htmlspecialchars($r['kategori']) . "</td>";
            echo "<td>" . htmlspecialchars($r['keterangan']) . "</td>";
            echo "<td>Rp " . number_format($r['jumlah'], 0, ',', '.') . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</div>

<?php include "footer.php"; ?>
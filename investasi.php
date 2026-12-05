<?php
include "koneksi.php";

// ambil harga terbaru kalau sudah waktunya (isinya ada di update_harga.php)
include "update_harga.php";

// hitung total modal dan total nilai sekarang (hanya aset yang sudah punya harga)
$q = mysqli_query($koneksi, "SELECT SUM(jumlah_unit * harga_beli) AS modal, SUM(jumlah_unit * harga_terakhir) AS nilai FROM investasi WHERE harga_terakhir > 0");
$d = mysqli_fetch_assoc($q);
$total_modal  = (float) $d['modal'];
$total_nilai  = (float) $d['nilai'];
$total_untung = $total_nilai - $total_modal;

// warna kartu untung/rugi
$warna = "hijau";
if ($total_untung < 0) {
    $warna = "merah";
}

// ambil semua aset investasi
$hasil = mysqli_query($koneksi, "SELECT * FROM investasi ORDER BY jenis_aset, kode_aset");

include "header.php";
?>

<h2>Dompet Investasi</h2>

<div class="kartu-wrap">
    <div class="kartu biru">
        <span>Total Modal</span>
        <b>Rp <?php echo number_format($total_modal, 0, ',', '.'); ?></b>
    </div>
    <div class="kartu biru">
        <span>Nilai Sekarang</span>
        <b>Rp <?php echo number_format($total_nilai, 0, ',', '.'); ?></b>
    </div>
    <div class="kartu <?php echo $warna; ?>">
        <span>Untung / Rugi</span>
        <b>Rp <?php echo number_format($total_untung, 0, ',', '.'); ?></b>
    </div>
</div>

<a href="tambah_investasi.php" class="tombol hijau-btn">+ Tambah Aset</a>
<a href="investasi.php?update=1" class="tombol biru">Perbarui Harga Sekarang</a>

<?php
if ($pesan != "") {
    echo "<br><br><b>Info:</b> " . $pesan;
}
?>
<br><br>

<div class="tabel-wrap">
    <table>
        <tr>
            <th>No</th>
            <th>Jenis</th>
            <th>Kode</th>
            <th>Nama Aset</th>
            <th>Jumlah Unit</th>
            <th>Harga Beli</th>
            <th>Harga Terakhir</th>
            <th>Nilai Sekarang</th>
            <th>Untung / Rugi</th>
            <th>Diperbarui</th>
            <th>Aksi</th>
        </tr>
        <?php
        if (mysqli_num_rows($hasil) == 0) {
            echo "<tr><td colspan='11'>Belum ada aset investasi.</td></tr>";
        }

        $no = 1;
        while ($r = mysqli_fetch_assoc($hasil)) {
            // buang nol berlebih di belakang koma
            $unit = rtrim(rtrim($r['jumlah_unit'], '0'), '.');

            // hitung modal dan nilai sekarang
            $modal = $r['jumlah_unit'] * $r['harga_beli'];
            $nilai = $r['jumlah_unit'] * $r['harga_terakhir'];

            if ($r['harga_terakhir'] > 0) {
                $untung = $nilai - $modal;

                // persen untung/rugi terhadap modal
                $persen = 0;
                if ($modal > 0) {
                    $persen = $untung / $modal * 100;
                }

                $nilai_tampil  = "Rp " . number_format($nilai, 0, ',', '.');
                $untung_tampil = "Rp " . number_format($untung, 0, ',', '.') . " (" . number_format($persen, 2, ',', '.') . "%)";

                // hijau kalau untung, merah kalau rugi
                $kelas = "pemasukan";
                if ($untung < 0) {
                    $kelas = "pengeluaran";
                }
            } else {
                // harga belum terisi
                $nilai_tampil  = "-";
                $untung_tampil = "-";
                $kelas = "";
            }

            // kalau belum pernah diperbarui, tampilkan tanda strip
            if ($r['waktu_update'] == null) {
                $waktu = "-";
            } else {
                $waktu = $r['waktu_update'];
            }

            echo "<tr>";
            echo "<td>" . $no . "</td>";
            echo "<td>" . htmlspecialchars($r['jenis_aset']) . "</td>";
            echo "<td>" . htmlspecialchars($r['kode_aset']) . "</td>";
            echo "<td>" . htmlspecialchars($r['nama_aset']) . "</td>";
            echo "<td>" . $unit . "</td>";
            echo "<td>Rp " . number_format($r['harga_beli'], 0, ',', '.') . "</td>";
            echo "<td>Rp " . number_format($r['harga_terakhir'], 0, ',', '.') . "</td>";
            echo "<td>" . $nilai_tampil . "</td>";
            echo "<td class='" . $kelas . "'>" . $untung_tampil . "</td>";
            echo "<td>" . $waktu . "</td>";
            echo "<td>";
            echo "<a href='edit_investasi.php?id=" . $r['id'] . "' class='tombol kuning-btn'>Edit</a> ";
            echo "<a href='hapus_investasi.php?id=" . $r['id'] . "' class='tombol merah-btn' onclick=\"return confirm('Yakin mau hapus aset ini?')\">Hapus</a>";
            echo "</td>";
            echo "</tr>";
            $no++;
        }
        ?>
    </table>
</div>

<br>
<small>Harga crypto dari CoinGecko. Kurs forex dari <a href="https://www.exchangerate-api.com">ExchangeRate-API</a>. Harga saham diisi manual lewat tombol Edit.</small>

<?php include "footer.php"; ?>
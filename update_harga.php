<?php
// file ini dipanggil dari investasi.php (jangan dibuka langsung)

date_default_timezone_set('Asia/Jakarta');

$pesan = "";

// fungsi sederhana untuk mengambil data dari internet
function ambil_data($url) {
    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_TIMEOUT, 10);
    curl_setopt($curl, CURLOPT_USERAGENT, "CatatDuit");
    // kalau muncul error SSL certificate, hilangkan // di baris bawah (hanya untuk localhost)
    // curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    $hasil = curl_exec($curl);
    curl_close($curl);

    if ($hasil == false) {
        return false;
    }

    $data = json_decode($hasil, true);
    if ($data == null) {
        return false;
    }
    return $data;
}

// cek kapan terakhir harga diperbarui
$q = mysqli_query($koneksi, "SELECT MAX(waktu_update) AS terakhir FROM investasi WHERE jenis_aset IN ('Crypto','Forex')");
$d = mysqli_fetch_assoc($q);

// perlu update kalau: tombol ditekan, belum pernah update, atau sudah lewat 10 menit
$perlu_update = false;
if (isset($_GET['update'])) {
    $perlu_update = true;
} elseif ($d['terakhir'] == null) {
    $perlu_update = true;
} elseif (time() - strtotime($d['terakhir']) > 600) {
    $perlu_update = true;
}

if ($perlu_update) {
    $sekarang = date("Y-m-d H:i:s");

    // ===== CRYPTO =====
    // daftar kode aset dan id-nya di CoinGecko (boleh ditambah sendiri)
    $daftar_crypto = array(
        "BTC"  => "bitcoin",
        "ETH"  => "ethereum",
        "BNB"  => "binancecoin",
        "SOL"  => "solana",
        "XRP"  => "ripple",
        "DOGE" => "dogecoin",
        "ADA"  => "cardano",
        "LTC"  => "litecoin",
        "TRX"  => "tron",
        "USDT" => "tether"
    );

    $crypto = mysqli_query($koneksi, "SELECT id, kode_aset FROM investasi WHERE jenis_aset='Crypto'");
    $data_crypto = array();
    $id_coin = array();

    while ($r = mysqli_fetch_assoc($crypto)) {
        if (isset($daftar_crypto[$r['kode_aset']])) {
            $data_crypto[] = $r;
            $id_coin[] = $daftar_crypto[$r['kode_aset']];
        } else {
            $pesan .= "Kode crypto " . $r['kode_aset'] . " belum ada di daftar. ";
        }
    }

    if (count($data_crypto) > 0) {
        $url = "https://api.coingecko.com/api/v3/simple/price?ids=" . implode(",", $id_coin) . "&vs_currencies=idr";
        $hasil_api = ambil_data($url);

        if ($hasil_api == false) {
            $pesan .= "Harga crypto gagal diambil (cek internet). ";
        } else {
            foreach ($data_crypto as $r) {
                $id = $daftar_crypto[$r['kode_aset']];
                if (isset($hasil_api[$id]['idr'])) {
                    $harga = (float) $hasil_api[$id]['idr'];
                    mysqli_query($koneksi, "UPDATE investasi SET harga_terakhir=$harga, waktu_update='$sekarang' WHERE id=" . $r['id']);
                } else {
                    $pesan .= "Harga " . $r['kode_aset'] . " belum tersedia, coba lagi nanti. ";
                }
            }
        }
    }

    // ===== FOREX =====
    $forex = mysqli_query($koneksi, "SELECT id, kode_aset FROM investasi WHERE jenis_aset='Forex'");
    $kurs = array();

    while ($r = mysqli_fetch_assoc($forex)) {
        $kode = $r['kode_aset'];

        // ambil kurs sekali saja untuk tiap kode mata uang
        if (!isset($kurs[$kode])) {
            $hasil_api = ambil_data("https://open.er-api.com/v6/latest/" . urlencode($kode));
            if ($hasil_api != false && isset($hasil_api['rates']['IDR'])) {
                $kurs[$kode] = (float) $hasil_api['rates']['IDR'];
            } else {
                $kurs[$kode] = 0;
                $pesan .= "Kurs " . $kode . " gagal diambil. ";
            }
        }

        if ($kurs[$kode] > 0) {
            $harga = $kurs[$kode];
            mysqli_query($koneksi, "UPDATE investasi SET harga_terakhir=$harga, waktu_update='$sekarang' WHERE id=" . $r['id']);
        }
    }

    if ($pesan == "") {
        $pesan = "Harga berhasil diperbarui.";
    }
}
?>
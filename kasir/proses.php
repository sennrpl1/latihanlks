<?php
// Paksa PHP untuk menampilkan pesan error di layar (jika ada)
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Cek apakah halaman diakses melalui tombol submit form (POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "<p style='font-family: Arial; color: red;'>Akses tidak valid. Silakan isi form terlebih dahulu.</p>";
    echo "<a href='index.php' style='font-family: Arial;'>Kembali ke Form Kasir</a>";
    exit;
}

// Ambil data dari form POST dengan aman menggunakan operator ??
$hargaSatuan  = $_POST["produk"] ?? "";
$qty          = $_POST["qty"] ?? "";
$statusMember = $_POST["member"] ?? "tidak";
$uangBayar    = $_POST["uang_bayar"] ?? "";

// Validasi input kosong atau angka tidak valid
if ($hargaSatuan === "" || $qty === "" || $uangBayar === "" || !is_numeric($qty) || !is_numeric($uangBayar)) {
    echo "<p style='font-family: Arial; color: red;'>Data input tidak valid!</p>";
    echo "<a href='index.php' style='font-family: Arial;'>Kembali ke Form Kasir</a>";
    exit;
}

$hargaSatuan  = (float) $hargaSatuan;
$qty          = (int) $qty;
$uangBayar    = (float) $uangBayar;

// Logika Perhitungan Belanja
$totalBelanja = $hargaSatuan * $qty;

if ($totalBelanja >= 100000) {
    $diskonBelanjaPersen = 15;
} elseif ($totalBelanja >= 50000) {
    $diskonBelanjaPersen = 10;
} else {
    $diskonBelanjaPersen = 0;
}

$potonganBelanja      = $totalBelanja * $diskonBelanjaPersen / 100;
$setelahDiskonBelanja = $totalBelanja - $potonganBelanja;

$diskonMemberPersen   = ($statusMember === "ya") ? 5 : 0;
$potonganMember       = $setelahDiskonBelanja * $diskonMemberPersen / 100;

$totalBayar           = $setelahDiskonBelanja - $potonganMember;

// Validasi jika uang pembayaran kurang
if ($uangBayar < $totalBayar) {
    echo "<p style='font-family: Arial; color: red;'><strong>Uang Pembayaran Kurang!</strong></p>";
    echo "<p style='font-family: Arial;'>Total Belanja Anda: Rp " . number_format($totalBayar, 0, ',', '.') . "</p>";
    echo "<p style='font-family: Arial;'>Uang yang diberikan: Rp " . number_format($uangBayar, 0, ',', '.') . "</p>";
    echo "<a href='index.php' style='font-family: Arial;'>Ulangi Transaksi</a>";
    exit;
}

$kembalian   = $uangBayar - $totalBayar;
$poinDidapat = floor($totalBayar / 5000);

// Output Struk Teks Murni menggunakan SATU tag <pre> agar format spasi/baris sejajar rapi
echo "<pre>";
echo "================================\n";
echo "       MINIMARKET KITA          \n";
echo "     Jl. Raya Tuban No. 45      \n";
echo "================================\n";
echo "Harga Satuan : Rp " . number_format($hargaSatuan, 0, ',', '.') . "\n";
echo "Qty          : " . $qty . "\n";
echo "Total Belanja: Rp " . number_format($totalBelanja, 0, ',', '.') . "\n";

if ($diskonBelanjaPersen > 0) {
    echo "Diskon ($diskonBelanjaPersen%) : -Rp " . number_format($potonganBelanja, 0, ',', '.') . "\n";
}

if ($statusMember === "ya") {
    echo "Diskon Member (5%): -Rp " . number_format($potonganMember, 0, ',', '.') . "\n";
}

echo "--------------------------------\n";
echo "TOTAL BAYAR  : Rp " . number_format($totalBayar, 0, ',', '.') . "\n";
echo "Tunai        : Rp " . number_format($uangBayar, 0, ',', '.') . "\n";
echo "Kembalian    : Rp " . number_format($kembalian, 0, ',', '.') . "\n";
echo "--------------------------------\n";
echo "Poin Diperoleh: " . $poinDidapat . " Poin\n";
echo "================================\n";
echo "     TERIMA KASIH TELAH         \n";
echo "          BERBELANJA            \n";
echo "================================\n";
echo "<br><a href='index.php' style='text-decoration: none; background: #333; color: white; padding: 5px 10px; border-radius: 3px;'>Transaksi Baru</a>";
echo "</pre>";
?>
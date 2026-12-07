<?php
// Tampilkan format teks agar baris baru (\n) terbaca rapi sebagai teks biasa/mentah
echo "<pre>";

// Ambil data POST dengan aman (beri nilai default '' jika belum disubmit)
$nama  = isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '';
$email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';

// ==========================================
// 1. VARIABEL & TIPE DATA
// ==========================================
$namaSekolah = "SMK TJP Tuban";     // String (teks)
$jurusan      = "Rekayasa Perangkat Lunak"; // String
$kkm          = 75;                  // Integer (bilangan bulat)
$biayaPraktik = 150000.50;         // Float / Double (bilangan desimal)
$isAktif      = true;                // Boolean (true / false)

// Array (tipe data majemuk) berisi daftar nilai siswa
$daftarSiswa = [
    ["nama" => "Andi", "nilai" => 88],
    ["nama" => "Budi", "nilai" => 74],
    ["nama" => "Citra", "nilai" => 95],
    ["nama" => "Dina", "nilai" => 65],
];

// ==========================================
// 2. FUNCTION (FUNGSI)
// ==========================================

function hitungPredikat(int $nilai): string {
    if ($nilai >= 90) {
        return "A (Sangat Baik)";
    } elseif ($nilai >= 80) {
        return "B (Baik)";
    } elseif ($nilai >= 75) {
        return "C (Cukup)";
    } else {
        return "D (Perlu Remedial)";
    }
}

function cekKelulusan(int $nilai, int $batasKkm): string {
    return ($nilai >= $batasKkm) ? "LULUS" : "TIDAK LULUS";
}

function tampilkanHeader(string $sekolah, string $prod, bool $aktif): void {
    echo "=== REKAP NILAI RPL - $sekolah ===\n";
    echo "Kompetensi Keahlian : $prod\n";
    echo "Status Kelas        : " . ($aktif ? "Aktif" : "Non-Aktif") . "\n";
    echo "--------------------------------------\n";
}

// ==========================================
// 3. EKSEKUSI & PERULANGAN (LOOPING)
// ==========================================
tampilkanHeader($namaSekolah, $jurusan, $isAktif);

$totalNilai = 0;

foreach ($daftarSiswa as $index => $siswa) {
    $nomor    = $index + 1;
    $namaSiswa= $siswa["nama"];
    $nilai    = $siswa["nilai"];
    $predikat = hitungPredikat($nilai);
    $status   = cekKelulusan($nilai, $kkm);

    $totalNilai += $nilai;

    echo "$nomor. $namaSiswa | Nilai: $nilai | Predikat: $predikat | Status: $status\n";
}

echo "--------------------------------------\n";
$rataRata = $totalNilai / count($daftarSiswa);
echo "Rata-rata kelas: " . number_format($rataRata, 2) . "\n";

switch (true) {
    case ($rataRata >= 85):
        echo "Catatan Wali Kelas: Performa kelas sangat mantap!\n";
        break;
    case ($rataRata >= 75):
        echo "Catatan Wali Kelas: Sudah memenuhi KKM, tingkatkan lagi.\n";
        break;
    default:
        echo "Catatan Wali Kelas: Perlu tambahan latihan koding.\n";
        break;
}

echo "</pre>";
?>
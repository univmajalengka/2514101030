<?php
session_start();
require 'fungsi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: pemesanan.php');
    exit;
}

if (!csrfValid($_POST['token_csrf'] ?? null)) {
    tampilkanKesalahan(['Sesi formulir tidak valid atau sudah kedaluwarsa. Silakan isi ulang pesanan.']);
}

$daftarPaket = daftarPaket();
$nama = trim($_POST['nama'] ?? '');
$nomor = trim($_POST['nomor'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$nomorBersih = preg_replace('/[\s-]+/', '', $nomor);
$kesalahan = [];

if ($nama === '' || (function_exists('mb_strlen') ? mb_strlen($nama, 'UTF-8') : strlen($nama)) > 60) {
    $kesalahan[] = 'Nama pemesan wajib diisi dan maksimal 60 karakter.';
}
if (!is_string($nomorBersih) || !preg_match('/^\+?[0-9]{9,15}$/', $nomorBersih)) {
    $kesalahan[] = 'Nomor pemesan harus berisi 9 sampai 15 digit (boleh diawali tanda +).';
}
if ($alamat === '' || (function_exists('mb_strlen') ? mb_strlen($alamat, 'UTF-8') : strlen($alamat)) > 500) {
    $kesalahan[] = 'Alamat pemesan wajib diisi dan maksimal 500 karakter.';
}

$paketInput = $_POST['paket'] ?? [];
$jumlahInput = $_POST['jumlah'] ?? [];
$items = [];

if (!is_array($paketInput) || !is_array($jumlahInput) || count($paketInput) !== count($jumlahInput)) {
    $kesalahan[] = 'Daftar paket tidak valid. Silakan periksa kembali pilihan paket.';
} elseif (count($paketInput) > 50) {
    $kesalahan[] = 'Maksimal 50 baris paket dalam satu pesanan.';
} else {
    foreach ($paketInput as $index => $kode) {
        $jumlahRaw = $jumlahInput[$index] ?? null;
        $jumlah = filter_var($jumlahRaw, FILTER_VALIDATE_INT);

        if (!is_string($kode) || !array_key_exists($kode, $daftarPaket)) {
            $kesalahan[] = 'Pilih paket yang tersedia pada setiap baris.';
            continue;
        }
        if ($jumlah === false || $jumlah < 1 || $jumlah > 999) {
            $kesalahan[] = 'Jumlah setiap paket harus antara 1 sampai 999.';
            continue;
        }

        $items[] = ['kode' => $kode, 'jumlah' => $jumlah];
    }
}

if (count($items) < 1) {
    $kesalahan[] = 'Tambahkan minimal satu paket ke dalam pesanan.';
}

if ($kesalahan) {
    tampilkanKesalahan(array_values(array_unique($kesalahan)));
}

$_SESSION['draft_pesanan'] = [
    'nama' => $nama,
    'nomor' => $nomorBersih,
    'alamat' => $alamat,
    'items' => $items,
];

header('Location: ringkasan.php');
exit;

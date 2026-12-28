<?php
session_start();
require 'fungsi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ringkasan.php');
    exit;
}

if (!csrfValid($_POST['token_csrf'] ?? null)) {
    $_SESSION['error_konfirmasi'] = 'Sesi konfirmasi tidak valid. Silakan periksa kembali pesanan.';
    header('Location: ringkasan.php');
    exit;
}

if (empty($_SESSION['draft_pesanan']) || empty($_SESSION['draft_pesanan']['items'])) {
    header('Location: pemesanan.php');
    exit;
}

$draft = $_SESSION['draft_pesanan'];
$daftarPaket = daftarPaket();
$total = 0;
foreach ($draft['items'] as $item) {
    if (!isset($daftarPaket[$item['kode']])) {
        $_SESSION['error_konfirmasi'] = 'Terdapat paket yang tidak valid. Silakan edit pesanan.';
        header('Location: ringkasan.php');
        exit;
    }
    $total += $daftarPaket[$item['kode']]['harga'] * (int) $item['jumlah'];
}

require 'koneksi.php';
$berhasil = false;
$idPesanan = 0;

try {
    if (!$koneksi->begin_transaction()) {
        throw new RuntimeException('Transaksi database gagal dimulai.');
    }

    $stmtPesanan = $koneksi->prepare('INSERT INTO pesanan (nama, nomor, alamat) VALUES (?, ?, ?)');
    if (!$stmtPesanan) {
        throw new RuntimeException('Query data pemesan tidak dapat disiapkan.');
    }
    $stmtPesanan->bind_param('sss', $draft['nama'], $draft['nomor'], $draft['alamat']);
    if (!$stmtPesanan->execute()) {
        throw new RuntimeException('Data pemesan gagal disimpan.');
    }
    $idPesanan = (int) $koneksi->insert_id;
    $stmtPesanan->close();

    $stmtDetail = $koneksi->prepare('INSERT INTO detail_pesanan (pesanan_id, paket, harga, jumlah, subtotal) VALUES (?, ?, ?, ?, ?)');
    if (!$stmtDetail) {
        throw new RuntimeException('Query detail pesanan tidak dapat disiapkan.');
    }

    foreach ($draft['items'] as $item) {
        $kode = $item['kode'];
        $harga = (int) $daftarPaket[$kode]['harga'];
        $jumlah = (int) $item['jumlah'];
        $subtotal = $harga * $jumlah;
        $stmtDetail->bind_param('isiii', $idPesanan, $kode, $harga, $jumlah, $subtotal);
        if (!$stmtDetail->execute()) {
            throw new RuntimeException('Salah satu detail paket gagal disimpan.');
        }
    }
    $stmtDetail->close();

    if (!$koneksi->commit()) {
        throw new RuntimeException('Pesanan gagal dikonfirmasi.');
    }
    $berhasil = true;
} catch (Throwable $error) {
    $koneksi->rollback();
    $_SESSION['error_konfirmasi'] = 'Pesanan belum berhasil disimpan. Pastikan pembaruan database sudah dijalankan, lalu coba lagi.';
} finally {
    $koneksi->close();
}

if (!$berhasil) {
    header('Location: ringkasan.php');
    exit;
}

$_SESSION['pesanan_selesai'] = [
    'id' => $idPesanan,
    'nama' => $draft['nama'],
    'total' => $total,
    'jumlah_item' => count($draft['items']),
];
unset($_SESSION['draft_pesanan']);
$_SESSION['token_csrf'] = bin2hex(random_bytes(32));

header('Location: selesai.php');
exit;

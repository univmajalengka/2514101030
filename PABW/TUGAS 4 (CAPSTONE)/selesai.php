<?php
session_start();
require 'fungsi.php';

if (empty($_SESSION['pesanan_selesai'])) {
    header('Location: index.html');
    exit;
}

$pesanan = $_SESSION['pesanan_selesai'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - Rani Minang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="subpage-header">
        <h1>Rani Minang</h1>
        <p>Konfirmasi Pesanan</p>
    </header>
    <main class="subpage-wrap">
        <section class="panel success-panel">
            <div class="success-icon" aria-hidden="true">✓</div>
            <h2>Pesanan Berhasil Dikonfirmasi</h2>
            <p>Terima kasih, <?= e($pesanan['nama']) ?></p>
            <p>Nomor pesanan</p>
            <div class="order-number">#<?= (int) $pesanan['id'] ?></div>
            <p>Total pembayaran: <strong><?= e(rupiah((int) $pesanan['total'])) ?></strong></p>
            <p><?= (int) $pesanan['jumlah_item'] ?> pilihan paket tersimpan dalam pesanan ini.</p>
            <a class="button button-primary" href="index.html">Kembali ke Beranda</a>
        </section>
    </main>
</body>
</html>

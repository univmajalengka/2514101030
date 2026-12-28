<?php
session_start();
require 'fungsi.php';

if (empty($_SESSION['draft_pesanan']) || empty($_SESSION['draft_pesanan']['items'])) {
    header('Location: pemesanan.php');
    exit;
}

$draft = $_SESSION['draft_pesanan'];
$daftarPaket = daftarPaket();
$total = 0;
$totalJumlah = 0;
foreach ($draft['items'] as $item) {
    if (!isset($daftarPaket[$item['kode']])) {
        header('Location: pemesanan.php?edit=1');
        exit;
    }
    $total += $daftarPaket[$item['kode']]['harga'] * (int) $item['jumlah'];
    $totalJumlah += (int) $item['jumlah'];
}
$token = tokenCsrf();
$pesanGagal = $_SESSION['error_konfirmasi'] ?? '';
unset($_SESSION['error_konfirmasi']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan - Rani Minang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="subpage-header">
        <h1>Rani Minang</h1>
        <p>Periksa Daftar Pesanan</p>
    </header>
    <nav class="navbar subpage-nav" aria-label="Navigasi utama">
        <a href="index.html">Beranda</a>
        <a href="pemesanan.php">Pemesanan</a>
    </nav>

    <main class="subpage-wrap">
        <section class="panel">
            <h2>Daftar Pesanan Anda</h2>
            <p class="panel-intro">Periksa data pemesanan dan paket sebelum melakukan konfirmasi</p>

            <?php if ($pesanGagal !== ''): ?>
                <div class="alert"><?= e($pesanGagal) ?></div>
            <?php endif; ?>

            <div class="customer-summary">
                <div>
                    <span class="summary-label">Nama Pemesan</span>
                    <span class="summary-value"><?= e($draft['nama']) ?></span>
                </div>
                <div>
                    <span class="summary-label">Nomor Pemesan</span>
                    <span class="summary-value"><?= e($draft['nomor']) ?></span>
                </div>
                <div class="full">
                    <span class="summary-label">Alamat Pemesan</span>
                    <span class="summary-value"><?= nl2br(e($draft['alamat'])) ?></span>
                </div>
            </div>

            <div class="table-wrap">
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>Paket</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($draft['items'] as $item): ?>
                            <?php
                                $paket = $daftarPaket[$item['kode']];
                                $jumlah = (int) $item['jumlah'];
                                $subtotal = $paket['harga'] * $jumlah;
                            ?>
                            <tr>
                                <td><?= e($paket['nama']) ?></td>
                                <td><?= e(rupiah($paket['harga'])) ?></td>
                                <td><?= $jumlah ?></td>
                                <td><?= e(rupiah($subtotal)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="total-row">
                <span>Total (<?= $totalJumlah ?> paket)</span>
                <strong><?= e(rupiah($total)) ?></strong>
            </div>

            <div class="form-actions">
                <a class="button button-outline" href="pemesanan.php?edit=1">Edit Pesanan</a>
                <a class="button button-secondary" href="pemesanan.php?edit=1#package-list">Tambah Paket</a>
                <form action="konfirmasi.php" method="post" style="margin-left:auto">
                    <input type="hidden" name="token_csrf" value="<?= e($token) ?>">
                    <button type="submit" class="button button-primary">Konfirmasi Pesanan</button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>

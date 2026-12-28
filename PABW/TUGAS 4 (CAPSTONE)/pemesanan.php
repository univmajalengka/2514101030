<?php
session_start();
require 'fungsi.php';

$daftarPaket = daftarPaket();
$isEdit = isset($_GET['edit']) && $_GET['edit'] === '1';

if ($isEdit && empty($_SESSION['draft_pesanan'])) {
    header('Location: pemesanan.php');
    exit;
}

if ($isEdit) {
    $draft = $_SESSION['draft_pesanan'];
    $nama = $draft['nama'];
    $nomor = $draft['nomor'];
    $alamat = $draft['alamat'];
    $barisPesanan = $draft['items'];
} else {
    unset($_SESSION['draft_pesanan']);
    $nama = '';
    $nomor = '';
    $alamat = '';
    $barisPesanan = [['kode' => '', 'jumlah' => 1]];
}
$token = tokenCsrf();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan - Rani Minang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="subpage-header">
        <h1>Rani Minang</h1>
        <p>Form Pemesanan</p>
    </header>
    <nav class="navbar subpage-nav" aria-label="Navigasi utama">
        <a href="index.html">Beranda</a>
        <a href="index.html#menu">Menu</a>
        <a href="pemesanan.php">Pemesanan</a>
    </nav>

    <main class="subpage-wrap">
        <section class="panel">
            <h2><?= $isEdit ? 'Ubah Pesanan' : 'Data Pemesan' ?></h2>
            <p class="panel-intro">Isi data pemesan, lalu pilih satu atau beberapa paket. Tekan <strong>Tambah Paket</strong> untuk menambah pesanan.</p>

            <form action="pesanan.php" method="post" id="form-pemesanan">
                <input type="hidden" name="token_csrf" value="<?= e($token) ?>">

                <div class="form-grid">
                    <div class="field">
                        <label for="nama">Nama Pemesan</label>
                        <input type="text" id="nama" name="nama" maxlength="60" value="<?= e($nama) ?>" required>
                    </div>
                    <div class="field">
                        <label for="nomor">Nomor Pemesan</label>
                        <input type="tel" id="nomor" name="nomor" maxlength="20" value="<?= e($nomor) ?>" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="field field-full">
                        <label for="alamat">Alamat Pemesan</label>
                        <textarea id="alamat" name="alamat" maxlength="500" placeholder="Masukkan alamat lengkap" required><?= e($alamat) ?></textarea>
                    </div>
                </div>

                <div class="field">
                    <span class="field-label">Pilihan Paket dan Jumlah</span>
                    <div class="package-list" id="package-list">
                        <?php foreach ($barisPesanan as $baris): ?>
                            <div class="package-row">
                                <div class="field">
                                    <label>Pilih Paket</label>
                                    <select name="paket[]" class="pilihan-paket" required>
                                        <option value="">-- Pilih Paket --</option>
                                        <?php foreach ($daftarPaket as $kode => $paket): ?>
                                            <option value="<?= e($kode) ?>" data-harga="<?= (int) $paket['harga'] ?>" <?= ($baris['kode'] ?? '') === $kode ? 'selected' : '' ?>><?= e($paket['nama']) ?> — <?= e(rupiah($paket['harga'])) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="field">
                                    <label>Jumlah</label>
                                    <input type="number" name="jumlah[]" min="1" max="999" value="<?= (int) ($baris['jumlah'] ?? 1) ?>" required>
                                </div>
                                <div class="price-cell">
                                    <span class="summary-label">Harga paket</span>
                                    <span class="package-price"></span>
                                </div>
                                <div class="remove-cell">
                                    <button type="button" class="button button-danger hapus-baris">Hapus</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <p class="help-text">Harga dihitung per paket</p>
                </div>

                <template id="template-paket">
                    <div class="package-row">
                        <div class="field">
                            <label>Pilih Paket</label>
                            <select name="paket[]" class="pilihan-paket" required>
                                <option value="">-- Pilih Paket --</option>
                                <option value="rendang" data-harga="15000">Paket Rendang — Rp 15.000</option>
                                <option value="cincang" data-harga="10000">Paket Cincang — Rp 10.000</option>
                                <option value="ikan_kembung" data-harga="15000">Paket Ikan Kembung — Rp 15.000</option>
                                <option value="ayam_goreng" data-harga="16000">Paket Ayam Goreng — Rp 16.000</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Jumlah</label>
                            <input type="number" name="jumlah[]" min="1" max="999" value="1" required>
                        </div>
                        <div class="price-cell">
                            <span class="summary-label">Harga paket</span>
                            <span class="package-price"></span>
                        </div>
                        <div class="remove-cell">
                            <button type="button" class="button button-danger hapus-baris">Hapus</button>
                        </div>
                    </div>
                </template>

                <div class="form-actions">
                    <button type="button" class="button button-secondary" id="tambah-paket">+ Tambah Paket</button>
                    <a class="button button-outline" href="index.html">Kembali</a>
                    <button type="submit" class="button button-primary">Lihat Daftar Pesanan</button>
                </div>
            </form>
        </section>
    </main>

    <script>
    (function () {
        const list = document.getElementById('package-list');
        const template = document.getElementById('template-paket');
        const addButton = document.getElementById('tambah-paket');
        const rupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });

        function updatePrice(row) {
            const select = row.querySelector('.pilihan-paket');
            const selected = select.options[select.selectedIndex];
            const price = selected ? Number(selected.dataset.harga || 0) : 0;
            row.querySelector('.package-price').textContent = price ? rupiah.format(price) : 'Belum dipilih';
        }

        list.querySelectorAll('.package-row').forEach(updatePrice);

        addButton.addEventListener('click', function () {
            const fragment = template.content.cloneNode(true);
            const row = fragment.querySelector('.package-row');
            list.appendChild(fragment);
            updatePrice(row);
        });

        list.addEventListener('change', function (event) {
            if (event.target.matches('.pilihan-paket')) {
                updatePrice(event.target.closest('.package-row'));
            }
        });

        list.addEventListener('click', function (event) {
            const button = event.target.closest('.hapus-baris');
            if (!button) return;
            const row = button.closest('.package-row');
            if (list.querySelectorAll('.package-row').length === 1) {
                row.querySelector('.pilihan-paket').value = '';
                row.querySelector('input[name="jumlah[]"]').value = '1';
                updatePrice(row);
                return;
            }
            row.remove();
        });
    })();
    </script>
</body>
</html>

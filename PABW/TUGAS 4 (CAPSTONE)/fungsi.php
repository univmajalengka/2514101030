<?php

function daftarPaket(): array
{
    return [
        'rendang' => ['nama' => 'Paket Rendang', 'harga' => 15000],
        'cincang' => ['nama' => 'Paket Cincang', 'harga' => 10000],
        'ikan_kembung' => ['nama' => 'Paket Ikan Kembung', 'harga' => 15000],
        'ayam_goreng' => ['nama' => 'Paket Ayam Goreng', 'harga' => 16000],
    ];
}

function e($nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

function rupiah(int $nominal): string
{
    return 'Rp ' . number_format($nominal, 0, ',', '.');
}

function tokenCsrf(): string
{
    if (empty($_SESSION['token_csrf'])) {
        $_SESSION['token_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['token_csrf'];
}

function csrfValid($token): bool
{
    return isset($_SESSION['token_csrf'])
        && is_string($token)
        && hash_equals($_SESSION['token_csrf'], $token);
}

function tampilkanKesalahan(array $daftarKesalahan, string $tautanKembali = 'pemesanan.php'): void
{
    http_response_code(422);
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Periksa Pesanan - Rani Minang</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header class="subpage-header">
            <h1>Rani Minang</h1>
            <p>Masakan Padang</p>
        </header>
        <main class="subpage-wrap">
            <section class="panel">
                <h2>Pesanan belum dapat diproses</h2>
                <div class="alert">
                    <ul>
                        <?php foreach ($daftarKesalahan as $pesan): ?>
                            <li><?= e($pesan) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <a class="button button-primary" href="<?= e($tautanKembali) ?>">Kembali</a>
            </section>
        </main>
    </body>
    </html>
    <?php
    exit;
}

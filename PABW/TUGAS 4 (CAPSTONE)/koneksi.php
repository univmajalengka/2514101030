<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'rani_minang';

mysqli_report(MYSQLI_REPORT_OFF);
$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_errno) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa pengaturan pada file koneksi.php.');
}

$koneksi->set_charset('utf8mb4');

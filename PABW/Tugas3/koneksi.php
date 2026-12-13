<?php
$server = "localhost"; //diperbaiki dari locaIhost menjadi localhost

$user = "root";
$password = "";

$nama_database = "pendaftaran_siswa"; //diperbaiki menambahkan titik koma

$db = mysqli_connect($server, $user, $password, $nama_database);

if (!$db) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($db, "utf8mb4");
?>

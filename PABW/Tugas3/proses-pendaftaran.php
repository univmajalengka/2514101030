<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["daftar"])) {
    http_response_code(405);
    exit("Akses tidak diizinkan.");
}

$nama = trim($_POST["nama"] ?? "");

$alamat = trim($_POST["alamat"] ?? "");
$jenis_kelamin = $_POST["jenis_kelamin"] ?? "";
$agama = $_POST["agama"] ?? "";
$sekolah_asal = trim($_POST["sekolah_asal"] ?? "");

$jenis_kelamin_valid = ["Laki-laki", "Perempuan"];
$agama_valid = ["Islam", "Kristen Protestan", "Katolik", "Hindu", "Buddha", "Konghucu"];

if (
    $nama === "" ||
    $alamat === "" ||
    $sekolah_asal === "" ||
    !in_array($jenis_kelamin, $jenis_kelamin_valid, true) || // diperbaiki menambahkan ! dikode
    !in_array($agama, $agama_valid, true) 
) {
    exit("Data pendaftaran tidak lengkap atau tidak valid.");
}

$sql = "INSERT INTO calon_siswa
        (nama, alamat, jenis_kelamin, agama, sekolah_asal)
        VALUES (?, ?, ?, ?, ?)"; // diperbaiki agar input tidak digabung langsung ke SQL.

$stmt = mysqli_prepare($db, $sql);
if (!$stmt) {
    exit("Gagal menyiapkan penyimpanan data: " . mysqli_error($db));
}

mysqli_stmt_bind_param(
    $stmt,
    "sssss",
    $nama,
    $alamat,
    $jenis_kelamin,
    $agama,
    $sekolah_asal
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($db);
    header("Location: form-daftar.php?status=berhasil");
    exit;
}

$error = mysqli_stmt_error($stmt);
mysqli_stmt_close($stmt);
mysqli_close($db);

exit("Pendaftaran gagal disimpan: " . htmlspecialchars($error));
?>

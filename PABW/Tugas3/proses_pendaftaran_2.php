<?php

include("koneksi.php");

// cek apakah tombol daftar sudah diklik atau belum?
if(isset($_POST['daftar'])){

    // ambil data dari formulir
    $nama = $_POST['nama'] ?? '';
    $alamat = $_POST['alamat'] ?? '';
    $jk = $_POST['jenis_kelamin'] ?? '';
    $agama = $_POST['agama'] ?? '';
    $sekolah = $_POST['sekolah_asal'] ?? ''; //Perbaikan validasi

    // buat query
    $sql = "INSERT INTO calon_siswa 
    (nama, alamat, jenis_kelamin, agama, sekolah_asal)
    VALUES (?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($db, $sql);
    
    mysqli_stmt_bind_param(
    $stmt,
    "sssss",
    $nama,
    $alamat,
    $jk,
    $agama,
    $sekolah //Perbaikan berpotensi menyebabkan SQL Injection
);

$query = mysqli_stmt_execute($stmt);

    // apakah query simpan berhasil?
    if($query) {

        // kalau berhasil alihkan ke halaman index.php dengan status=sukses
        header('Location: form_daftar.php?status=sukses');//perbaikan index
        exit;//Perbaikan eksekusi PHP yang masih dapat berlanjut setelah proses pengalihan

    } else {

        // kalau gagal alihkan ke halaman index.php dengan status=gagal
        header('Location: form_daftar.php?status=gagal');
        exit;

    }

} else {
    die("Akses dilarang...");
}

?>
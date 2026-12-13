<?php
$status = $_GET["status"] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Siswa Baru - SMK Koding</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 35px 16px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f2f4f7;
            color: #273142;
            font-family: Arial, Helvetica, sans-serif;
        }

        .form-container {
            width: 100%;
            max-width: 620px;
            padding: 38px;
            background: #ffffff;
            border: 1px solid #e1e5eb;
            border-radius: 12px;
        }

        h1 {
            margin: 0;
            text-align: center;
            font-size: 28px;
            font-weight: 700;
        }

        .sekolah {
            margin: 10px 0 30px;
            color: #64748b;
            text-align: center;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label,
        legend {
            display: block;
            margin-bottom: 9px;
            color: #273142;
            font-size: 14px;
            font-weight: 600;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #d6dce5;
            border-radius: 7px;
            background: #ffffff;
            color: #273142;
            font: inherit;
            font-size: 14px;
            outline: none;
        }

        input[type="text"]:focus,
        textarea:focus,
        select:focus {
            border-color: #547da8;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        fieldset {
            margin: 0;
            padding: 0;
            border: 0;
        }

        .radio-group {
            display: flex;
            align-items: center;
            gap: 22px;
            min-height: 40px;
        }

        .radio-group label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin: 0;
            font-weight: 400;
        }

        input[type="radio"] {
            accent-color: #547da8;
        }

        button {
            width: 100%;
            margin-top: 5px;
            padding: 13px;
            border: 0;
            border-radius: 7px;
            background: #547da8;
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        button:hover {
            background: #456b94;
        }

        @media (max-width: 520px) {
            .form-container {
                padding: 28px 21px;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>
</head>
<body>
    <main class="form-container">
        <?php
        // Memeriksa apakah proses pendaftaran sebelumnya berhasil.
        // Jika berhasil, tampilkan pemberitahuan kepada pengguna.
        if ($status === "berhasil"):
        ?>
            <script>
                alert("Pendaftaran berhasil");
            </script>
        <?php endif; ?>
        <h1>Pendaftaran Siswa Baru</h1>
        <p class="sekolah">SMK Koding</p>

        <!-- Form mengirimkan data pendaftaran ke proses-pendaftaran.php menggunakan metode POST. -->
        <form action="proses-pendaftaran.php" method="POST">
            <div class="form-group">
                <label for="nama">Nama</label>
                <!-- Input untuk mengisi nama calon siswa. -->
                <input type="text" name="nama" id="nama" required>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <!-- Textarea untuk mengisi alamat calon siswa. -->
                <textarea name="alamat" id="alamat" required></textarea>
            </div>

            <div class="form-group">
                <fieldset>
                    <legend>Jenis Kelamin</legend>
                    <!-- Pilihan jenis kelamin; pengguna harus memilih salah satu. -->
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="jenis_kelamin" value="Laki-laki" required>
                            Laki-laki
                        </label>
                        <label>
                            <input type="radio" name="jenis_kelamin" value="Perempuan" required>
                            Perempuan
                        </label>
                    </div>
                </fieldset>
            </div>

            <div class="form-group">
                <label for="agama">Agama</label>
                <!-- Daftar pilihan agama yang tersedia. -->
                <select name="agama" id="agama" required>
                    <option value="">Pilih Agama</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen Protestan">Kristen Protestan</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Buddha">Buddha</option>
                    <option value="Konghucu">Konghucu</option>
                </select>
            </div>

            <div class="form-group">
                <label for="sekolah_asal">Sekolah Asal</label>
                <!-- Input untuk mengisi nama sekolah asal. -->
                <input type="text" name="sekolah_asal" id="sekolah_asal" required>
            </div>

            <!-- Tombol untuk mengirim seluruh data pendaftaran. -->
            <button type="submit" name="daftar">Daftar</button>
        </form>
    </main>
</body>
</html>
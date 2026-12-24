<?php
// Nur Fahmi Hidayat - 250102055 (TI-2B)
$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembelian Kendaraan</title>
    <link rel="stylesheet" href="form.css?v=2">
    <style>
    .sukses {
        background: #e6f4ea;
        border-left: 5px solid #2e7d32;
        padding: 10px;
        margin-bottom: 16px;
        color: #1e4620;
    }
    </style>
        <link rel="stylesheet" href="hiasan/banyak.css">

</head>

<body>
    <header class="navbar">
        <h1>Pembelian Kendaraan</h1>
        <nav>
            <ul class="menu">
                <li><a href="#tentang">Tentang</a></li>
                <li><a href="data.php">Liat data</a></li>
                <li><a href="#panduan">Panduan</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="wadah-logo">
            <img src="pnc.png" alt="Logo PNC" class="logo">
        </div>

        <?php if ($status === "sukses") { ?>
        <p class="sukses">Data pelanggan berhasil disimpan.</p>
        <?php } ?>

        <form method="POST" action="proses_form.php">
            <label for="nik">Nik :</label>
            <input type="text" id="nik" name="nik" maxlength="15">

            <label for="nama">Nama Lengkap:</label>
            <input type="text" id="nama" name="nama" maxlength="100">

            <label for="email">Email:</label>
            <input type="text" id="email" name="email" maxlength="100">

            <label for="hp">Nomor HP:</label>
            <input type="text" id="hp" name="hp" maxlength="13">

            <label for="pekerjaan">Pekerjaan:</label>
            <select id="pekerjaan" name="pekerjaan">
                <option value="">-- Pilih Pekerjaan --</option>
                <option value="Mahasiswa">Mahasiswa</option>
                <option value="Pegawai Negeri">Pegawai Negeri</option>
                <option value="Bos">Bos</option>
            </select>

            <label for="alamat">Alamat:</label>
            <textarea id="alamat" name="alamat" rows="4"></textarea>

            <button type="submit">Simpan</button>
        </form>
    </main>

    <footer class="footer">
        <p id="info-pembuat">&copy; 2026 Tugas Kelompok PWD</p>
    </footer>
</body>

</html>
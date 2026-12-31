<?php
require_once "cek_login.php";
require_once "koneksi.php";

$id = $_GET["id"];

$data = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_transaksi='$id'");
$t = mysqli_fetch_assoc($data);

if (!$t || ($_SESSION["role"] == "pembeli" && $t["id_user"] != $_SESSION["id_user"])) {
    header("Location: riwayat.php");
    exit;
}

$item = mysqli_query($koneksi, "SELECT detail_transaksi.*, kendaraan.nama
FROM detail_transaksi
JOIN kendaraan ON detail_transaksi.id_kendaraan = kendaraan.id_kendaraan
WHERE id_transaksi='$id'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include "menu.php"; ?>

<div class="container">

    <h2>Detail Transaksi</h2>

    <p>Tanggal: <?php echo $t["tanggal"]; ?></p>

    <table class="tabel">
        <tr>
            <th>Kendaraan</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>

        <?php while ($d = mysqli_fetch_assoc($item)) { ?>
        <tr>
            <td><?php echo $d["nama"]; ?></td>
            <td><?php echo $d["jumlah"]; ?></td>
            <td>Rp <?php echo number_format($d["subtotal"], 0, ",", "."); ?></td>
        </tr>
        <?php } ?>

    </table>

    <h3>Total: Rp <?php echo number_format($t["total"], 0, ",", "."); ?></h3>

    <a href="riwayat.php">Kembali</a>

</div>

</body>
</html>

<?php
require_once "cek_login.php";
require_once "koneksi.php";

$id_user = $_SESSION["id_user"];

if ($_SESSION["role"] == "pembeli") {
    $data = mysqli_query($koneksi, "SELECT * FROM transaksi
    WHERE id_user = '$id_user'
    ORDER BY id_transaksi DESC");
} else {
    $data = mysqli_query($koneksi, "SELECT * FROM transaksi
    ORDER BY id_transaksi DESC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include "menu.php"; ?>

<div class="container">

    <h2>Riwayat Transaksi</h2>

    <table class="tabel">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($t = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $t["tanggal"]; ?></td>
            <td>Rp <?php echo number_format($t["total"], 0, ",", "."); ?></td>
            <td>
                <a href="detail.php?id=<?php echo $t["id_transaksi"]; ?>">
                    Detail
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>

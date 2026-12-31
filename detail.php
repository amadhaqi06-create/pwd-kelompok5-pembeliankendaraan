<?php
require_once "cek_login.php";
require_once "koneksi.php";
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
$t = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_transaksi = $id"));

// pembeli tidak boleh melihat transaksi orang lain
if (!$t || ($_SESSION["role"] == "pembeli" && $t["id_user"] != $_SESSION["id_user"])) {
    header("Location: riwayat.php");
    exit;
}
$item = mysqli_query($koneksi, "SELECT detail_transaksi.*, kendaraan.nama FROM detail_transaksi
        JOIN kendaraan ON detail_transaksi.id_kendaraan = kendaraan.id_kendaraan
        WHERE id_transaksi = $id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Transaksi</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include "menu.php"; ?>
  <main class="container">
    <h2>Detail Transaksi #<?php echo $id; ?></h2>
    <p>Tanggal: <?php echo $t["tanggal"]; ?></p>
    <div class="tabel-wrap">
      <table class="tabel">
        <tr><th>Kendaraan</th><th>Jumlah</th><th>Subtotal</th></tr>
        <?php while ($d = mysqli_fetch_assoc($item)) { ?>
        <tr>
          <td><?php echo htmlspecialchars($d["nama"]); ?></td>
          <td><?php echo $d["jumlah"]; ?></td>
          <td>Rp <?php echo number_format($d["subtotal"], 0, ",", "."); ?></td>
        </tr>
        <?php } ?>
      </table>
    </div>
    <p class="harga">Total: Rp <?php echo number_format($t["total"], 0, ",", "."); ?></p>
    <a href="riwayat.php">Kembali</a>
  </main>
</body>
</html>

<?php
require_once "cek_login.php";
require_once "koneksi.php";
// pembeli hanya melihat miliknya, admin melihat semua
$syarat = "";
if ($_SESSION["role"] == "pembeli") $syarat = "WHERE transaksi.id_user = " . (int) $_SESSION["id_user"];
$data = mysqli_query($koneksi, "SELECT transaksi.*, users.nama FROM transaksi
        JOIN users ON transaksi.id_user = users.id_user
        $syarat ORDER BY transaksi.id_transaksi DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Riwayat</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include "menu.php"; ?>
  <main class="container">
    <h2>Riwayat Transaksi</h2>
    <div class="tabel-wrap">
      <table class="tabel">
        <tr><th>No</th><th>Tanggal</th><th>Pembeli</th><th>Total</th><th>Aksi</th></tr>
        <?php $no = 1; while ($t = mysqli_fetch_assoc($data)) { ?>
        <tr>
          <td><?php echo $no++; ?></td>
          <td><?php echo $t["tanggal"]; ?></td>
          <td><?php echo htmlspecialchars($t["nama"]); ?></td>
          <td>Rp <?php echo number_format($t["total"], 0, ",", "."); ?></td>
          <td><a href="detail.php?id=<?php echo $t["id_transaksi"]; ?>">Detail</a></td>
        </tr>
        <?php } ?>
      </table>
    </div>
  </main>
</body>
</html>

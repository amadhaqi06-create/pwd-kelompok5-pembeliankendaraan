<?php
require_once "cek_login.php";
require_once "koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM kendaraan ORDER BY nama");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Katalog</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include "menu.php"; ?>
  <main class="container">
    <h2>Halo, <?php echo htmlspecialchars($_SESSION["nama"]); ?></h2>
    <div class="grid">
      <?php while ($k = mysqli_fetch_assoc($data)) { ?>
      <div class="card">
        <?php if ($k["foto"] != "" && file_exists("img/" . $k["foto"])) { ?>
          <img src="img/<?php echo htmlspecialchars($k["foto"]); ?>" alt="<?php echo htmlspecialchars($k["nama"]); ?>">
        <?php } else { ?>
          <div class="tanpa-foto">Belum ada foto</div>
        <?php } ?>
        <h3><?php echo htmlspecialchars($k["nama"]); ?></h3>
        <p><?php echo $k["jenis"]; ?> | Stok <?php echo $k["stok"]; ?></p>
        <p class="harga">Rp <?php echo number_format($k["harga"], 0, ",", "."); ?></p>
        <?php if ($_SESSION["role"] == "pembeli" && $k["stok"] > 0) { ?>
          <a href="beli.php?id=<?php echo $k["id_kendaraan"]; ?>">Beli</a>
        <?php } ?>
      </div>
      <?php } ?>
    </div>
  </main>
</body>
</html>

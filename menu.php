<header class="navbar">
  <a href="index.php" class="logo">Showroom Kita</a>
  <nav>
    <a href="index.php">Katalog</a>
    <?php if ($_SESSION["role"] == "admin") { ?>
      <a href="kendaraan.php">Kelola Kendaraan</a>
    <?php } else { ?>
      <a href="beli.php">Beli</a>
    <?php } ?>
    <a href="riwayat.php">Riwayat</a>
    <a href="logout.php">Logout</a>
  </nav>
</header>

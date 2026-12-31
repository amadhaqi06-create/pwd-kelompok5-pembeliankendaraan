<?php
require_once "cek_login.php";
wajibRole("pembeli");
require_once "koneksi.php";
$pesan = "";

if (isset($_POST["simpan"])) {
    // 1. kumpulkan item, kendaraan yang sama dijumlahkan
    $beli = [];
    foreach ($_POST["id_kendaraan"] as $i => $id) {
        $id = (int) $id;
        $jumlah = (int) $_POST["jumlah"][$i];
        if ($id > 0 && $jumlah > 0) {
            if (!isset($beli[$id])) $beli[$id] = 0;
            $beli[$id] += $jumlah;
        }
    }
    if (count($beli) == 0) $pesan = "Pilih minimal 1 kendaraan";

    // 2. cek stok, hitung subtotal dengan harga dari database
    $detail = [];
    $total = 0;
    foreach ($beli as $id => $jumlah) {
        $k = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM kendaraan WHERE id_kendaraan = $id"));
        if (!$k || $jumlah > $k["stok"]) {
            $pesan = "Stok tidak cukup";
            break;
        }
        $subtotal = $k["harga"] * $jumlah;
        $total += $subtotal;
        $detail[] = [$id, $jumlah, $subtotal];
    }

    // 3. simpan transaksi, detailnya, lalu kurangi stok
    if ($pesan == "") {
        $id_user = (int) $_SESSION["id_user"];
        mysqli_query($koneksi, "INSERT INTO transaksi (tanggal, id_user, total) VALUES (CURDATE(), $id_user, $total)");
        $id_transaksi = mysqli_insert_id($koneksi);
        foreach ($detail as $d) {
            mysqli_query($koneksi, "INSERT INTO detail_transaksi (id_transaksi, id_kendaraan, jumlah, subtotal) VALUES ($id_transaksi, $d[0], $d[1], $d[2])");
            mysqli_query($koneksi, "UPDATE kendaraan SET stok = stok - $d[1] WHERE id_kendaraan = $d[0]");
        }
        header("Location: detail.php?id=$id_transaksi");
        exit;
    }
}
$pilihan = isset($_GET["id"]) ? (int) $_GET["id"] : 0; // dari tombol Beli
$data = mysqli_query($koneksi, "SELECT * FROM kendaraan WHERE stok > 0 ORDER BY nama");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beli Kendaraan</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include "menu.php"; ?>
  <main class="container">
    <h2>Beli Kendaraan</h2>
    <p class="error" id="pesan"><?php echo $pesan; ?></p>
    <form class="form" method="post" onsubmit="return cekTransaksi()">
      <div id="daftar-item">
        <div class="item">
          <select name="id_kendaraan[]" onchange="hitung()">
            <option value="" data-harga="0">-- Pilih kendaraan --</option>
            <?php while ($k = mysqli_fetch_assoc($data)) { ?>
              <option value="<?php echo $k["id_kendaraan"]; ?>" data-harga="<?php echo $k["harga"]; ?>" <?php if ($k["id_kendaraan"] == $pilihan) echo "selected"; ?>>
                <?php echo htmlspecialchars($k["nama"]) . " (stok " . $k["stok"] . ")"; ?>
              </option>
            <?php } ?>
          </select>
          <input type="number" name="jumlah[]" value="1" min="1" oninput="hitung()">
          <span class="subtotal">Rp 0</span>
        </div>
      </div>
      <button type="button" onclick="tambahItem()">+ Tambah item</button>
      <p class="harga">Total: <span id="total">Rp 0</span></p>
      <button type="submit" name="simpan">Beli Sekarang</button>
    </form>
  </main>
  <script src="js/transaksi.js"></script>
</body>
</html>

<?php
require_once "cek_login.php";
wajibRole("admin");
require_once "koneksi.php";

// ada id = UBAH, tidak ada = TAMBAH
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
$pesan = "";
$k = ["nama" => "", "jenis" => "Mobil", "harga" => "", "stok" => "", "foto" => ""];
if ($id > 0) {
    $k = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM kendaraan WHERE id_kendaraan = $id"));
    if (!$k) {
        header("Location: kendaraan.php");
        exit;
    }
}

if (isset($_POST["simpan"])) {
    $nama = trim($_POST["nama"]);
    $jenis = $_POST["jenis"];
    $harga = (int) $_POST["harga"];
    $stok = (int) $_POST["stok"];
    $foto = $k["foto"]; // pakai foto lama jika tidak diganti

    if ($nama == "" || $harga <= 0 || $stok < 0) $pesan = "Data belum benar";

    // upload foto baru (hanya gambar jpg atau png)
    if ($pesan == "" && $_FILES["foto"]["name"] != "") {
        $ext = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
        if (in_array($ext, ["jpg", "jpeg", "png"]) && $_FILES["foto"]["error"] == 0 && getimagesize($_FILES["foto"]["tmp_name"])) {
            $foto = time() . "." . $ext;
            if (!move_uploaded_file($_FILES["foto"]["tmp_name"], "img/" . $foto)) $pesan = "Foto gagal disimpan";
        } else {
            $pesan = "Foto harus jpg/png dan tidak terlalu besar";
        }
    }

    if ($pesan == "") {
        if ($id > 0) {
            $stmt = mysqli_prepare($koneksi, "UPDATE kendaraan SET nama=?, jenis=?, harga=?, stok=?, foto=? WHERE id_kendaraan=?");
            mysqli_stmt_bind_param($stmt, "ssiisi", $nama, $jenis, $harga, $stok, $foto, $id);
        } else {
            $stmt = mysqli_prepare($koneksi, "INSERT INTO kendaraan (nama, jenis, harga, stok, foto) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssiis", $nama, $jenis, $harga, $stok, $foto);
        }
        mysqli_stmt_execute($stmt);
        header("Location: kendaraan.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Kendaraan</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include "menu.php"; ?>
  <main class="container">
    <h2><?php echo $id > 0 ? "Ubah" : "Tambah"; ?> Kendaraan</h2>
    <p class="error" id="pesan"><?php echo $pesan; ?></p>
    <form class="form" method="post" enctype="multipart/form-data" onsubmit="return cekKendaraan()">
      <label for="nama">Nama kendaraan</label>
      <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($k["nama"]); ?>">
      <label for="jenis">Jenis</label>
      <select id="jenis" name="jenis">
        <option <?php if ($k["jenis"] == "Mobil") echo "selected"; ?>>Mobil</option>
        <option <?php if ($k["jenis"] == "Motor") echo "selected"; ?>>Motor</option>
      </select>
      <label for="harga">Harga (Rp)</label>
      <input type="number" id="harga" name="harga" value="<?php echo $k["harga"]; ?>">
      <label for="stok">Stok</label>
      <input type="number" id="stok" name="stok" value="<?php echo $k["stok"]; ?>">
      <label for="foto">Foto (jpg/png)</label>
      <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png">
      <button type="submit" name="simpan">Simpan</button>
    </form>
  </main>
  <script src="js/validasi.js"></script>
</body>
</html>

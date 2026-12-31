<?php
require_once "cek_login.php";
wajibRole("pembeli");
require_once "koneksi.php";

$pesan = "";

if (isset($_POST["beli"])) {
    $id_user = $_SESSION["id_user"];
    $id_kendaraan = $_POST["id_kendaraan"];
    $jumlah = (int) $_POST["jumlah"];

    $data = mysqli_query($koneksi, "SELECT * FROM kendaraan WHERE id_kendaraan='$id_kendaraan'");
    $kendaraan = mysqli_fetch_assoc($data);

    if ($kendaraan && $jumlah > 0 && $jumlah <= $kendaraan["stok"]) {

        $total = $kendaraan["harga"] * $jumlah;

        mysqli_query($koneksi, "INSERT INTO transaksi (tanggal, id_user, total)
        VALUES (CURDATE(), '$id_user', '$total')");

        $id_transaksi = mysqli_insert_id($koneksi);

        mysqli_query($koneksi, "INSERT INTO detail_transaksi
        (id_transaksi, id_kendaraan, jumlah, subtotal)
        VALUES ('$id_transaksi', '$id_kendaraan', '$jumlah', '$total')");

        mysqli_query($koneksi, "UPDATE kendaraan
        SET stok = stok - $jumlah
        WHERE id_kendaraan = '$id_kendaraan'");

        header("Location: detail.php?id=$id_transaksi");
        exit;

    } else {
        $pesan = "Stok tidak cukup atau jumlah tidak valid!";
    }
}

$data = mysqli_query($koneksi, "SELECT * FROM kendaraan WHERE stok > 0");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beli Kendaraan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include "menu.php"; ?>

<div class="container">

    <h2>Beli Kendaraan</h2>

    <p class="error"><?php echo $pesan; ?></p>

    <form method="post" class="form">

        <label>Pilih Kendaraan</label>
        <select name="id_kendaraan" id="kendaraan" onchange="hitung()" required>
            <option value="" data-harga="0">-- Pilih Kendaraan --</option>

            <?php while ($k = mysqli_fetch_assoc($data)) { ?>
                <option value="<?php echo $k['id_kendaraan']; ?>"
                    data-harga="<?php echo $k['harga']; ?>">
                    <?php echo htmlspecialchars($k['nama']); ?>
                    - Rp <?php echo number_format($k['harga']); ?>
                    (Stok: <?php echo $k['stok']; ?>)
                </option>
            <?php } ?>

        </select>

        <label>Jumlah Beli</label>
        <input type="number" name="jumlah" id="jumlah"
        value="1" min="1" oninput="hitung()" required>

        <p class="harga">
            Total: <span id="total">Rp 0</span>
        </p>

        <button type="submit" name="beli">Beli Sekarang</button>

    </form>

</div>

<script src="js/transaksi.js"></script>

</body>
</html>

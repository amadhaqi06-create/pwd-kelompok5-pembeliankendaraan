<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.php");
    exit;
}
require_once "koneksi.php";

// 1. Ambil data dari form
$nama     = isset($_POST["nama"]) ? trim($_POST["nama"]) : "";
$username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
$password = isset($_POST["password"]) ? $_POST["password"] : "";

// 2. Validasi
$errors = array();

if ($nama == "") {
    $errors[] = "Nama lengkap tidak boleh kosong.";
} elseif (strlen($nama) > 100) {
    $errors[] = "Nama lengkap maksimal 100 karakter.";
}

if ($username == "") {
    $errors[] = "Username tidak boleh kosong.";
} elseif (strlen($username) > 50) {
    $errors[] = "Username maksimal 50 karakter.";
}

if (strlen($password) < 6) {
    $errors[] = "Password minimal 6 karakter.";
}

// cek apakah username sudah dipakai
if (empty($errors)) {
    $cek = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE username = ?");
    mysqli_stmt_bind_param($cek, "s", $username);
    mysqli_stmt_execute($cek);
    if (mysqli_num_rows(mysqli_stmt_get_result($cek)) > 0) {
        $errors[] = "Username sudah dipakai.";
    }
}

// 3. Simpan ke database jika tidak ada kesalahan
if (empty($errors)) {
    $hash = password_hash($password, PASSWORD_DEFAULT); // password diacak

    // role tidak diisi, otomatis "pembeli" dari database
    $stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama, username, password) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $nama, $username, $hash);
    mysqli_stmt_execute($stmt);

    header("Location: login.php?daftar=sukses");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pendaftaran Gagal</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="container">
    <h2>Data Tidak Valid</h2>
    <ul class="error">
      <?php foreach ($errors as $pesan) { ?>
        <li><?php echo htmlspecialchars($pesan); ?></li>
      <?php } ?>
    </ul>
    <a href="register.php">Kembali ke form</a>
  </main>
</body>
</html>

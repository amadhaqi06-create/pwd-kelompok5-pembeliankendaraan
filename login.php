<?php
session_start();
require_once "koneksi.php";
$pesan = "";
$berhasil = false;
if (isset($_GET["daftar"])) $pesan = "Registrasi berhasil, silakan login";

if (isset($_POST["masuk"])) {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $_POST["username"]);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($user && password_verify($_POST["password"], $user["password"])) {
        $_SESSION["id_user"] = $user["id_user"];
        $_SESSION["nama"] = $user["nama"];
        $_SESSION["role"] = $user["role"]; // penentu hak akses
        $berhasil = true;
    } else {
        $pesan = "Login gagal: username atau password salah";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="container">
    <h2>Login</h2>
    <p class="error" id="pesan"><?php echo $pesan; ?></p>
    <form class="form" method="post" onsubmit="return cekLogin()">
      <label for="username">Username</label>
      <input type="text" id="username" name="username">
      <label for="password">Password</label>
      <input type="password" id="password" name="password">
      <button type="submit" name="masuk">Masuk</button>
    </form>
    <p><a href="register.php">Belum punya akun? Daftar</a></p>
    <?php if ($berhasil) { ?>
    <script>
      alert("Login berhasil"); // notifikasi, lalu pindah halaman
      window.location = "index.php";
    </script>
    <?php } ?>
  </main>
  <script src="js/validasi.js"></script>
</body>
</html>

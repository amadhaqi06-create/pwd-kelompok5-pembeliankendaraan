<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="container">
    <h2>Daftar Akun Pembeli</h2>
    <p class="error" id="pesan"></p>
    <form class="form" action="proses_register.php" method="post" onsubmit="return cekDaftar()">
      <label for="nama">Nama lengkap</label>
      <input type="text" id="nama" name="nama">
      <label for="username">Username</label>
      <input type="text" id="username" name="username">
      <label for="password">Password (minimal 6 karakter)</label>
      <input type="password" id="password" name="password">
      <button type="submit">Daftar</button>
    </form>
    <p><a href="login.php">Sudah punya akun? Login</a></p>
  </main>
  <script src="js/validasi.js"></script>
</body>
</html>

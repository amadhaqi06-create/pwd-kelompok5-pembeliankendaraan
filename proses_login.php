<?php
session_start();
require_once "koneksi.php";

// Hanya menerima data dari form login
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: login.php");
    exit;
}

$username = $_POST["username"];
$password = $_POST["password"];

// Cari user di tabel users (tanda ? mencegah SQL injection)
$stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($user && password_verify($password, $user["password"])) {
    session_regenerate_id(true); // ganti ID session setelah login
    $_SESSION["id_user"] = $user["id_user"];
    $_SESSION["nama"] = $user["nama"];
    $_SESSION["role"] = $user["role"]; // admin atau pembeli
    $pesan = "Login berhasil";
    $tujuan = "index.php";
} else {
    $pesan = "Login gagal: username atau password salah";
    $tujuan = "login.php";
}
?>
<script>
  // notifikasi, lalu pindah halaman
  alert("<?php echo $pesan; ?>");
  window.location = "<?php echo $tujuan; ?>";
</script>
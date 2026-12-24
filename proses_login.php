<?php
session_start();
require_once 'koneksi.php';

// Hanya menerima data dari form login
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: login.php');
    exit();
}

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = mysqli_prepare($koneksi, "SELECT * FROM user WHERE username = ?");
if (!$stmt) {
    die("Query gagal: Periksa tabel user didatabase.");
}
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($user && password_verify($password, $user["password"])) {
    session_regenerate_id(true);
    $_SESSION["id_user"] = $user["id"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["nama_lengkap"] = $user["nama_lengkap"];
    header("Location: pilihan_menu.php");
    exit;
}
echo "<p>Username atau password salah!</p>";
echo "<a href='login.php'>Kembali ke Login</a>";
?>
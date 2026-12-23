<?php
session_start();
require_once '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header("Location: login.php");
    exit;
}
// ini bagian mendaftar(masuk ke table)
if(isset($_POST['daftar'])){
    $username = trim($_POST['username'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $password = trim($_POST['password'] ?? "");

    if($username === '' || $email === '' || $password === ''){
        $_SESSION['auth_eror'] = "semua pendaftaran harus di isi";
        header("Location:daftar.php");
        exit;
    }
    // cek  apakah email dan username duplikat
    $cek = mysqli_prepare($koneksi,"SELECT id FROM users WHERE username = ? OR email = ?");
    mysqli_stmt_bind_param($cek,"ss",$username,$email);
    mysqli_stmt_execute($cek);
    

    if(mysqli_stmt_num_rows)

}
?>
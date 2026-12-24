<?php
session_start();
require_once '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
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
    mysqli_stmt_store_result($cek);



    if(mysqli_stmt_num_rows($cek) > 0){
        mysqli_stmt_close($cek);
        $_SESSION['auth_eror'] = "Username atau Email sudah digunakan";
        header("Location: daftar.php");
        exit;
    }
    mysqli_stmt_close($cek);
    
    // disini biar pelanggan auto jadi user bukan admin
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $query = "INSERT INTO users (username, password, email) VALUES (?,?,?)";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt ,"sss", $username, $hashed_password, $email);
    
    if(mysqli_stmt_execute($stmt)){
        mysqli_stmt_close($stmt);
        $_SESSION['auth_sukses'] = "anda berhasil mendaftar silahkan login";
        header("Location: login.php");
        exit;
    }

    mysqli_stmt_close($stmt);
    $_SESSION['auth_eror'] = "Terjadi kesalahan saat mendaftar. Silakan coba lagi.";
    exit;

}

// untuk yang login dengan aplikasi
if(isset($_POST["login"])){
    $username=trim($_POST['username'] ?? "");
    $password=$_POST['password'] ?? "";

    $query = "SELECT id, username, password FROM users WHERE username = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if($user && password_verify($password,$user["password"])){
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'] ?? 'user'; //agar di set langsung jadi user bukan admin

        if($_SESSION['role'] === 'admin') {
            header("Location: ../admin/"); //ini ke tempat yang boleh di akses admin
        } else {
            header("Location: ../index.php"); //di arahkan kemana
        }
        exit;
    }
    $_SESSION['auth_eror'] = "Username atau Password salah";
    header("Location: login.php");
    exit;
}
?>
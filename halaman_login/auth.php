<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// mengecek apakah sudah login
if(!isset($_SESSION['user_id']) || !isset($_SESSION['role'])){
    header("Location: ../halaman_login/login.php"); 
    exit;
}
// sekarang bagian role

// khusus untuk admin
function khususAdmin(){
    if(!isset($_SESSION['role']) !== 'admin'){
        header("Location: ../halaman_login/login.php");
        exit;
    }
}
function khususPelanggan(){
    if(!isset($_SESSION['role']) !== 'pelanggan'){
        header("Location: ../halaman_login/daftar.php");
        exit;
    }
}

?>


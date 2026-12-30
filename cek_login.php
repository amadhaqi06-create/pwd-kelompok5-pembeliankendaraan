<?php
// Dipasang paling atas di halaman yang harus login
session_start();
if (!isset($_SESSION["id_user"])) {
    header("Location: login.php");
    exit;
}

// Membatasi halaman untuk role tertentu
function wajibRole($role) {
    if ($_SESSION["role"] != $role) {
        header("Location: index.php");
        exit;
    }
}

<?php
session_start();
session_destroy(); // hapus data login
header("Location: login.php");
exit;

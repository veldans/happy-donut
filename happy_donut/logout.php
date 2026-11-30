<?php
session_start();
session_destroy(); // Menghapus semua sesi login
header("Location: login.php"); // Redirect ke halaman login
exit();
?>
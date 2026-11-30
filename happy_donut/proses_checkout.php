<?php
session_start();
require 'db.php';

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

$alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
$metode = mysqli_real_escape_string($conn, $_POST['metode']);
$tanggal = date('Y-m-d');

foreach ($cart as $id_produk => $jumlah) {
    mysqli_query($conn, "INSERT INTO transaksi (id_produk, jumlah, alamat, metode_pembayaran, tanggal) 
    VALUES ('$id_produk', '$jumlah', '$alamat', '$metode', '$tanggal')");
}

unset($_SESSION['cart']);

echo "<script>alert('Pesanan berhasil dikonfirmasi!'); window.location='produk.php';</script>";
?>
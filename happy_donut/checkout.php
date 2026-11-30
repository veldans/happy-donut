<?php
session_start();
require 'db.php';

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style_checkout.css">
    <title>Document</title>
</head>
<body>
    <div class="navbar">
    <h1>happy donut</h1>
    <div>
      <a href="beranda.php">Beranda</a>
      <a href="produk.php">Produk</a>
      <a href="checkout.php">Checkout</a>
      <a href="login.php">Login</a>
    </div>
  </div>

  <div class="container">
    <h2>Checkout</h2>

    <table>
      <thead>
        <tr>
          <th>Produk</th>
          <th>Harga</th>
          <th>Jumlah</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($cart as $id_produk => $jumlah): 
            $query = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id_produk");
            $data = mysqli_fetch_assoc($query);
            $subtotal = $data['harga'] * $jumlah;
            $total += $subtotal;
        ?>
        <tr>
          <td><?= $data['nama'] ?></td>
          <td>Rp <?= number_format($data['harga'], 0, ',', '.') ?></td>
          <td><?= $jumlah ?></td>
          <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
          <th colspan="3">Total</th>
          <th>Rp <?= number_format($total, 0, ',', '.') ?></th>
        </tr>
      </tbody>
    </table>

    <!-- Form Checkout -->
    <form action="proses_checkout.php" method="POST">
      <div class="form-group">
        <label for="alamat">Alamat Pengiriman</label>
        <textarea name="alamat" id="alamat" rows="3" required placeholder="Contoh: Jl. sudirman No. 1, jakarta"></textarea>
      </div>

      <div class="form-group">
        <label for="metode">Metode Pembayaran</label>
        <select name="metode" id="metode" required>
          <option value="">-- Pilih Metode Pembayaran --</option>
          <option value="Transfer Bank">Transfer Bank (BCA, BRI, Mandiri)</option>
          <option value="COD">Cash on Delivery (COD)</option>
          <option value="E-Wallet">E-Wallet (OVO, DANA, GoPay)</option>
        </select>
      </div>

      <button type="submit" class="btn-checkout">Konfirmasi Pesanan</button>
    </form>
  </div>

</body>
</html>
</body>
</html>
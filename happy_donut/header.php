<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>happy donut</title>
  <link rel="stylesheet" href="/vapestore/assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <script src="age-verification.js" defer></script>
</head>
<body>

<header>
  <div class="container">
    <div class="logo">happy donut</div>
    <nav>
      <a href="index.php">Beranda</a>
      <a href="product.php">Produk</a>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="checkout.php">Checkout</a>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main></main>
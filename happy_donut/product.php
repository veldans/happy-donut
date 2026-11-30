<?php include 'header.php'; ?>
<?php
$products = [
  ['id'=>1,'name'=>'donut manis','price'=>10000,'image'=>'manis.jpeg'],
  ['id'=>2,'name'=>'donut coklat','price'=>10000,'image'=>'coklat.jpeg'],
  ['id'=>3,'name'=>'donut keju','price'=>12000,'image'=>'keju.jpeg'],
  ['id'=>4,'name'=>'donut kacang ','price'=>12000,'image'=>'kacang.jpeg'],
  ['id'=>5,'name'=>'donut stroberi','price'=>15000,'image'=>'stroberi.jpeg']
];
?>
<link rel="stylesheet" href="assets/style_product.css">
<link rel="stylesheet" href="assets/style.css">
<div class="product-section">
  <h2 class="section-title">Produk Kami</h2>
  <div class="product-grid">
    <?php foreach($products as $product): ?>
    <div class="product-card">
      <img src="assets/images/<?= $product['image'] ?>" alt="<?= $product['name'] ?>" class="product-img">
      <div class="product-info">
        <h3 class="product-name"><?= $product['name'] ?></h3>
        <p class="product-price">Rp <?= number_format($product['price'], 0, ',', '.') ?></p>
        <form action="checkout.php" method="POST">
          <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
          <input type="hidden" name="product_name" value="<?= $product['name'] ?>">
          <input type="hidden" name="price" value="<?= $product['price'] ?>">
          <input type="number" name="quantity" value="1" min="1" class="quantity-input" required>
          <button type="submit" class="btn">Beli</button>
        </form>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php include 'footer.php'; ?>
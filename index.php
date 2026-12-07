<?php
require __DIR__ . '/includes/bootstrap.php';
$title = 'Catalog';
require __DIR__ . '/includes/header.php';
?>
<h2>Shop the catalog</h2>
<?php if (!$databaseError && !$products): ?>
  <p>No products are available.</p>
<?php endif; ?>
<div class="products">
  <?php foreach ($products as $id => $product): ?>
    <article>
      <?php
      $image = $product['image_path'];
      if (preg_match('~^assets/images/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$~D', $image)
          && is_file(__DIR__ . '/' . $image)):
      ?>
        <img src="<?= e($image) ?>" alt="<?= e($product['name']) ?>">
      <?php else: ?>
        <div class="placeholder" aria-hidden="true"><?= [1 => '👜', 2 => '📿', 3 => '🎀'][$id] ?? '🛍️' ?></div>
      <?php endif; ?>
      <h3><?= e($product['name']) ?></h3>
      <p><?= e($product['description']) ?></p>
      <p><strong><?= money(priceInCents($product['unit_price'])) ?></strong></p>
      <form method="post" action="cart.php">
        <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
        <input type="hidden" name="product_id" value="<?= (int) $id ?>">
        <label for="quantity-<?= (int) $id ?>">Quantity</label>
        <input id="quantity-<?= (int) $id ?>" type="number" name="quantity" min="1" max="99" value="1" required>
        <button class="button" name="action" value="add">Add to cart</button>
      </form>
    </article>
  <?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

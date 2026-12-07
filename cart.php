<?php
require __DIR__ . '/includes/bootstrap.php';

if (!$databaseError) {
    $_SESSION['cart'] = array_intersect_key($_SESSION['cart'], $products);
}
$cart = &$_SESSION['cart'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$databaseError) {
    $token = $_POST['token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['token'], $token)) {
        http_response_code(403);
        exit('The form expired. Return to the catalog and try again.');
    }

    $action = $_POST['action'] ?? '';
    $id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 99],
    ]);
    if ($action === 'checkout' && $cart) {
        $cart = [];
        $message = 'Your simulated order is confirmed. No payment was processed.';
    } elseif ($action === 'remove' && isset($cart[$id])) {
        unset($cart[$id]);
        $message = 'Item removed.';
    } elseif (is_int($quantity) && $action === 'update' && isset($cart[$id])) {
        $cart[$id] = $quantity;
        $message = 'Quantity updated.';
    } elseif (is_int($quantity) && $action === 'add' && isset($products[$id])
        && ($cart[$id] ?? 0) + $quantity <= 99) {
        $cart[$id] = ($cart[$id] ?? 0) + $quantity;
        $message = 'Item added to your cart.';
    } else {
        $message = 'The cart could not be changed. Select an available item and use a quantity from 1 to 99.';
    }

    $_SESSION['cart_message'] = $message;
    header('Location: cart.php', true, 303);
    exit;
}

$message = $_SESSION['cart_message'] ?? '';
unset($_SESSION['cart_message']);
$title = 'Cart';
require __DIR__ . '/includes/header.php';
?>
<h2>Your shopping cart</h2>
<?php if ($message !== ''): ?>
  <p role="status"><?= e($message) ?></p>
<?php endif; ?>
<?php if (!$databaseError && !$cart): ?>
  <p>Your cart is empty.</p>
<?php elseif (!$databaseError): ?>
  <?php $subtotal = 0; ?>
  <?php foreach ($cart as $id => $quantity): ?>
    <?php
    $product = $products[$id];
    $unitPrice = priceInCents($product['unit_price']);
    $lineTotal = $unitPrice * $quantity;
    $subtotal += $lineTotal;
    ?>
    <article class="cart-item">
      <h3><?= e($product['name']) ?></h3>
      <p><?= money($unitPrice) ?> each · Line total <?= money($lineTotal) ?></p>
      <form method="post">
        <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
        <input type="hidden" name="product_id" value="<?= (int) $id ?>">
        <label for="quantity-<?= (int) $id ?>">Quantity</label>
        <input id="quantity-<?= (int) $id ?>" type="number" name="quantity" min="1" max="99" value="<?= $quantity ?>" required>
        <button class="button" name="action" value="update">Update</button>
        <button class="button" name="action" value="remove" formnovalidate>Remove</button>
      </form>
    </article>
  <?php endforeach; ?>
  <p><strong>Subtotal <?= money($subtotal) ?></strong></p>
  <form method="post">
    <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
    <button class="button" name="action" value="checkout">Simulate checkout</button>
  </form>
<?php endif; ?>
<p><a href="index.php">Back to catalog</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>

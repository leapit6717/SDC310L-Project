<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | Local Charm Boutique</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<header>
  <h1>Local Charm Boutique</h1>
  <nav aria-label="Store navigation">
    <a href="index.php" <?= $title === 'Catalog' ? 'aria-current="page"' : '' ?>>Catalog</a>
    <a href="cart.php" <?= $title === 'Cart' ? 'aria-current="page"' : '' ?>>Cart</a>
  </nav>
</header>
<main>
<?php if ($databaseError): ?>
  <p role="alert">The product database is unavailable. Check that MySQL is running and the products table has been imported.</p>
<?php endif; ?>

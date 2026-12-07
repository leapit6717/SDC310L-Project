<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/controllers/CartController.php';

(new CartController())->handle();

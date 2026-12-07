<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/controllers/CatalogController.php';

(new CatalogController())->show();

<?php
declare(strict_types=1);

function getProducts(): array
{
    $settings = [
        'dsn' => 'mysql:host=127.0.0.1;dbname=local_charm_boutique;charset=utf8mb4',
        'username' => 'root',
        'password' => '',
    ];
    $localSettings = __DIR__ . '/database.local.php';
    if (is_file($localSettings)) {
        $settings = array_replace($settings, require $localSettings);
    }

    $pdo = new PDO($settings['dsn'], $settings['username'], $settings['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $rows = $pdo->query(
        'SELECT product_id, name, description, unit_price, image_path FROM products ORDER BY product_id'
    );
    return $rows->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
}

<?php
declare(strict_types=1);

require __DIR__ . '/database.php';
session_start();
$_SESSION['cart'] ??= [];
$_SESSION['token'] ??= bin2hex(random_bytes(32));

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function priceInCents(string $price): int
{
    return (int) str_replace('.', '', $price);
}

function money(int $cents): string
{
    return '$' . number_format($cents / 100, 2);
}

try {
    $products = getProducts();
    $databaseError = false;
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(503);
    $products = [];
    $databaseError = true;
}

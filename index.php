<?php
declare(strict_types=1);

require __DIR__ . '/app/calculator.php';

$result = calculateDeliveryQuote($_POST, $_SERVER['REQUEST_METHOD'] ?? 'GET');
$values = $result['values'];
$errors = $result['errors'];
$quote = $result['quote'];

require __DIR__ . '/views/calculator.php';

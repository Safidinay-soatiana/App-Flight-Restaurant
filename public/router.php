<?php

declare(strict_types=1);

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$requestedFile = is_string($requestPath) ? realpath(__DIR__ . $requestPath) : false;
$publicDirectory = realpath(__DIR__);

if (
    $requestedFile !== false
    && $publicDirectory !== false
    && strpos($requestedFile, $publicDirectory . DIRECTORY_SEPARATOR) === 0
    && is_file($requestedFile)
) {
    return false;
}

require __DIR__ . '/index.php';

<?php
// Simple script to print and log admin-related environment values.
// Usage: php scripts/check-admin-env.php

require __DIR__ . '/../vendor/autoload.php';

// Try to load .env if vlucas/phpdotenv is available and .env exists
if (file_exists(__DIR__ . '/../.env') && class_exists(\Dotenv\Dotenv::class)) {
    try {
        \Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->safeLoad();
    } catch (Throwable $e) {
        // ignore
    }
}

$keys = [
    'APP_ENV',
    'APP_DEBUG',
    'FILAMENT_ADMIN_PATH',
    'ADMIN_ALLOWED_IPS',
    'ADMIN_ACCESS_TOKEN',
    'TRUSTED_PROXIES',
    'TRUSTED_PROXY_HEADERS',
];

$out = [];
foreach ($keys as $k) {
    $v = getenv($k);
    if ($v === false) $v = '(not set)';
    $out[] = sprintf("%s=%s", $k, $v);
}

$msg = "[" . date('Y-m-d H:i:s') . "] Admin env check:\n" . implode("\n", $out) . "\n";

// print to stdout
echo $msg;

// append to storage log if writable
$logDir = __DIR__ . '/../storage/logs';
if (is_dir($logDir) && is_writable($logDir)) {
    file_put_contents($logDir . '/admin-env-check.log', $msg . "\n", FILE_APPEND | LOCK_EX);
}

// exit code: 0
exit(0);

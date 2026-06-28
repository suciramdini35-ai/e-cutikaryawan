<?php
require_once __DIR__ . '/config.php';

$checks = [];
$checks[] = ['name' => 'PHP version', 'status' => PHP_VERSION >= '8.0' ? 'OK' : 'Need PHP 8+'];
$checks[] = ['name' => 'PDO MySQL', 'status' => extension_loaded('pdo_mysql') ? 'OK' : 'Missing pdo_mysql'];
$checks[] = ['name' => 'Config file', 'status' => file_exists(__DIR__ . '/config.php') ? 'OK' : 'Missing'];
$checks[] = ['name' => 'DB file', 'status' => file_exists(__DIR__ . '/db.php') ? 'OK' : 'Missing'];

foreach ($checks as $check) {
    echo $check['name'] . ': ' . $check['status'] . PHP_EOL;
}

<?php

// One-time provisioning of a separate database on the existing MySQL service.
// Admin credentials are removed from the service variables after bootstrap.
if (getenv('BOOTSTRAP_DB') !== 'true') {
    exit(0);
}
$host = getenv('DB_HOST');
$port = getenv('DB_PORT') ?: '3306';
$pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", getenv('BOOTSTRAP_DB_USERNAME'), getenv('BOOTSTRAP_DB_PASSWORD'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec('CREATE DATABASE IF NOT EXISTS `challenge1b_ncd` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$password = $pdo->quote(getenv('DB_PASSWORD'));
$pdo->exec("CREATE USER IF NOT EXISTS 'challenge1b_app'@'%' IDENTIFIED BY {$password}");
$pdo->exec("GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, DROP, INDEX, REFERENCES ON `challenge1b_ncd`.* TO 'challenge1b_app'@'%'");
fwrite(STDOUT, "Challenge 1b database initialized.\n");

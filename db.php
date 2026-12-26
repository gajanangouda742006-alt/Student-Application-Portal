
<?php

$host = getenv("DB_HOST");
$port = getenv("DB_PORT") ?: "4000";
$dbname = getenv("DB_NAME");
$username = getenv("DB_USER");
$password = getenv("DB_PASSWORD");

$caFile = __DIR__ . "/certs/ca.pem";

if (!$host || !$dbname || !$username || !$password) {
    throw new RuntimeException("Database environment variables are missing.");
}

if (!is_file($caFile)) {
    throw new RuntimeException("TiDB CA certificate not found.");
}

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::MYSQL_ATTR_SSL_CA => $caFile,
    PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => true
];

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

$pdo = new PDO($dsn, $username, $password, $options);

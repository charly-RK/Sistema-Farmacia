<?php
/**
 * Database Connection Configuration
 * Supports environment variables with safe localhost defaults.
 */

$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0) {
            continue;
        }
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value, " \t\n\r\0\x0B\"'");
            if (!getenv($key)) {
                putenv("{$key}={$value}");
                $_ENV[$key] = $value;
            }
        }
    }
}

$servername   = getenv('DB_HOST') ?: 'localhost';
$username     = getenv('DB_USER') ?: 'root';
$password     = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$databasename = getenv('DB_NAME') ?: 'farmacia';
$dbport       = getenv('DB_PORT') ? (int)getenv('DB_PORT') : 3306;

$conn = mysqli_connect($servername, $username, $password, $databasename, $dbport);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

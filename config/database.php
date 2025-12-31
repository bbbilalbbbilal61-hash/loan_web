<?php
/**
 * Database Configuration
 * Supports both MySQL (InfinityFree) and PostgreSQL (Supabase)
 * Reads settings from .env
 */

// Load .env file
if (!function_exists('loadEnv')) {
    function loadEnv($path)
    {
        if (!file_exists($path)) {
            die('.env file not found');
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || strpos($line, '#') === 0) continue;

            $parts = explode('=', $line, 2);
            if (count($parts) !== 2) continue;

            [$name, $value] = $parts;
            $name = trim($name);
            $value = trim($value);

            if (!array_key_exists($name, $_ENV)) {
                putenv("$name=$value");
                $_ENV[$name] = $value;
                $_SERVER[$name] = $value;
            }
        }
    }
}

// Load environment variables
loadEnv(__DIR__ . '/../.env');

// Determine DB type
$type = strtolower(getenv('DB_TYPE') ?: 'mysql');

// Select credentials based on type
if ($type === 'mysql') {
    $host = getenv('DB_HOST') ?: 'localhost';
    $port = getenv('DB_PORT') ?: 3306;
    $db   = getenv('DB_NAME') ?: 'mydb';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: '';
    $charset = getenv('DB_CHARSET') ?: 'utf8mb4';
    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
} elseif ($type === 'pgsql') {
    $host = getenv('DB_HOST') ?: 'localhost';
    $port = getenv('DB_PORT') ?: 5432;
    $db   = getenv('DB_NAME') ?: 'postgres';
    $user = getenv('DB_USER') ?: 'postgres';
    $pass = getenv('DB_PASS') ?: '';
    $dsn = "pgsql:host=$host;port=$port;dbname=$db";
    $charset = ''; // PostgreSQL DSN me charset optional
} else {
    die("Unsupported DB_TYPE: $type");
}

// PDO options
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
    PDO::ATTR_EMULATE_PREPARES => false,
];

// Create PDO instance
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // echo "Database connected successfully using $type!";
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Return config array
return [
    'type' => $type,
    'host' => $host,
    'port' => $port,
    'name' => $db,
    'user' => $user,
    'pass' => $pass,
    'charset' => $charset,
    'dsn' => $dsn,
    'options' => $options,
    'pdo' => $pdo
];

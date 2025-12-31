<?php
/**
 * Database Test Script
 * Supports MySQL and PostgreSQL based on .env settings
 */

// Load environment variables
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

// Load .env
loadEnv(__DIR__ . '/.env');

// Fetch DB credentials
$type = strtolower(getenv('DB_TYPE') ?: 'mysql');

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
} else {
    die("Unsupported DB_TYPE: $type");
}

// PDO options
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
    PDO::ATTR_EMULATE_PREPARES => false,
];

// Test connection
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo "<h2>✅ Database connection successful!</h2>";
    
    // Test a simple query
    $stmt = $pdo->query($type === 'mysql' ? "SHOW TABLES" : "SELECT tablename FROM pg_tables WHERE schemaname='public'");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if ($tables) {
        echo "<strong>Tables in database:</strong><br>";
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
    } else {
        echo "No tables found in the database.";
    }

} catch (PDOException $e) {
    die("<h2>❌ Database connection failed:</h2> " . $e->getMessage());
}

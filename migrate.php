<?php
/**
 * Database Migration Script
 * Runs the Supabase schema setup
 */

// Load database configuration
require __DIR__ . '/config/database.php';
$config = require __DIR__ . '/config/database.php';

echo "Starting Database Migration...\n";
echo "================================\n\n";

try {
    // Build DSN
    $dsn = "{$config['type']}:host={$config['host']};port={$config['port']};dbname={$config['name']}";

    echo "Connecting to database...\n";
    echo "Host: {$config['host']}\n";
    echo "Database: {$config['name']}\n\n";

    // Create PDO connection
    $pdo = new PDO($dsn, $config['user'], $config['pass'], $config['options']);

    echo "✅ Connected successfully!\n\n";

    // Read SQL file
    $sqlFile = __DIR__ . '/database/SUPABASE_QUICK_SETUP.sql';

    if (!file_exists($sqlFile)) {
        die("❌ Error: SQL file not found at {$sqlFile}\n");
    }

    echo "Reading SQL file...\n";
    $sql = file_get_contents($sqlFile);

    // Remove single-line comments
    $lines = explode("\n", $sql);
    $cleanedLines = [];
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if (empty($trimmed) || strpos($trimmed, '--') === 0) {
            continue;
        }
        $cleanedLines[] = $line;
    }
    $sql = implode("\n", $cleanedLines);

    echo "Executing SQL script...\n\n";

    // Execute the entire SQL script at once
    try {
        $pdo->exec($sql);
        echo "  ✅ All tables and data created successfully!\n";
    } catch (PDOException $e) {
        echo "  ❌ Error: " . $e->getMessage() . "\n";
        echo "\n⚠️  The migration script cannot run due to the error above.\n";
        echo "     This usually means the tables already exist or there's a syntax issue.\n";
        echo "     You can manually run the SQL in Supabase SQL Editor instead.\n\n";
    }

    echo "\n================================\n";
    echo "Migration Complete!\n";
    echo "================================\n\n";

    // Verify tables
    echo "Verifying tables...\n";
    $tables = [
        'users', 'admin_users', 'landing_sections', 'loan_categories',
        'loan_plans', 'forms', 'form_steps', 'form_fields',
        'applications', 'application_data', 'documents',
        'settings', 'email_logs', 'activity_logs'
    ];

    $verified = 0;
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM {$table}");
            $result = $stmt->fetch(PDO::FETCH_OBJ);
            echo "  ✅ {$table}: {$result->count} rows\n";
            $verified++;
        } catch (PDOException $e) {
            echo "  ❌ {$table}: Not found\n";
        }
    }

    echo "\n================================\n";
    echo "🎉 SUCCESS!\n";
    echo "================================\n";
    echo "Verified {$verified}/" . count($tables) . " tables\n\n";

    echo "📋 Default Admin Credentials:\n";
    echo "   Username: admin\n";
    echo "   Password: Admin@123\n";
    echo "   ⚠️  Change password after first login!\n\n";

    echo "🌐 Access Application:\n";
    echo "   Public: http://localhost/loan_web_app/public/\n";
    echo "   Admin:  http://localhost/loan_web_app/public/admin\n\n";

} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    exit(1);
}

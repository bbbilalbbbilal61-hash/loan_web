<?php
/**
 * Check if payment tables exist in database
 */

require_once __DIR__ . '/../core/Database.php';

echo "=== Database Tables Check ===\n\n";

$db = Database::getInstance();

// Check for payments table
echo "1. Checking 'payments' table...\n";
try {
    $check = $db->fetchOne("SELECT COUNT(*) as cnt FROM information_schema.tables WHERE table_name = 'payments'");
    if ($check && $check->cnt > 0) {
        echo "   ✓ payments table EXISTS\n";

        $count = $db->fetchOne("SELECT COUNT(*) as cnt FROM payments");
        echo "   Records: " . $count->cnt . "\n";
    } else {
        echo "   ✗ payments table DOES NOT EXIST\n";
    }
} catch (Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n";
}

echo "\n2. Checking 'payment_settings' table...\n";
try {
    $check = $db->fetchOne("SELECT COUNT(*) as cnt FROM information_schema.tables WHERE table_name = 'payment_settings'");
    if ($check && $check->cnt > 0) {
        echo "   ✓ payment_settings table EXISTS\n";

        $settings = $db->fetchAll("SELECT setting_key, setting_value FROM payment_settings");
        echo "   Records: " . count($settings) . "\n";
        foreach ($settings as $s) {
            $val = strlen($s->setting_value) > 30 ? substr($s->setting_value, 0, 30) . '...' : $s->setting_value;
            echo "   - {$s->setting_key} = {$val}\n";
        }
    } else {
        echo "   ✗ payment_settings table DOES NOT EXIST\n";
    }
} catch (Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n";
}

echo "\n3. Checking 'payment_logs' table...\n";
try {
    $check = $db->fetchOne("SELECT COUNT(*) as cnt FROM information_schema.tables WHERE table_name = 'payment_logs'");
    if ($check && $check->cnt > 0) {
        echo "   ✓ payment_logs table EXISTS\n";

        $count = $db->fetchOne("SELECT COUNT(*) as cnt FROM payment_logs");
        echo "   Records: " . $count->cnt . "\n";
    } else {
        echo "   ✗ payment_logs table DOES NOT EXIST\n";
    }
} catch (Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n";
}

echo "\n=== Check Complete ===\n";

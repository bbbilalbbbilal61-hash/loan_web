<?php
/**
 * Update logo URL in database
 */

require __DIR__ . '/core/Database.php';

echo "Updating logo URL in database...\n";

try {
    $db = Database::getInstance();

    // Update logo URL to use PNG (or fallback to SVG if PNG not available)
    $sql = "UPDATE settings SET setting_value = '/public/assets/images/logo.png' WHERE setting_key = 'logo_url'";
    Database::query($sql);

    echo "✅ Logo URL updated successfully!\n";
    echo "   New logo: /public/assets/images/logo.png\n";
    echo "   Fallback: /public/assets/images/logo.svg\n\n";

    // Verify update
    $logo = Database::fetchOne("SELECT setting_value FROM settings WHERE setting_key = 'logo_url'");
    echo "Verified logo URL: " . ($logo->setting_value ?? 'Not found') . "\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

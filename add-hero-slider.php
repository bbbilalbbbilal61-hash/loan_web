<?php
/**
 * Add Hero Slider Table
 */

require __DIR__ . '/core/Database.php';

echo "Adding Hero Slider Table...\n";
echo "================================\n\n";

try {
    $db = Database::getInstance();

    // Create hero_images table
    $sql = "
    CREATE TABLE IF NOT EXISTS hero_images (
        id BIGSERIAL PRIMARY KEY,
        title_en VARCHAR(255) DEFAULT NULL,
        title_ur VARCHAR(255) DEFAULT NULL,
        subtitle_en TEXT DEFAULT NULL,
        subtitle_ur TEXT DEFAULT NULL,
        image_path VARCHAR(500) NOT NULL,
        button_text_en VARCHAR(100) DEFAULT NULL,
        button_text_ur VARCHAR(100) DEFAULT NULL,
        button_link VARCHAR(500) DEFAULT NULL,
        display_order INT DEFAULT 0,
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
    ";

    Database::query($sql);
    echo "✅ Hero images table created!\n\n";

    // Add trigger for updated_at
    $triggerSql = "
    CREATE TRIGGER update_hero_images_updated_at
    BEFORE UPDATE ON hero_images
    FOR EACH ROW
    EXECUTE FUNCTION update_updated_at_column();
    ";

    try {
        Database::query($triggerSql);
        echo "✅ Trigger added!\n\n";
    } catch (Exception $e) {
        echo "ℹ️  Trigger already exists or not needed\n\n";
    }

    // Insert sample hero images
    $sampleImages = [
        [
            'title_en' => 'Welcome to S.P Foundation',
            'title_ur' => 'ایس پی فاؤنڈیشن میں خوش آمدید',
            'subtitle_en' => 'Empowering businesses through accessible loan solutions',
            'subtitle_ur' => 'قابل رسائی قرض کے حل کے ذریعے کاروباروں کو بااختیار بنانا',
            'image_path' => '/assets/images/hero/slide1.jpg',
            'button_text_en' => 'Apply Now',
            'button_text_ur' => 'ابھی درخواست دیں',
            'button_link' => '/register',
            'display_order' => 1
        ],
        [
            'title_en' => 'Quick & Easy Loan Process',
            'title_ur' => 'تیز اور آسان قرض کا عمل',
            'subtitle_en' => 'Get approved in minutes with our streamlined application process',
            'subtitle_ur' => 'ہمارے آسان درخواست کے عمل کے ساتھ منٹوں میں منظوری حاصل کریں',
            'image_path' => '/assets/images/hero/slide2.jpg',
            'button_text_en' => 'Learn More',
            'button_text_ur' => 'مزید جانیں',
            'button_link' => '/#about',
            'display_order' => 2
        ],
        [
            'title_en' => 'Business Growth Solutions',
            'title_ur' => 'کاروباری ترقی کے حل',
            'subtitle_en' => 'Flexible loan plans designed for your business needs',
            'subtitle_ur' => 'آپ کی کاروباری ضروریات کے لیے لچکدار قرض کے منصوبے',
            'image_path' => '/assets/images/hero/slide3.jpg',
            'button_text_en' => 'View Plans',
            'button_text_ur' => 'منصوبے دیکھیں',
            'button_link' => '/loan/categories',
            'display_order' => 3
        ]
    ];

    foreach ($sampleImages as $image) {
        $checkSql = "SELECT COUNT(*) as count FROM hero_images WHERE display_order = ?";
        $result = Database::fetchOne($checkSql, [$image['display_order']]);

        if ($result->count == 0) {
            Database::insert('hero_images', $image);
            echo "✅ Added: " . $image['title_en'] . "\n";
        }
    }

    echo "\n================================\n";
    echo "🎉 Hero Slider Setup Complete!\n";
    echo "================================\n\n";

    // Verify
    $count = Database::fetchOne("SELECT COUNT(*) as count FROM hero_images");
    echo "Total hero images: " . $count->count . "\n\n";

    echo "📝 Next Steps:\n";
    echo "1. Create hero image directory: public/assets/images/hero/\n";
    echo "2. Upload your hero images (1920x600px recommended)\n";
    echo "3. Images will auto-slide every 5 seconds\n\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

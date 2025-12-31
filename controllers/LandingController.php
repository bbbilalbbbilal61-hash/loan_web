<?php
/**
 * Landing Controller
 * Public landing page
 */

class LandingController {
    /**
     * Display landing page
     */
    public function index() {
        // Fetch hero slider images
        $heroImages = Database::fetchAll(
            "SELECT * FROM hero_images WHERE is_active = :active ORDER BY display_order ASC",
            [':active' => true]
        );

        // Fetch landing page sections
        $sections = Database::fetchAll(
            "SELECT * FROM landing_sections WHERE is_active = :active ORDER BY display_order ASC",
            [':active' => true]
        );

        // Fetch active loan categories
        $categories = Database::fetchAll(
            "SELECT * FROM loan_categories WHERE is_active = :active ORDER BY display_order ASC",
            [':active' => true]
        );

        // Fetch active loan plans
        $plans = Database::fetchAll(
            "SELECT lp.*, lc.name_en as category_name_en, lc.name_ur as category_name_ur
             FROM loan_plans lp
             JOIN loan_categories lc ON lp.category_id = lc.id
             WHERE lp.is_active = :active AND lc.is_active = :active
             ORDER BY lc.display_order, lp.id",
            [':active' => true]
        );

        // Start output buffering for content
        ob_start();
        include __DIR__ . '/../views/public/landing.php';
        $content = ob_get_clean();

        // Set page title
        $title = lang() === 'en'
            ? 'S.P Foundation - Empowering Businesses Through Loans'
            : 'ایس پی فاؤنڈیشن - قرضوں کے ذریعے کاروبار کو بااختیار بنانا';

        // Render layout
        include __DIR__ . '/../views/layouts/public.php';
    }
}

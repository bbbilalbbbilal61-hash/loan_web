<?php
/**
 * Admin Dashboard Controller
 */

class DashboardController {
    public function __construct() {
        // Require admin authentication
        requireAdmin();
    }

    /**
     * Display admin dashboard
     */
    public function index() {
        // Get statistics
        $stats = $this->getStatistics();

        // Get recent applications
        $recentApplications = Database::fetchAll(
            "SELECT a.*, u.cnic, u.email,
                    lc.name_en as category_name_en, lc.name_ur as category_name_ur,
                    lp.plan_name_en, lp.plan_name_ur
             FROM applications a
             JOIN users u ON a.user_id = u.id
             JOIN loan_categories lc ON a.category_id = lc.id
             JOIN loan_plans lp ON a.plan_id = lp.id
             ORDER BY a.created_at DESC
             LIMIT 10"
        );

        ob_start();
        include __DIR__ . '/../../views/admin/dashboard/index.php';
        $content = ob_get_clean();

        $title = 'Dashboard - Admin Panel';
        $pageTitle = 'Dashboard';
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    /**
     * Get dashboard statistics
     */
    private function getStatistics() {
        $stats = [];

        // Total users
        $result = Database::fetchOne("SELECT COUNT(*) as count FROM users");
        $stats['total_users'] = $result->count ?? 0;

        // Total applications
        $result = Database::fetchOne("SELECT COUNT(*) as count FROM applications");
        $stats['total_applications'] = $result->count ?? 0;

        // Pending applications
        $result = Database::fetchOne(
            "SELECT COUNT(*) as count FROM applications WHERE status = :status",
            [':status' => 'pending']
        );
        $stats['pending_applications'] = $result->count ?? 0;

        // Approved applications
        $result = Database::fetchOne(
            "SELECT COUNT(*) as count FROM applications WHERE status = :status",
            [':status' => 'approved']
        );
        $stats['approved_applications'] = $result->count ?? 0;

        // Rejected applications
        $result = Database::fetchOne(
            "SELECT COUNT(*) as count FROM applications WHERE status = :status",
            [':status' => 'rejected']
        );
        $stats['rejected_applications'] = $result->count ?? 0;

        // Total categories
        $result = Database::fetchOne("SELECT COUNT(*) as count FROM loan_categories");
        $stats['total_categories'] = $result->count ?? 0;

        // Total plans
        $result = Database::fetchOne("SELECT COUNT(*) as count FROM loan_plans");
        $stats['total_plans'] = $result->count ?? 0;

        // Total forms
        $result = Database::fetchOne("SELECT COUNT(*) as count FROM forms");
        $stats['total_forms'] = $result->count ?? 0;

        return $stats;
    }
}

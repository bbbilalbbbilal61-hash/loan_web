<?php
/**
 * Admin Payments Controller
 * Manage all payment transactions
 */

require_once __DIR__ . '/../../models/Payment.php';
require_once __DIR__ . '/../../models/PaymentSettings.php';
require_once __DIR__ . '/../../core/Database.php';

class PaymentsController
{
    private $payment;
    private $paymentSettings;
    private $db;

    public function __construct()
    {
        requireAdmin();
        $this->payment = new Payment();
        $this->paymentSettings = new PaymentSettings();
        $this->db = Database::getInstance();
    }

    /**
     * List all payments
     * Route: GET /admin/payments
     */
    public function index()
    {
        $page = (int) ($_GET['page'] ?? 1);
        $perPage = 20;
        $status = $_GET['status'] ?? '';
        $search = $_GET['search'] ?? '';

        // Build query conditions
        $where = [];
        $params = [];

        if (!empty($status)) {
            $where[] = "status = ?";
            $params[] = $status;
        }

        if (!empty($search)) {
            $where[] = "(order_id ILIKE ? OR transaction_id ILIKE ? OR customer_name ILIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

        // Get total count
        $countSql = "SELECT COUNT(*) as count FROM payments {$whereClause}";
        $total = $this->db->fetchOne($countSql, $params)->count;

        // Get payments with pagination
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT * FROM payments {$whereClause} ORDER BY created_at DESC LIMIT {$perPage} OFFSET {$offset}";
        $payments = $this->db->fetchAll($sql, $params);

        // Get statistics
        $stats = $this->payment->getStatistics();

        $title = 'Payments - Admin Panel';
        $pageTitle = 'Payment Management';

        ob_start();
        include __DIR__ . '/../../views/admin/payments/index.php';
        $content = ob_get_clean();

        include __DIR__ . '/../../views/layouts/admin.php';
    }

    /**
     * View payment details
     * Route: GET /admin/payments/view/{id}
     */
    public function view($id = null)
    {
        $payment = $this->payment->findById($id);

        if (!$payment) {
            Session::flash('error', 'Payment not found');
            redirect(baseUrl('admin/payments'));
        }

        // Get related application if exists
        $application = null;
        if ($payment['application_id']) {
            $appModel = new Application();
            $application = $appModel->findById($payment['application_id']);
        }

        // Get related user
        $user = null;
        if ($payment['user_id']) {
            $userModel = new User();
            $user = $userModel->findById($payment['user_id']);
        }

        // Get payment logs
        $logs = $this->db->fetchAll(
            "SELECT * FROM payment_logs WHERE payment_id = ? ORDER BY created_at DESC",
            [$id]
        );

        $title = 'Payment Details - Admin Panel';
        $pageTitle = 'Payment #' . $payment['order_id'];

        ob_start();
        include __DIR__ . '/../../views/admin/payments/view.php';
        $content = ob_get_clean();

        include __DIR__ . '/../../views/layouts/admin.php';
    }

    /**
     * Update payment status
     * Route: POST /admin/payments/status/{id}
     */
    public function updateStatus($id = null)
    {
        if (!Session::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid token');
            redirect(baseUrl('admin/payments/view/' . $id));
        }

        $payment = $this->payment->findById($id);

        if (!$payment) {
            Session::flash('error', 'Payment not found');
            redirect(baseUrl('admin/payments'));
        }

        $newStatus = $_POST['status'] ?? '';
        $adminRemarks = $_POST['admin_remarks'] ?? '';

        $validStatuses = ['pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded'];

        if (!in_array($newStatus, $validStatuses)) {
            Session::flash('error', 'Invalid status');
            redirect(baseUrl('admin/payments/view/' . $id));
        }

        $result = $this->payment->updateStatus($id, $newStatus, [
            'admin_remarks' => $adminRemarks,
            'gateway_response' => array_merge(
                json_decode($payment['gateway_response'] ?? '{}', true) ?? [],
                ['status_updated_by_admin' => date('Y-m-d H:i:s'), 'new_status' => $newStatus]
            )
        ]);

        if ($result) {
            Session::flash('success', 'Payment status updated successfully');
        } else {
            Session::flash('error', 'Failed to update payment status');
        }

        redirect(baseUrl('admin/payments/view/' . $id));
    }

    /**
     * Export payments to CSV
     * Route: GET /admin/payments/export
     */
    public function export()
    {
        if (!isAdmin()) {
            redirect(baseUrl('admin/dashboard'));
        }

        $status = $_GET['status'] ?? '';
        $dateFrom = $_GET['date_from'] ?? '';
        $dateTo = $_GET['date_to'] ?? '';

        // Build query
        $where = [];
        $params = [];

        if (!empty($status)) {
            $where[] = "status = ?";
            $params[] = $status;
        }

        if (!empty($dateFrom)) {
            $where[] = "created_at >= ?";
            $params[] = $dateFrom . ' 00:00:00';
        }

        if (!empty($dateTo)) {
            $where[] = "created_at <= ?";
            $params[] = $dateTo . ' 23:59:59';
        }

        $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

        $payments = $this->db->fetchAll(
            "SELECT * FROM payments {$whereClause} ORDER BY created_at DESC",
            $params
        );

        // Generate CSV
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="payments_export_' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');

        // CSV Header
        fputcsv($output, [
            'Order ID',
            'Transaction ID',
            'User ID',
            'Application ID',
            'Amount',
            'Currency',
            'Payment Method',
            'Status',
            'Type',
            'Customer Name',
            'Customer Email',
            'Customer Phone',
            'Created At',
            'Updated At'
        ]);

        // CSV Data
        foreach ($payments as $p) {
            fputcsv($output, [
                $p['order_id'],
                $p['transaction_id'] ?? '',
                $p['user_id'] ?? '',
                $p['application_id'] ?? '',
                $p['amount'],
                $p['currency'],
                $p['payment_method'],
                $p['status'],
                $p['type'],
                $p['customer_name'],
                $p['customer_email'],
                $p['customer_phone'],
                $p['created_at'],
                $p['updated_at']
            ]);
        }

        fclose($output);
        exit;
    }

    /**
     * Payment statistics dashboard
     * Route: GET /admin/payments/stats
     */
    public function stats()
    {
        if (!isAdmin()) {
            redirect(baseUrl('admin/dashboard'));
        }

        $stats = $this->payment->getStatistics();

        $title = 'Payment Statistics - Admin Panel';
        $pageTitle = 'Payment Statistics';

        ob_start();
        include __DIR__ . '/../../views/admin/payments/stats.php';
        $content = ob_get_clean();

        include __DIR__ . '/../../views/layouts/admin.php';
    }

    /**
     * Delete a payment record
     * Route: POST /admin/payments/delete/{id}
     */
    public function delete($id = null)
    {
        if (!isSuperAdmin()) {
            Session::flash('error', 'Only super admin can delete payments');
            redirect(baseUrl('admin/payments'));
        }

        if (!Session::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid token');
            redirect(baseUrl('admin/payments'));
        }

        $payment = $this->payment->findById($id);

        if (!$payment) {
            Session::flash('error', 'Payment not found');
            redirect(baseUrl('admin/payments'));
        }

        // Only allow deleting failed or cancelled payments
        if (!in_array($payment['status'], ['failed', 'cancelled'])) {
            Session::flash('error', 'Only failed or cancelled payments can be deleted');
            redirect(baseUrl('admin/payments'));
        }

        $result = $this->payment->delete($id);

        if ($result) {
            Session::flash('success', 'Payment deleted successfully');
        } else {
            Session::flash('error', 'Failed to delete payment');
        }

        redirect(baseUrl('admin/payments'));
    }
}

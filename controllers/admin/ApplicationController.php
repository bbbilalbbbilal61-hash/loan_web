<?php
/**
 * Admin Application Controller
 * Manages loan applications in admin panel
 */

require_once __DIR__ . '/../../models/Application.php';
require_once __DIR__ . '/../../models/ApplicationData.php';
require_once __DIR__ . '/../../models/Document.php';

class ApplicationController {
    public function __construct() {
        requireAdmin();
    }

    public function index() {
        $page = $_GET['page'] ?? 1;
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $applications = Application::getAll($limit, $offset);
        $totalApplications = Application::count();
        $totalPages = ceil($totalApplications / $limit);

        ob_start();
        include __DIR__ . '/../../views/admin/applications/index.php';
        $content = ob_get_clean();

        $title = 'Applications - Admin Panel';
        $pageTitle = 'Loan Applications';
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    public function view($id) {
        $application = Application::findById($id);

        if (!$application) {
            Session::flash('error', 'Application not found');
            redirect(baseUrl('admin/applications'));
        }

        $applicationData = ApplicationData::getByApplication($id);
        $documents = Document::getByApplication($id);

        ob_start();
        include __DIR__ . '/../../views/admin/applications/view.php';
        $content = ob_get_clean();

        $title = 'View Application - Admin Panel';
        $pageTitle = 'Application #' . $application->application_number;
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    public function updateStatus($id) {
        if (!Session::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid token');
            redirect(baseUrl('admin/applications'));
        }

        $status = $_POST['status'] ?? '';
        $remarks = $_POST['admin_remarks'] ?? null;

        $validStatuses = ['pending', 'under_review', 'approved', 'rejected'];

        if (!in_array($status, $validStatuses)) {
            Session::flash('error', 'Invalid status');
            redirect(baseUrl('admin/applications/view/' . $id));
        }

        try {
            Application::updateStatus($id, $status, adminId(), $remarks);
            Session::flash('success', 'Status updated successfully');
        } catch (Exception $e) {
            Session::flash('error', 'Failed to update status');
        }

        redirect(baseUrl('admin/applications/view/' . $id));
    }

    public function exportPDF($id) {
        // PDF export implementation
        Session::flash('info', 'PDF export feature coming soon');
        redirect(baseUrl('admin/applications/view/' . $id));
    }
}

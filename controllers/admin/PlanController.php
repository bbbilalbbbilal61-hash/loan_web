<?php
/**
 * Plan Controller
 * Manages loan plans
 */

require_once __DIR__ . '/../../models/LoanPlan.php';
require_once __DIR__ . '/../../models/LoanCategory.php';

class PlanController {
    public function __construct() {
        requireAdmin();
    }

    public function index() {
        $plans = LoanPlan::getAll();

        ob_start();
        include __DIR__ . '/../../views/admin/plans/index.php';
        $content = ob_get_clean();

        $title = 'Loan Plans - Admin Panel';
        $pageTitle = 'Loan Plans';
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    public function create() {
        $categories = LoanCategory::getAll(true);

        ob_start();
        include __DIR__ . '/../../views/admin/plans/create.php';
        $content = ob_get_clean();

        $title = 'Create Plan - Admin Panel';
        $pageTitle = 'Create Loan Plan';
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    public function store() {
        if (!Session::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            redirect(baseUrl('admin/plans'));
        }

        $validator = new Validator($_POST);
        $validator->required('category_id')->required('plan_name_en')->required('plan_name_ur')
                  ->required('min_amount')->required('max_amount')->required('duration_months');

        if ($validator->fails()) {
            Session::flash('error', 'Please fill all required fields');
            flashInput($_POST);
            redirect(baseUrl('admin/plans/create'));
        }

        try {
            LoanPlan::create([
                'category_id' => $_POST['category_id'],
                'plan_name_en' => $_POST['plan_name_en'],
                'plan_name_ur' => $_POST['plan_name_ur'],
                'min_amount' => $_POST['min_amount'],
                'max_amount' => $_POST['max_amount'],
                'duration_months' => $_POST['duration_months'],
                'eligibility_en' => $_POST['eligibility_en'] ?? null,
                'eligibility_ur' => $_POST['eligibility_ur'] ?? null,
                'is_active' => true
            ]);

            Session::flash('success', 'Plan created successfully');
            redirect(baseUrl('admin/plans'));
        } catch (Exception $e) {
            Session::flash('error', 'Failed to create plan');
            redirect(baseUrl('admin/plans/create'));
        }
    }

    public function edit($id) {
        $plan = LoanPlan::findById($id);
        $categories = LoanCategory::getAll(true);

        if (!$plan) {
            Session::flash('error', 'Plan not found');
            redirect(baseUrl('admin/plans'));
        }

        ob_start();
        include __DIR__ . '/../../views/admin/plans/edit.php';
        $content = ob_get_clean();

        $title = 'Edit Plan - Admin Panel';
        $pageTitle = 'Edit Loan Plan';
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    public function update($id) {
        if (!Session::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            redirect(baseUrl('admin/plans'));
        }

        try {
            LoanPlan::update($id, [
                'category_id' => $_POST['category_id'],
                'plan_name_en' => $_POST['plan_name_en'],
                'plan_name_ur' => $_POST['plan_name_ur'],
                'min_amount' => $_POST['min_amount'],
                'max_amount' => $_POST['max_amount'],
                'duration_months' => $_POST['duration_months'],
                'eligibility_en' => $_POST['eligibility_en'] ?? null,
                'eligibility_ur' => $_POST['eligibility_ur'] ?? null,
                'is_active' => isset($_POST['is_active']) ? true : false
            ]);

            Session::flash('success', 'Plan updated successfully');
            redirect(baseUrl('admin/plans'));
        } catch (Exception $e) {
            Session::flash('error', 'Failed to update plan');
            redirect(baseUrl('admin/plans/edit/' . $id));
        }
    }

    public function delete($id) {
        try {
            LoanPlan::delete($id);
            Session::flash('success', 'Plan deleted successfully');
        } catch (Exception $e) {
            Session::flash('error', 'Failed to delete plan');
        }

        redirect(baseUrl('admin/plans'));
    }
}

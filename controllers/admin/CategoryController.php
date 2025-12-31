<?php
/**
 * Category Controller
 * Manages loan categories
 */

require_once __DIR__ . '/../../models/LoanCategory.php';

class CategoryController {
    public function __construct() {
        requireAdmin();
    }

    public function index() {
        $categories = LoanCategory::getAll();

        ob_start();
        include __DIR__ . '/../../views/admin/categories/index.php';
        $content = ob_get_clean();

        $title = 'Loan Categories - Admin Panel';
        $pageTitle = 'Loan Categories';
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    public function create() {
        ob_start();
        include __DIR__ . '/../../views/admin/categories/create.php';
        $content = ob_get_clean();

        $title = 'Create Category - Admin Panel';
        $pageTitle = 'Create Loan Category';
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    public function store() {
        if (!Session::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            redirect(baseUrl('admin/categories'));
        }

        $validator = new Validator($_POST);
        $validator->required('name_en')->required('name_ur');

        if ($validator->fails()) {
            Session::flash('error', 'Please fill all required fields');
            flashInput($_POST);
            redirect(baseUrl('admin/categories/create'));
        }

        try {
            LoanCategory::create([
                'name_en' => $_POST['name_en'],
                'name_ur' => $_POST['name_ur'],
                'description_en' => $_POST['description_en'] ?? null,
                'description_ur' => $_POST['description_ur'] ?? null,
                'icon_url' => $_POST['icon_url'] ?? null,
                'is_active' => true,
                'display_order' => LoanCategory::count() + 1
            ]);

            Session::flash('success', 'Category created successfully');
            redirect(baseUrl('admin/categories'));
        } catch (Exception $e) {
            Session::flash('error', 'Failed to create category');
            redirect(baseUrl('admin/categories/create'));
        }
    }

    public function edit($id) {
        $category = LoanCategory::findById($id);

        if (!$category) {
            Session::flash('error', 'Category not found');
            redirect(baseUrl('admin/categories'));
        }

        ob_start();
        include __DIR__ . '/../../views/admin/categories/edit.php';
        $content = ob_get_clean();

        $title = 'Edit Category - Admin Panel';
        $pageTitle = 'Edit Category';
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    public function update($id) {
        if (!Session::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            redirect(baseUrl('admin/categories'));
        }

        try {
            LoanCategory::update($id, [
                'name_en' => $_POST['name_en'],
                'name_ur' => $_POST['name_ur'],
                'description_en' => $_POST['description_en'] ?? null,
                'description_ur' => $_POST['description_ur'] ?? null,
                'icon_url' => $_POST['icon_url'] ?? null,
                'is_active' => isset($_POST['is_active']) ? true : false
            ]);

            Session::flash('success', 'Category updated successfully');
            redirect(baseUrl('admin/categories'));
        } catch (Exception $e) {
            Session::flash('error', 'Failed to update category');
            redirect(baseUrl('admin/categories/edit/' . $id));
        }
    }

    public function delete($id) {
        try {
            LoanCategory::delete($id);
            Session::flash('success', 'Category deleted successfully');
        } catch (Exception $e) {
            Session::flash('error', 'Failed to delete category');
        }

        redirect(baseUrl('admin/categories'));
    }
}

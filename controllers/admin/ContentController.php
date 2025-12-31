<?php
/**
 * Content Controller
 * Manages landing page content
 */

require_once __DIR__ . '/../../models/LandingContent.php';

class ContentController {
    public function __construct() {
        requireAdmin();
    }

    public function index() {
        $sections = LandingContent::getAll();

        ob_start();
        include __DIR__ . '/../../views/admin/content/index.php';
        $content = ob_get_clean();

        $title = 'Landing Content - Admin Panel';
        $pageTitle = 'Landing Page Content';
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    public function create() {
        ob_start();
        include __DIR__ . '/../../views/admin/content/create.php';
        $content = ob_get_clean();

        $title = 'Create Content - Admin Panel';
        $pageTitle = 'Create Landing Section';
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    public function store() {
        if (!Session::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            redirect(baseUrl('admin/content'));
        }

        try {
            LandingContent::create([
                'section_key' => $_POST['section_key'],
                'title_en' => $_POST['title_en'],
                'title_ur' => $_POST['title_ur'],
                'content_en' => $_POST['content_en'] ?? null,
                'content_ur' => $_POST['content_ur'] ?? null,
                'image_url' => $_POST['image_url'] ?? null,
                'display_order' => $_POST['display_order'] ?? 0,
                'is_active' => true
            ]);

            Session::flash('success', 'Content created successfully');
            redirect(baseUrl('admin/content'));
        } catch (Exception $e) {
            Session::flash('error', 'Failed to create content');
            redirect(baseUrl('admin/content/create'));
        }
    }

    public function edit($id) {
        $section = LandingContent::findById($id);

        if (!$section) {
            Session::flash('error', 'Content not found');
            redirect(baseUrl('admin/content'));
        }

        ob_start();
        include __DIR__ . '/../../views/admin/content/edit.php';
        $content = ob_get_clean();

        $title = 'Edit Content - Admin Panel';
        $pageTitle = 'Edit Landing Section';
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    public function update($id) {
        if (!Session::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            redirect(baseUrl('admin/content'));
        }

        try {
            LandingContent::update($id, [
                'title_en' => $_POST['title_en'],
                'title_ur' => $_POST['title_ur'],
                'content_en' => $_POST['content_en'] ?? null,
                'content_ur' => $_POST['content_ur'] ?? null,
                'image_url' => $_POST['image_url'] ?? null,
                'display_order' => $_POST['display_order'] ?? 0,
                'is_active' => isset($_POST['is_active']) ? true : false
            ]);

            Session::flash('success', 'Content updated successfully');
            redirect(baseUrl('admin/content'));
        } catch (Exception $e) {
            Session::flash('error', 'Failed to update content');
            redirect(baseUrl('admin/content/edit/' . $id));
        }
    }

    public function delete($id) {
        try {
            LandingContent::delete($id);
            Session::flash('success', 'Content deleted successfully');
        } catch (Exception $e) {
            Session::flash('error', 'Failed to delete content');
        }

        redirect(baseUrl('admin/content'));
    }
}

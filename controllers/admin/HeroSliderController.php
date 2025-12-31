<?php
/**
 * Admin Hero Slider Controller
 * Manage hero slider images
 */

require_once __DIR__ . '/../../models/HeroImage.php';

class HeroSliderController {
    public function __construct() {
        Router::requireAdmin();
    }

    /**
     * List all hero images
     */
    public function index() {
        $heroImages = HeroImage::getAll();

        ob_start();
        include __DIR__ . '/../../views/admin/hero/index.php';
        $content = ob_get_clean();

        $title = 'Manage Hero Slider - Admin Panel';
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    /**
     * Show create form
     */
    public function create() {
        ob_start();
        include __DIR__ . '/../../views/admin/hero/create.php';
        $content = ob_get_clean();

        $title = 'Add Hero Slide - Admin Panel';
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    /**
     * Store new hero image
     */
    public function store() {
        Session::validateCSRFToken($_POST['csrf_token'] ?? '');

        $errors = [];

        // Validation
        if (empty($_POST['title_en'])) {
            $errors[] = 'English title is required';
        }
        if (empty($_POST['title_ur'])) {
            $errors[] = 'Urdu title is required';
        }

        // Handle file upload
        $imagePath = null;
        if (isset($_FILES['hero_image']) && $_FILES['hero_image']['error'] === UPLOAD_ERR_OK) {
            $upload = new FileUpload();
            $result = $upload->upload($_FILES['hero_image'], 'hero');

            if ($result['success']) {
                $imagePath = $result['path'];
            } else {
                $errors[] = $result['error'];
            }
        } else {
            $errors[] = 'Hero image is required';
        }

        if (!empty($errors)) {
            Session::flash('error', implode(', ', $errors));
            redirect(baseUrl('admin/hero/create'));
            return;
        }

        // Create hero image
        $data = [
            'title_en' => $_POST['title_en'],
            'title_ur' => $_POST['title_ur'],
            'subtitle_en' => $_POST['subtitle_en'] ?? null,
            'subtitle_ur' => $_POST['subtitle_ur'] ?? null,
            'image_path' => $imagePath,
            'button_text_en' => $_POST['button_text_en'] ?? null,
            'button_text_ur' => $_POST['button_text_ur'] ?? null,
            'button_link' => $_POST['button_link'] ?? null,
            'display_order' => HeroImage::getNextOrder(),
            'is_active' => isset($_POST['is_active']) ? true : false
        ];

        HeroImage::create($data);

        Session::flash('success', 'Hero slide added successfully!');
        redirect(baseUrl('admin/hero'));
    }

    /**
     * Show edit form
     */
    public function edit($id) {
        $heroImage = HeroImage::findById($id);

        if (!$heroImage) {
            Session::flash('error', 'Hero slide not found');
            redirect(baseUrl('admin/hero'));
            return;
        }

        ob_start();
        include __DIR__ . '/../../views/admin/hero/edit.php';
        $content = ob_get_clean();

        $title = 'Edit Hero Slide - Admin Panel';
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    /**
     * Update hero image
     */
    public function update($id) {
        Session::validateCSRFToken($_POST['csrf_token'] ?? '');

        $heroImage = HeroImage::findById($id);
        if (!$heroImage) {
            Session::flash('error', 'Hero slide not found');
            redirect(baseUrl('admin/hero'));
            return;
        }

        $errors = [];

        if (empty($_POST['title_en'])) {
            $errors[] = 'English title is required';
        }
        if (empty($_POST['title_ur'])) {
            $errors[] = 'Urdu title is required';
        }

        if (!empty($errors)) {
            Session::flash('error', implode(', ', $errors));
            redirect(baseUrl('admin/hero/edit/' . $id));
            return;
        }

        // Handle new file upload
        $imagePath = $heroImage->image_path;
        if (isset($_FILES['hero_image']) && $_FILES['hero_image']['error'] === UPLOAD_ERR_OK) {
            $upload = new FileUpload();
            $result = $upload->upload($_FILES['hero_image'], 'hero');

            if ($result['success']) {
                $imagePath = $result['path'];
            }
        }

        // Update data
        $data = [
            'title_en' => $_POST['title_en'],
            'title_ur' => $_POST['title_ur'],
            'subtitle_en' => $_POST['subtitle_en'] ?? null,
            'subtitle_ur' => $_POST['subtitle_ur'] ?? null,
            'image_path' => $imagePath,
            'button_text_en' => $_POST['button_text_en'] ?? null,
            'button_text_ur' => $_POST['button_text_ur'] ?? null,
            'button_link' => $_POST['button_link'] ?? null,
            'display_order' => $_POST['display_order'] ?? $heroImage->display_order,
            'is_active' => isset($_POST['is_active']) ? true : false
        ];

        HeroImage::update($id, $data);

        Session::flash('success', 'Hero slide updated successfully!');
        redirect(baseUrl('admin/hero'));
    }

    /**
     * Delete hero image
     */
    public function delete($id) {
        Session::validateCSRFToken($_POST['csrf_token'] ?? '');

        HeroImage::delete($id);

        Session::flash('success', 'Hero slide deleted successfully!');
        redirect(baseUrl('admin/hero'));
    }

    /**
     * Toggle active status
     */
    public function toggleActive($id) {
        HeroImage::toggleActive($id);
        Session::flash('success', 'Status updated successfully!');
        redirect(baseUrl('admin/hero'));
    }
}

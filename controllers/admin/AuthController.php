<?php
/**
 * Admin Authentication Controller
 */

require_once __DIR__ . '/../../models/AdminUser.php';

class AuthController {
    /**
     * Show admin login form
     */
    public function login() {
        // Redirect if already authenticated as admin
        if (isAdmin()) {
            redirect(baseUrl('admin/dashboard'));
        }

        ob_start();
        include __DIR__ . '/../../views/admin/auth/login.php';
        $content = ob_get_clean();

        $title = 'Admin Login - S.P Foundation';
        $isAdminPage = true;
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    /**
     * Process admin login
     */
    public function processLogin() {
        // Redirect if already authenticated
        if (isAdmin()) {
            redirect(baseUrl('admin/dashboard'));
        }

        // Validate CSRF token
        if (!Session::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            redirect(baseUrl('admin/login'));
        }

        // Rate limiting
        $attempts = Session::get('admin_login_attempts', 0);
        if ($attempts >= 5) {
            Session::flash('error', 'Too many failed attempts. Please try again later.');
            redirect(baseUrl('admin/login'));
        }

        // Validate input
        $validator = new Validator($_POST);
        $validator
            ->required('username', 'Username is required')
            ->required('password', 'Password is required');

        if ($validator->fails()) {
            Session::set('admin_login_attempts', $attempts + 1);
            Session::flash('error', 'Please provide valid credentials');
            flashInput($_POST);
            redirect(baseUrl('admin/login'));
        }

        // Verify credentials
        $admin = AdminUser::verifyCredentials($_POST['username'], $_POST['password']);

        if (!$admin) {
            Session::set('admin_login_attempts', $attempts + 1);
            Session::flash('error', 'Invalid username or password');
            flashInput($_POST);
            redirect(baseUrl('admin/login'));
        }

        // Check if admin is active
        if (!$admin->is_active) {
            Session::flash('error', 'Your account is inactive. Please contact the administrator.');
            redirect(baseUrl('admin/login'));
        }

        // Login successful
        Session::setAdmin($admin->id, [
            'username' => $admin->username,
            'full_name' => $admin->full_name,
            'role' => $admin->role
        ]);

        // Reset login attempts
        Session::remove('admin_login_attempts');

        // Update last login
        AdminUser::updateLastLogin($admin->id);

        // Log activity
        Database::insert('activity_logs', [
            'admin_id' => $admin->id,
            'action' => 'admin_login',
            'entity_type' => 'admin',
            'entity_id' => $admin->id,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);

        Session::flash('success', 'Welcome back, ' . $admin->full_name);
        clearOldInput();

        redirect(baseUrl('admin/dashboard'));
    }

    /**
     * Admin logout
     */
    public function logout() {
        // Log activity before logout
        if (isAdmin()) {
            Database::insert('activity_logs', [
                'admin_id' => adminId(),
                'action' => 'admin_logout',
                'entity_type' => 'admin',
                'entity_id' => adminId(),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
            ]);
        }

        Session::logoutAdmin();
        Session::flash('success', 'Logged out successfully');
        redirect(baseUrl('admin/login'));
    }
}

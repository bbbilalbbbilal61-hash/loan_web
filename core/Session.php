<?php
/**
 * Session Management Class
 * Handles sessions and CSRF protection
 */

class Session {
    /**
     * Start session with secure settings
     */
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            $config = require __DIR__ . '/../config/app.php';

            // Secure session settings
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_only_cookies', 1);
            ini_set('session.cookie_samesite', 'Strict');

            // Set session lifetime
            ini_set('session.gc_maxlifetime', $config['session_lifetime']);

            session_start();

            // Regenerate session ID periodically
            if (!self::has('last_regeneration')) {
                self::regenerate();
            } elseif (time() - self::get('last_regeneration') > 300) {
                self::regenerate();
            }
        }
    }

    /**
     * Regenerate session ID
     */
    public static function regenerate() {
        session_regenerate_id(true);
        self::set('last_regeneration', time());
    }

    /**
     * Set session variable
     */
    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }

    /**
     * Get session variable
     */
    public static function get($key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Check if session variable exists
     */
    public static function has($key) {
        return isset($_SESSION[$key]);
    }

    /**
     * Remove session variable
     */
    public static function remove($key) {
        unset($_SESSION[$key]);
    }

    /**
     * Destroy session
     */
    public static function destroy() {
        session_destroy();
        $_SESSION = [];
    }

    /**
     * Generate CSRF token
     */
    public static function generateCSRFToken() {
        if (!self::has('csrf_token')) {
            self::set('csrf_token', bin2hex(random_bytes(32)));
        }
        return self::get('csrf_token');
    }

    /**
     * Validate CSRF token
     */
    public static function validateCSRFToken($token) {
        // Generate token if not exists
        if (!self::has('csrf_token')) {
            self::generateCSRFToken();
            return false;
        }

        // Check if token matches
        if (empty($token) || !hash_equals(self::get('csrf_token'), $token)) {
            return false;
        }

        // Token is valid - regenerate for next request
        self::set('csrf_token', bin2hex(random_bytes(32)));
        return true;
    }

    /**
     * Get CSRF token value
     */
    public static function getCSRFToken() {
        return self::generateCSRFToken();
    }

    /**
     * Get CSRF token HTML field
     */
    public static function csrfField() {
        $token = self::generateCSRFToken();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
    }

    /**
     * Check if user is authenticated
     */
    public static function isAuthenticated() {
        return self::has('user_id') && self::get('user_id') !== null;
    }

    /**
     * Check if admin is authenticated
     */
    public static function isAdmin() {
        return self::has('admin_id') && self::get('admin_id') !== null;
    }

    /**
     * Set authenticated user
     */
    public static function setUser($userId, $userData = []) {
        self::set('user_id', $userId);
        self::set('user_data', $userData);
        self::regenerate();
    }

    /**
     * Set authenticated admin
     */
    public static function setAdmin($adminId, $adminData = []) {
        self::set('admin_id', $adminId);
        self::set('admin_data', $adminData);
        self::regenerate();
    }

    /**
     * Get current user ID
     */
    public static function getUserId() {
        return self::get('user_id');
    }

    /**
     * Get current admin ID
     */
    public static function getAdminId() {
        return self::get('admin_id');
    }

    /**
     * Logout user
     */
    public static function logout() {
        self::remove('user_id');
        self::remove('user_data');
        self::regenerate();
    }

    /**
     * Logout admin
     */
    public static function logoutAdmin() {
        self::remove('admin_id');
        self::remove('admin_data');
        self::regenerate();
    }

    /**
     * Flash message - set
     */
    public static function flash($key, $value) {
        self::set('flash_' . $key, $value);
    }

    /**
     * Flash message - get and remove
     */
    public static function getFlash($key) {
        $value = self::get('flash_' . $key);
        self::remove('flash_' . $key);
        return $value;
    }

    /**
     * Check if flash message exists
     */
    public static function hasFlash($key) {
        return self::has('flash_' . $key);
    }
}

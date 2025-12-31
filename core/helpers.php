<?php
/**
 * Global Helper Functions
 */

/**
 * Redirect to URL
 */
function redirect($url) {
    header("Location: " . $url);
    exit;
}

/**
 * Get base URL
 */
function baseUrl($path = '') {
    $config = require __DIR__ . '/../config/app.php';
    return rtrim($config['url'], '/') . '/' . ltrim($path, '/');
}

/**
 * Get asset URL
 */
function asset($path) {
    return baseUrl('assets/' . ltrim($path, '/'));
}

/**
 * Sanitize output (prevent XSS)
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Get old input value (for form repopulation)
 */
function old($key, $default = '') {
    $oldInput = Session::get('old_input', []);
    return $oldInput[$key] ?? $default;
}

/**
 * Store old input in session
 */
function flashInput($data) {
    Session::set('old_input', $data);
}

/**
 * Clear old input
 */
function clearOldInput() {
    Session::remove('old_input');
}

/**
 * Generate CSRF field
 */
function csrfField() {
    return Session::csrfField();
}

/**
 * Get CSRF token
 */
function csrfToken() {
    return Session::generateCSRFToken();
}

/**
 * Format CNIC for display
 */
function formatCNIC($cnic) {
    // Remove any existing formatting
    $cnic = preg_replace('/[^0-9]/', '', $cnic);

    // Format as xxxxx-xxxxxxx-x
    if (strlen($cnic) === 13) {
        return substr($cnic, 0, 5) . '-' . substr($cnic, 5, 7) . '-' . substr($cnic, 12, 1);
    }

    return $cnic;
}

/**
 * Format date
 */
function formatDate($date, $format = 'd M, Y') {
    if (!$date) return '';
    return date($format, strtotime($date));
}

/**
 * Format number with commas
 */
function formatNumber($number, $decimals = 0) {
    return number_format($number, $decimals);
}

/**
 * Format currency (PKR)
 */
function formatCurrency($amount) {
    return 'PKR ' . number_format($amount, 2);
}

/**
 * Get file size in human-readable format
 */
function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    }
    return $bytes . ' bytes';
}

/**
 * Check if user is authenticated
 */
function isAuth() {
    return Session::isAuthenticated();
}

/**
 * Check if admin is authenticated
 */
function isAdmin() {
    return Session::isAdmin();
}

/**
 * Get current user ID
 */
function userId() {
    return Session::getUserId();
}

/**
 * Get current admin ID
 */
function adminId() {
    return Session::getAdminId();
}

/**
 * Require authentication
 */
function requireAuth($redirectUrl = null) {
    if (!isAuth()) {
        redirect($redirectUrl ?? baseUrl('login'));
    }
}

/**
 * Require admin authentication
 */
function requireAdmin($redirectUrl = null) {
    if (!isAdmin()) {
        redirect($redirectUrl ?? baseUrl('admin/login'));
    }
}

/**
 * Dump and die (for debugging)
 */
function dd(...$vars) {
    echo '<pre>';
    foreach ($vars as $var) {
        var_dump($var);
    }
    echo '</pre>';
    die();
}

/**
 * Generate random string
 */
function randomString($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Get current language
 */
function lang() {
    return Language::getCurrentLanguage();
}

/**
 * Translate text
 */
function t($key) {
    return Language::translate($key);
}

/**
 * Check if RTL
 */
function isRTL() {
    return Language::isRTL();
}

/**
 * Get text direction
 */
function textDirection() {
    return Language::getDirection();
}

/**
 * Get bilingual text
 */
function bilingualText($item, $field) {
    return Language::getText($item, $field);
}

/**
 * Generate application number
 */
function generateApplicationNumber($id) {
    $year = date('Y');
    $number = str_pad($id, 5, '0', STR_PAD_LEFT);
    return "SPFND-{$year}-{$number}";
}

/**
 * View (include template file)
 */
function view($template, $data = []) {
    extract($data);
    $file = __DIR__ . '/../views/' . $template . '.php';

    if (file_exists($file)) {
        include $file;
    } else {
        die("View not found: {$template}");
    }
}

/**
 * Get uploaded file URL
 */
function fileUrl($path) {
    return baseUrl('public/uploads/' . ltrim($path, '/'));
}

/**
 * Check if file exists in uploads
 */
function fileExists($path) {
    $fullPath = __DIR__ . '/../public/uploads/' . ltrim($path, '/');
    return file_exists($fullPath);
}

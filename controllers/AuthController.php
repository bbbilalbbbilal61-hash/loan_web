<?php
/**
 * Authentication Controller
 * Handles user registration and login
 */

require_once __DIR__ . '/../models/User.php';

class AuthController {
    /**
     * Show registration form
     */
    public function register() {
        // Redirect if already authenticated
        if (isAuth()) {
            redirect(baseUrl('loan/categories'));
        }

        // Fetch registration form from database
        $form = Database::fetchOne(
            "SELECT * FROM forms WHERE form_type = :type AND is_active = :active",
            [':type' => 'registration', ':active' => true]
        );

        // If no dynamic form exists, show basic registration
        $useDynamicForm = ($form !== false);

        ob_start();
        include __DIR__ . '/../views/public/register.php';
        $content = ob_get_clean();

        $title = lang() === 'en' ? 'Register - S.P Foundation' : 'رجسٹر - ایس پی فاؤنڈیشن';
        include __DIR__ . '/../views/layouts/public.php';
    }

    /**
     * Process registration
     */
    public function processRegister() {
        // Redirect if already authenticated
        if (isAuth()) {
            redirect(baseUrl('loan/categories'));
        }

        // Validate CSRF token
        if (!Session::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', lang() === 'en' ? 'Invalid security token. Please try again.' : 'غلط سیکیورٹی ٹوکن۔ دوبارہ کوشش کریں۔');
            redirect(baseUrl('register'));
            return;
        }

        // Validate input
        $validator = new Validator($_POST);
        $validator
            ->required('cnic', lang() === 'en' ? 'CNIC is required' : 'CNIC ضروری ہے')
            ->cnic('cnic', lang() === 'en' ? 'Invalid CNIC format' : 'غلط CNIC فارمیٹ')
            ->required('password', lang() === 'en' ? 'Password is required' : 'پاس ورڈ ضروری ہے')
            ->minLength('password', 6, lang() === 'en' ? 'Password must be at least 6 characters' : 'پاس ورڈ کم از کم 6 حروف کا ہونا چاہیے')
            ->required('password_confirmation', lang() === 'en' ? 'Password confirmation is required' : 'پاس ورڈ کی تصدیق ضروری ہے')
            ->matches('password', 'password_confirmation', lang() === 'en' ? 'Passwords do not match' : 'پاس ورڈ میل نہیں کھاتے');

        // Validate email if provided
        if (!empty($_POST['email'])) {
            $validator->email('email', lang() === 'en' ? 'Invalid email format' : 'غلط ای میل فارمیٹ');
        }

        // Check if CNIC already exists
        if (User::cnicExists($_POST['cnic'])) {
            $validator->addError('cnic', lang() === 'en' ? 'CNIC already registered' : 'CNIC پہلے سے رجسٹرڈ ہے');
        }

        // Check if email already exists
        if (!empty($_POST['email']) && User::emailExists($_POST['email'])) {
            $validator->addError('email', lang() === 'en' ? 'Email already registered' : 'ای میل پہلے سے رجسٹرڈ ہے');
        }

        if ($validator->fails()) {
            flashInput($_POST);
            Session::flash('error', lang() === 'en' ? 'Please fix the errors below' : 'براہ کرم ذیل کی غلطیوں کو ٹھیک کریں');
            Session::set('validation_errors', $validator->getErrors());
            redirect(baseUrl('register'));
        }

        // Create user
        try {
            $userId = User::create([
                'cnic' => $_POST['cnic'],
                'password' => $_POST['password'],
                'email' => $_POST['email'] ?? null,
                'phone' => $_POST['phone'] ?? null,
                'status' => 'active'
            ]);

            // Log activity
            Database::insert('activity_logs', [
                'user_id' => $userId,
                'action' => 'user_registered',
                'entity_type' => 'user',
                'entity_id' => $userId,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
            ]);

            // Auto login after registration
            Session::setUser($userId, ['cnic' => $_POST['cnic']]);

            Session::flash('success', lang() === 'en'
                ? 'Registration successful! Welcome to S.P Foundation.'
                : 'رجسٹریشن کامیاب! ایس پی فاؤنڈیشن میں خوش آمدید۔');

            clearOldInput();
            redirect(baseUrl('loan/categories'));

        } catch (Exception $e) {
            Session::flash('error', lang() === 'en' ? 'Registration failed. Please try again.' : 'رجسٹریشن ناکام۔ دوبارہ کوشش کریں۔');
            flashInput($_POST);
            redirect(baseUrl('register'));
        }
    }

    /**
     * Show login form
     */
    public function login() {
        // Redirect if already authenticated
        if (isAuth()) {
            redirect(baseUrl('loan/categories'));
        }

        ob_start();
        include __DIR__ . '/../views/public/login.php';
        $content = ob_get_clean();

        $title = lang() === 'en' ? 'Login - S.P Foundation' : 'لاگ ان - ایس پی فاؤنڈیشن';
        include __DIR__ . '/../views/layouts/public.php';
    }

    /**
     * Process login
     */
    public function processLogin() {
        // Redirect if already authenticated
        if (isAuth()) {
            redirect(baseUrl('loan/categories'));
        }

        // Validate CSRF token
        if (!Session::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', lang() === 'en' ? 'Invalid security token. Please try again.' : 'غلط سیکیورٹی ٹوکن۔ دوبارہ کوشش کریں۔');
            redirect(baseUrl('login'));
            return;
        }

        // Rate limiting - check failed login attempts
        $attempts = Session::get('login_attempts', 0);
        if ($attempts >= 5) {
            Session::flash('error', lang() === 'en'
                ? 'Too many failed attempts. Please try again later.'
                : 'بہت زیادہ ناکام کوششیں۔ بعد میں دوبارہ کوشش کریں۔');
            redirect(baseUrl('login'));
        }

        // Validate CAPTCHA
        $captchaInput = $_POST['captcha'] ?? '';
        $captchaSession = Session::get('captcha_text', '');

        if (strtolower($captchaInput) !== strtolower($captchaSession)) {
            Session::set('login_attempts', $attempts + 1);
            Session::flash('error', lang() === 'en' ? 'Invalid CAPTCHA' : 'غلط CAPTCHA');
            flashInput($_POST);
            redirect(baseUrl('login'));
        }

        // Validate credentials
        $validator = new Validator($_POST);
        $validator
            ->required('cnic', lang() === 'en' ? 'CNIC is required' : 'CNIC ضروری ہے')
            ->cnic('cnic', lang() === 'en' ? 'Invalid CNIC format' : 'غلط CNIC فارمیٹ')
            ->required('password', lang() === 'en' ? 'Password is required' : 'پاس ورڈ ضروری ہے');

        if ($validator->fails()) {
            Session::set('login_attempts', $attempts + 1);
            Session::flash('error', lang() === 'en' ? 'Please provide valid credentials' : 'براہ کرم درست اسناد فراہم کریں');
            flashInput($_POST);
            redirect(baseUrl('login'));
        }

        // Verify user
        $user = User::verifyPassword($_POST['cnic'], $_POST['password']);

        if (!$user) {
            Session::set('login_attempts', $attempts + 1);
            Session::flash('error', lang() === 'en' ? 'Invalid CNIC or password' : 'غلط CNIC یا پاس ورڈ');
            flashInput($_POST);
            redirect(baseUrl('login'));
        }

        // Check if user is active
        if ($user->status !== 'active') {
            Session::flash('error', lang() === 'en'
                ? 'Your account is inactive. Please contact support.'
                : 'آپ کا اکاؤنٹ غیر فعال ہے۔ براہ کرم سپورٹ سے رابطہ کریں۔');
            redirect(baseUrl('login'));
        }

        // Login successful
        Session::setUser($user->id, [
            'cnic' => $user->cnic,
            'email' => $user->email
        ]);

        // Reset login attempts
        Session::remove('login_attempts');
        Session::remove('captcha_text');

        // Update last login
        User::updateLastLogin($user->id);

        // Log activity
        Database::insert('activity_logs', [
            'user_id' => $user->id,
            'action' => 'user_login',
            'entity_type' => 'user',
            'entity_id' => $user->id,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);

        Session::flash('success', lang() === 'en' ? 'Login successful!' : 'لاگ ان کامیاب!');
        clearOldInput();

        redirect(baseUrl('loan/categories'));
    }

    /**
     * Logout
     */
    public function logout() {
        // Log activity before logout
        if (isAuth()) {
            Database::insert('activity_logs', [
                'user_id' => userId(),
                'action' => 'user_logout',
                'entity_type' => 'user',
                'entity_id' => userId(),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
            ]);
        }

        Session::logout();
        Session::flash('success', lang() === 'en' ? 'Logged out successfully' : 'کامیابی سے لاگ آؤٹ ہو گئے');
        redirect(baseUrl('/'));
    }

    /**
     * Generate simple text CAPTCHA
     */
    public static function generateCaptcha() {
        $characters = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $captcha = '';

        for ($i = 0; $i < 6; $i++) {
            $captcha .= $characters[rand(0, strlen($characters) - 1)];
        }

        Session::set('captcha_text', $captcha);
        return $captcha;
    }
}

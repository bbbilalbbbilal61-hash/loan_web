<?php
/**
 * Settings Controller
 */

require_once __DIR__ . '/../../models/Setting.php';
require_once __DIR__ . '/../../models/PaymentSettings.php';
require_once __DIR__ . '/../../core/Mailer.php';
require_once __DIR__ . '/../../lib/CashMaalGateway.php';

class SettingsController {
    private $paymentSettings;

    public function __construct() {
        requireAdmin();
        $this->paymentSettings = new PaymentSettings();
    }

    public function index() {
        $settings = Setting::getAll();

        ob_start();
        include __DIR__ . '/../../views/admin/settings/index.php';
        $content = ob_get_clean();

        $title = 'Settings - Admin Panel';
        $pageTitle = 'System Settings';
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    /**
     * Payment Gateway Settings Page
     */
    public function payment() {
        $cashmaalConfig = $this->paymentSettings->getCashMaalConfig();
        $appFeeSettings = $this->paymentSettings->getApplicationFeeSettings();
        $procFeeSettings = $this->paymentSettings->getProcessingFeeSettings();
        $allSettings = $this->paymentSettings->getAll();

        // Generate URLs automatically from APP_URL
        $appConfig = require __DIR__ . '/../../config/app.php';
        $baseUrl = rtrim($appConfig['url'], '/');

        $paymentUrls = [
            'callback_url' => $baseUrl . '/payment/callback',
            'success_url' => $baseUrl . '/payment/success',
            'cancel_url' => $baseUrl . '/payment/cancel'
        ];

        $title = 'Payment Settings - Admin Panel';
        $pageTitle = 'Payment Gateway Settings';

        ob_start();
        include __DIR__ . '/../../views/admin/settings/payment.php';
        $content = ob_get_clean();

        include __DIR__ . '/../../views/layouts/admin.php';
    }

    /**
     * Update payment settings
     */
    public function updatePayment() {
        if (!Session::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid token');
            redirect(baseUrl('admin/settings/payment'));
        }

        try {
            // CashMaal settings
            $this->paymentSettings->set('cashmaal_enabled', $_POST['cashmaal_enabled'] ?? 'false', 'boolean', 'cashmaal', 'Enable CashMaal payment gateway');
            $this->paymentSettings->set('cashmaal_merchant_id', $_POST['cashmaal_merchant_id'] ?? '', 'string', 'cashmaal', 'CashMaal Merchant ID');
            $this->paymentSettings->set('cashmaal_secret_key', $_POST['cashmaal_secret_key'] ?? '', 'password', 'cashmaal', 'CashMaal Secret Key');
            $this->paymentSettings->set('cashmaal_api_key', $_POST['cashmaal_api_key'] ?? '', 'string', 'cashmaal', 'CashMaal API Key');
            $this->paymentSettings->set('cashmaal_test_mode', $_POST['cashmaal_test_mode'] ?? 'true', 'boolean', 'cashmaal', 'Enable test mode');

            // Application fee settings
            $this->paymentSettings->set('application_fee_enabled', $_POST['application_fee_enabled'] ?? 'true', 'boolean', 'fees', 'Enable application fee');
            $this->paymentSettings->set('application_fee_amount', $_POST['application_fee_amount'] ?? '500', 'number', 'fees', 'Application fee amount');
            $this->paymentSettings->set('application_fee_description', $_POST['application_fee_description'] ?? 'Loan Application Fee', 'string', 'fees', 'Application fee description');

            // Processing fee settings
            $this->paymentSettings->set('processing_fee_enabled', $_POST['processing_fee_enabled'] ?? 'true', 'boolean', 'fees', 'Enable processing fee');
            $this->paymentSettings->set('processing_fee_percentage', $_POST['processing_fee_percentage'] ?? '1.5', 'number', 'fees', 'Processing fee percentage');
            $this->paymentSettings->set('processing_fee_min', $_POST['processing_fee_min'] ?? '500', 'number', 'fees', 'Minimum processing fee');
            $this->paymentSettings->set('processing_fee_max', $_POST['processing_fee_max'] ?? '5000', 'number', 'fees', 'Maximum processing fee');

            // Payment methods
            $this->paymentSettings->set('payment_methods', $_POST['payment_methods'] ?? 'all', 'string', 'general', 'Default payment method');

            Session::flash('success', 'Payment settings updated successfully');
        } catch (Exception $e) {
            Session::flash('error', 'Failed to update payment settings: ' . $e->getMessage());
        }

        redirect(baseUrl('admin/settings/payment'));
    }

    /**
     * Test payment gateway connection (AJAX)
     */
    public function testPaymentGateway() {
        header('Content-Type: application/json');

        $gateway = new CashMaalGateway();

        if (!$gateway->isConfigured()) {
            echo json_encode([
                'success' => false,
                'message' => 'CashMaal is not configured. Please add your merchant credentials.'
            ]);
            exit;
        }

        $result = $gateway->createPayment([
            'amount' => 10,
            'currency' => 'PKR',
            'order_id' => 'TEST-' . time(),
            'customer_name' => 'Test User',
            'customer_email' => 'admin@example.com',
            'customer_phone' => '03000000000',
            'description' => 'Test payment connection'
        ]);

        if ($result['success']) {
            echo json_encode([
                'success' => true,
                'message' => 'CashMaal connection successful!',
                'test_url' => $result['payment_url']
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => $result['error']
            ]);
        }
        exit;
    }

    public function update() {
        if (!Session::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid token');
            redirect(baseUrl('admin/settings'));
        }

        try {
            foreach ($_POST as $key => $value) {
                if ($key !== 'csrf_token' && strpos($key, 'setting_') === 0) {
                    $settingKey = str_replace('setting_', '', $key);
                    Setting::set($settingKey, $value);
                }
            }

            // Handle checkbox fields (they don't send value when unchecked)
            $checkboxFields = ['email_enabled', 'smtp_debug'];
            foreach ($checkboxFields as $field) {
                if (!isset($_POST['setting_' . $field])) {
                    Setting::set($field, '0');
                }
            }

            Session::flash('success', 'Settings updated successfully');
        } catch (Exception $e) {
            Session::flash('error', 'Failed to update settings');
        }

        redirect(baseUrl('admin/settings'));
    }

    /**
     * Test SMTP connection (AJAX)
     */
    public function testSmtp() {
        header('Content-Type: application/json');

        try {
            $mailer = new Mailer();
            $result = $mailer->testConnection();

            echo json_encode($result);
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
        exit;
    }

    /**
     * Send test email (AJAX)
     */
    public function sendTestEmail() {
        header('Content-Type: application/json');

        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $testEmail = $data['email'] ?? '';

            if (empty($testEmail) || !filter_var($testEmail, FILTER_VALIDATE_EMAIL)) {
                echo json_encode(['success' => false, 'message' => 'Invalid email address']);
                exit;
            }

            $mailer = new Mailer();
            $result = $mailer->to($testEmail)
                            ->subject('Test Email from S.P Foundation')
                            ->template('test_email', [
                                'name' => 'Admin',
                                'test_time' => date('Y-m-d H:i:s')
                            ])
                            ->send();

            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Test email sent successfully!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to send: ' . $mailer->getError()]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
        exit;
    }
}

<?php
/**
 * Payment Controller
 * Handles payment operations for loan applications
 */

class PaymentController
{
    private $payment;
    private $paymentSettings;
    private $gateway;
    private $session;

    public function __construct()
    {
        $this->payment = new Payment();
        $this->paymentSettings = new PaymentSettings();
        $this->gateway = new CashMaalGateway();
        $this->session = Session::getInstance();
    }

    /**
     * Show payment page for application
     * Route: GET /payment/initiate/{application_id}
     */
    public function initiate($applicationId = null)
    {
        // Check authentication
        if (!$this->session->isLoggedIn()) {
            redirect(baseUrl('login'));
        }

        $userId = $this->session->get('user_id');

        // Get application
        $applicationModel = new Application();
        $application = $applicationModel->findById($applicationId);

        if (!$application) {
            flash('error', 'Application not found');
            redirect(baseUrl('loan/categories'));
        }

        // Verify ownership
        if ($application['user_id'] != $userId && !isAdmin()) {
            flash('error', 'Unauthorized access');
            redirect(baseUrl('dashboard'));
        }

        // Get user details
        $userModel = new User();
        $user = $userModel->findById($userId);

        // Get fee settings
        $appFeeSettings = $this->paymentSettings->getApplicationFeeSettings();
        $procFeeSettings = $this->paymentSettings->getProcessingFeeSettings();

        // Calculate fees
        $applicationFee = $appFeeSettings['enabled'] ? $appFeeSettings['amount'] : 0;
        $processingFee = $procFeeSettings['enabled'] ? $procFeeSettings->calculateProcessingFee($application['requested_amount']) : 0;
        $totalFee = $applicationFee + $processingFee;

        // Get existing payments for this application
        $existingPayments = $this->payment->findByApplicationId($applicationId);

        // Check if fees already paid
        $feesPaid = false;
        foreach ($existingPayments as $p) {
            if ($p['status'] === 'completed' && in_array($p['type'], ['application_fee', 'processing_fee'])) {
                $feesPaid = true;
                break;
            }
        }

        if ($feesPaid) {
            flash('info', 'Application fees have already been paid');
            redirect(baseUrl('loan/application/' . $applicationId));
        }

        // Render payment page
        $title = 'Pay Application Fee - S.P Foundation';
        echo renderView('layouts/public.php', 'public/payment/checkout', compact(
            'title',
            'application',
            'user',
            'applicationFee',
            'processingFee',
            'totalFee',
            'appFeeSettings',
            'procFeeSettings',
            'existingPayments'
        ));
    }

    /**
     * Process payment creation
     * Route: POST /payment/process
     */
    public function process()
    {
        // Check authentication
        if (!$this->session->isLoggedIn()) {
            jsonResponse(['success' => false, 'error' => 'Unauthorized'], 401);
        }

        $userId = $this->session->get('user_id');

        // Validate input
        $applicationId = (int) ($_POST['application_id'] ?? 0);
        $paymentType = $_POST['payment_type'] ?? 'application_fee';
        $amount = (float) ($_POST['amount'] ?? 0);

        if ($applicationId <= 0 || $amount <= 0) {
            jsonResponse(['success' => false, 'error' => 'Invalid payment details']);
        }

        // Get application and user
        $applicationModel = new Application();
        $application = $applicationModel->findById($applicationId);

        if (!$application) {
            jsonResponse(['success' => false, 'error' => 'Application not found']);
        }

        $userModel = new User();
        $user = $userModel->findById($userId);

        // Generate order ID
        $orderId = Payment::generateOrderId();

        // Create payment record
        $paymentId = $this->payment->create([
            'application_id' => $applicationId,
            'user_id' => $userId,
            'order_id' => $orderId,
            'amount' => $amount,
            'currency' => 'PKR',
            'payment_method' => 'cashmaal',
            'status' => 'pending',
            'type' => $paymentType,
            'description' => 'Payment for loan application #' . $application['application_number'],
            'customer_name' => $user['first_name'] . ' ' . $user['last_name'],
            'customer_email' => $user['email'],
            'customer_phone' => $user['phone'] ?? ''
        ]);

        if (!$paymentId) {
            jsonResponse(['success' => false, 'error' => 'Failed to create payment record']);
        }

        // Prepare payment data for CashMaal
        $paymentData = [
            'amount' => $amount,
            'currency' => 'PKR',
            'order_id' => $orderId,
            'customer_name' => $user['first_name'] . ' ' . $user['last_name'],
            'customer_email' => $user['email'],
            'customer_phone' => $user['phone'] ?? '',
            'description' => 'Loan Application Fee - ' . Payment::getTypeDisplayName($paymentType)
        ];

        // Create payment with CashMaal
        $result = $this->gateway->createPayment($paymentData);

        if ($result['success']) {
            // Update payment with transaction ID
            $this->payment->update($paymentId, [
                'transaction_id' => $result['transaction_id'] ?? null,
                'gateway_response' => $result
            ]);

            jsonResponse([
                'success' => true,
                'payment_url' => $result['payment_url'],
                'order_id' => $orderId
            ]);
        } else {
            // Mark payment as failed
            $this->payment->markAsFailed($paymentId, $result['error']);

            jsonResponse([
                'success' => false,
                'error' => $result['error']
            ]);
        }
    }

    /**
     * Payment success callback
     * Route: GET /payment/success
     */
    public function success()
    {
        $orderId = $_GET['order_id'] ?? '';
        $transactionId = $_GET['transaction_id'] ?? '';

        // Get payment record
        $payment = $this->payment->findByOrderId($orderId);

        if (!$payment) {
            $title = 'Payment Error';
            echo renderView('layouts/public.php', 'public/payment/result', compact('title', 'payment'));
            return;
        }

        // Verify payment with CashMaal
        if ($transactionId) {
            $verifyResult = $this->gateway->verifyPayment($transactionId);

            if ($verifyResult['success'] && $verifyResult['status'] === 'success') {
                $this->payment->markAsCompleted($payment['id'], $transactionId, $verifyResult['raw_response']);

                // Update application status if needed
                if ($payment['type'] === 'application_fee') {
                    $appModel = new Application();
                    $appModel->update($payment['application_id'], [
                        'payment_status' => 'paid',
                        'application_fee_paid_at' => date('Y-m-d H:i:s')
                    ]);
                }

                $title = 'Payment Successful';
                $status = 'success';
                $message = 'Your payment has been received successfully.';
            } else {
                $this->payment->update($payment['id'], [
                    'status' => 'failed',
                    'gateway_response' => $verifyResult
                ]);

                $title = 'Payment Verification Failed';
                $status = 'failed';
                $message = 'We could not verify your payment. Please contact support.';
            }
        } else {
            $title = 'Payment Pending';
            $status = 'pending';
            $message = 'Your payment is being processed. Please wait for confirmation.';
        }

        echo renderView('layouts/public.php', 'public/payment/result', compact(
            'title',
            'payment',
            'status',
            'message',
            'orderId',
            'transactionId'
        ));
    }

    /**
     * Payment cancel callback
     * Route: GET /payment/cancel
     */
    public function cancel()
    {
        $orderId = $_GET['order_id'] ?? '';

        $payment = $this->payment->findByOrderId($orderId);

        if ($payment) {
            $this->payment->updateStatus($payment['id'], 'cancelled');
        }

        $title = 'Payment Cancelled';
        $status = 'cancelled';
        $message = 'Your payment was cancelled. You can try again.';

        echo renderView('layouts/public.php', 'public/payment/result', compact(
            'title',
            'payment',
            'status',
            'message'
        ));
    }

    /**
     * Payment webhook callback from CashMaal (IPN)
     * Route: POST /payment/callback
     */
    public function callback()
    {
        // Get raw POST data
        $callbackData = $_POST;

        // Log the callback for debugging
        error_log('CashMaal IPN Callback: ' . json_encode($callbackData));

        // Also try to get JSON data if sent as raw JSON
        if (empty($callbackData)) {
            $rawInput = file_get_contents('php://input');
            if (!empty($rawInput)) {
                $callbackData = json_decode($rawInput, true) ?? [];
                error_log('CashMaal IPN JSON: ' . json_encode($callbackData));
            }
        }

        if (empty($callbackData)) {
            http_response_code(400);
            echo 'No data received';
            return;
        }

        // Process the IPN
        $result = $this->gateway->processIPN($callbackData);

        if (!$result['success']) {
            error_log('CashMaal IPN Error: ' . $result['error']);
            http_response_code(400);
            echo 'Error: ' . $result['error'];
            return;
        }

        // Find payment by order ID
        $payment = $this->payment->findByOrderId($result['order_id']);

        if (!$payment) {
            error_log('CashMaal IPN: Payment not found for order: ' . $result['order_id']);
            http_response_code(404);
            echo 'Payment not found';
            return;
        }

        // Update payment based on IPN result
        if ($result['is_success']) {
            $this->payment->markAsCompleted(
                $payment['id'],
                $result['transaction_id'],
                $result['raw_response']
            );

            // Update application if this was application fee
            if ($payment['type'] === 'application_fee' && $payment['application_id']) {
                $appModel = new Application();
                $appModel->update($payment['application_id'], [
                    'payment_status' => 'paid',
                    'application_fee_paid_at' => date('Y-m-d H:i:s')
                ]);
            }

            error_log('CashMaal IPN: Payment completed - Order: ' . $result['order_id']);
        } else {
            $this->payment->updateStatus($payment['id'], 'failed', [
                'gateway_response' => $result['raw_response'],
                'admin_remarks' => 'IPN Status: ' . $result['status']
            ]);

            error_log('CashMaal IPN: Payment failed - Order: ' . $result['order_id'] . ' Status: ' . $result['status']);
        }

        // Log the action
        $this->logPaymentAction($payment['id'], 'ipn_processed', $callbackData, $result);

        // Respond to CashMaal
        echo 'OK';
    }

    /**
     * Check payment status (AJAX)
     * Route: GET /payment/status/{order_id}
     */
    public function checkStatus($orderId = null)
    {
        if (!$this->session->isLoggedIn()) {
            jsonResponse(['success' => false, 'error' => 'Unauthorized'], 401);
        }

        $orderId = $orderId ?? ($_GET['order_id'] ?? '');

        if (empty($orderId)) {
            jsonResponse(['success' => false, 'error' => 'Order ID required']);
        }

        $payment = $this->payment->findByOrderId($orderId);

        if (!$payment) {
            jsonResponse(['success' => false, 'error' => 'Payment not found']);
        }

        jsonResponse([
            'success' => true,
            'status' => $payment['status'],
            'status_display' => Payment::getStatusDisplayName($payment['status']),
            'amount' => $payment['amount'],
            'created_at' => $payment['created_at']
        ]);
    }

    /**
     * Show payment history for user
     * Route: GET /payment/history
     */
    public function history()
    {
        if (!$this->session->isLoggedIn()) {
            redirect(baseUrl('login'));
        }

        $userId = $this->session->get('user_id');
        $payments = $this->payment->findByUserId($userId);

        $title = 'Payment History - S.P Foundation';
        echo renderView('layouts/public.php', 'public/payment/history', compact(
            'title',
            'payments'
        ));
    }

    /**
     * Log payment action for debugging
     *
     * @param int $paymentId
     * @param string $action
     * @param array $request
     * @param array $response
     */
    private function logPaymentAction($paymentId, $action, $request, $response)
    {
        $db = Database::getInstance();

        $db->insert('payment_logs', [
            'payment_id' => $paymentId,
            'action' => $action,
            'request_data' => json_encode($request),
            'response_data' => json_encode($response),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
        ]);
    }

    /**
     * Test payment gateway connection
     * Route: POST /payment/test-connection
     */
    public function testConnection()
    {
        if (!isAdmin()) {
            jsonResponse(['success' => false, 'error' => 'Unauthorized'], 403);
        }

        $config = $this->paymentSettings->getCashMaalConfig();

        if (empty($config['merchant_id']) || empty($config['secret_key'])) {
            jsonResponse([
                'success' => false,
                'error' => 'CashMaal is not configured. Please add your merchant credentials.'
            ]);
        }

        // Test by creating a small test payment (amount 10 PKR)
        $testPayment = [
            'amount' => 10,
            'currency' => 'PKR',
            'order_id' => 'TEST-' . time(),
            'customer_name' => 'Test User',
            'customer_email' => 'test@example.com',
            'customer_phone' => '03000000000',
            'description' => 'Test payment connection'
        ];

        $result = $this->gateway->createPayment($testPayment);

        if ($result['success']) {
            jsonResponse([
                'success' => true,
                'message' => 'CashMaal connection successful!',
                'test_url' => $result['payment_url']
            ]);
        } else {
            jsonResponse([
                'success' => false,
                'error' => $result['error']
            ]);
        }
    }
}

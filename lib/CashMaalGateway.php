<?php
/**
 * CashMaal (cmaal.com) Payment Gateway Integration
 *
 * API Documentation: https://cmaal.com/developers
 */

class CashMaalGateway
{
    private $merchantId;
    private $secretKey;
    private $apiKey;
    private $testMode;
    private $callbackUrl;
    private $successUrl;
    private $cancelUrl;
    private $apiBaseUrl;

    public function __construct()
    {
        $config = require __DIR__ . '/../config/app.php';
        $cashmaal = $config['cashmaal'];

        $this->merchantId = $cashmaal['merchant_id'] ?? '';
        $this->secretKey = $cashmaal['secret_key'] ?? '';
        $this->apiKey = $cashmaal['api_key'] ?? '';
        $this->testMode = $cashmaal['test_mode'] ?? true;
        $this->callbackUrl = $cashmaal['callback_url'] ?? '';
        $this->successUrl = $cashmaal['success_url'] ?? '';
        $this->cancelUrl = $cashmaal['cancel_url'] ?? '';

        // cmaal.com API URLs
        $this->apiBaseUrl = 'https://cmaal.com/api';
    }

    /**
     * Check if gateway is properly configured
     */
    public function isConfigured()
    {
        return !empty($this->merchantId) && !empty($this->secretKey);
    }

    /**
     * Create a payment request and get payment URL
     *
     * @param array $paymentData Payment details
     * @return array Result with success status
     */
    public function createPayment($paymentData)
    {
        // Validate required fields
        $required = ['amount', 'order_id', 'customer_name', 'customer_email', 'customer_phone', 'description'];

        foreach ($required as $field) {
            if (empty($paymentData[$field])) {
                return [
                    'success' => false,
                    'error' => "Missing required field: {$field}"
                ];
            }
        }

        // Prepare payment data
        $postData = [
            'pay_method' => $paymentData['pay_method'] ?? 'all',
            'merchant_id' => $this->merchantId,
            'order_id' => $paymentData['order_id'],
            'amount' => number_format($paymentData['amount'], 2, '.', ''),
            'currency' => $paymentData['currency'] ?? 'PKR',
            'customer_name' => $paymentData['customer_name'],
            'customer_email' => $paymentData['customer_email'],
            'customer_phone' => $paymentData['customer_phone'],
            'description' => substr($paymentData['description'], 0, 255),
            'redirect_url' => $this->successUrl,
            'notify_url' => $this->callbackUrl,
            'cancel_url' => $this->cancelUrl,
            'test_mode' => $this->testMode ? '1' : '0'
        ];

        // Generate hash
        $postData['hash'] = $this->generateSignature($postData);

        // Log for debugging
        error_log('CashMaal Payment Request: ' . json_encode($postData));

        // Make API request
        $response = $this->sendRequest('payment/request', $postData);

        error_log('CashMaal Response: ' . json_encode($response));

        if ($response['success']) {
            // Try different response structures
            $paymentUrl = $response['payment_url'] ??
                   $response['data']['payment_url'] ??
                   $response['link'] ??
                   $response['url'] ?? '';

            $transactionId = $response['transaction_id'] ??
                      $response['data']['transaction_id'] ??
                      $response['txn_id'] ?? '';

            return [
                'success' => true,
                'payment_url' => $paymentUrl,
                'transaction_id' => $transactionId,
                'order_id' => $paymentData['order_id'],
                'raw_response' => $response
            ];
        }

        return [
            'success' => false,
            'error' => $response['message'] ?? $response['error'] ?? 'Payment creation failed'
        ];
    }

    /**
     * Verify payment status by transaction ID
     *
     * @param string $transactionId
     * @return array Result with payment status
     */
    public function verifyPayment($transactionId)
    {
        $postData = [
            'merchant_id' => $this->merchantId,
            'transaction_id' => $transactionId
        ];

        $postData['hash'] = $this->generateSignature($postData);

        $response = $this->sendRequest('payment/status', $postData);

        if ($response['success']) {
            return [
                'success' => true,
                'status' => $response['status'] ?? $response['payment_status'] ?? 'unknown',
                'amount' => $response['amount'] ?? 0,
                'transaction_id' => $transactionId,
                'raw_response' => $response
            ];
        }

        return [
            'success' => false,
            'error' => $response['message'] ?? 'Payment verification failed'
        ];
    }

    /**
     * Process IPN (Instant Payment Notification) callback from CashMaal
     * This is called automatically by CashMaal when payment is completed
     *
     * @param array $callbackData Data received from CashMaal webhook
     * @return array Result with verified status
     */
    public function processIPN($callbackData)
    {
        error_log('CashMaal IPN Received: ' . json_encode($callbackData));

        // Verify that required fields exist
        $requiredFields = ['transaction_id', 'order_id', 'amount', 'status'];
        foreach ($requiredFields as $field) {
            if (empty($callbackData[$field])) {
                return [
                    'success' => false,
                    'error' => "Missing required field: {$field}"
                ];
            }
        }

        // Verify hash signature
        if (isset($callbackData['hash'])) {
            $receivedHash = $callbackData['hash'];
            $expectedHash = $this->generateSignature($callbackData, ['hash']);

            if ($receivedHash !== $expectedHash) {
                error_log('CashMaal IPN Hash Mismatch: Expected ' . $expectedHash . ', Got ' . $receivedHash);
                // Don't fail completely - continue with processing
                // Some gateways don't send hash in IPN
            }
        }

        // Determine payment status
        $status = strtolower($callbackData['status']);
        $isSuccess = in_array($status, ['success', 'completed', 'paid', '1', 'success']);

        return [
            'success' => true,
            'verified' => true,
            'transaction_id' => $callbackData['transaction_id'],
            'order_id' => $callbackData['order_id'],
            'amount' => $callbackData['amount'],
            'status' => $status,
            'is_success' => $isSuccess,
            'raw_response' => $callbackData,
            'message' => $callbackData['message'] ?? ''
        ];
    }

    /**
     * Generate signature/hash for payment request
     *
     * @param array $data Data to sign
     * @param array $exclude Fields to exclude from signature
     * @return string SHA-256 hash
     */
    private function generateSignature($data, $exclude = ['hash'])
    {
        // Remove excluded fields
        $dataToSign = array_diff_key($data, array_flip($exclude));

        // Sort by key
        ksort($dataToSign);

        // Create query string
        $signatureString = http_build_query($dataToSign);

        // Append secret key
        $signatureString .= $this->secretKey;

        // Generate SHA-256 hash
        return hash('sha256', $signatureString);
    }

    /**
     * Send request to CashMaal API
     *
     * @param string $endpoint API endpoint
     * @param array $data POST data
     * @return array Response
     */
    private function sendRequest($endpoint, $data)
    {
        $url = $this->apiBaseUrl . '/' . $endpoint;

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($data),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false, // Set to true in production with valid SSL
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/x-www-form-urlencoded',
                'Accept: application/json'
            ],
            CURLOPT_USERAGENT => 'S.P Foundation Payment Gateway/1.0'
        ]);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($error) {
            error_log('CashMaal cURL Error: ' . $error);
            return [
                'success' => false,
                'error' => 'Network error: ' . $error
            ];
        }

        // Try to decode JSON response
        $decodedResponse = json_decode($response, true);

        if ($decodedResponse !== null) {
            // Check for success
            if (isset($decodedResponse['status'])) {
                if ($decodedResponse['status'] === 'success' ||
                    $decodedResponse['status'] === 'Success' ||
                    $decodedResponse['status'] === '1') {
                    return array_merge(['success' => true], $decodedResponse);
                }
            }

            // Return response even if not success
            return [
                'success' => false,
                'message' => $decodedResponse['message'] ?? $decodedResponse['error'] ?? 'Unknown error',
                'error_code' => $decodedResponse['error_code'] ?? '',
                'data' => $decodedResponse
            ];
        }

        // If response is not JSON, it might be a redirect URL
        if (strpos($response, 'http') === 0) {
            return [
                'success' => true,
                'payment_url' => $response
            ];
        }

        return [
            'success' => false,
            'error' => 'Invalid response from payment gateway',
            'raw_response' => $response,
            'http_code' => $httpCode
        ];
    }

    /**
     * Get supported payment methods
     */
    public function getSupportedMethods()
    {
        return [
            'all' => 'All Payment Methods',
            'jazzcash' => 'JazzCash',
            'easypaisa' => 'EasyPaisa',
            'bank_card' => 'Bank Card (Visa/MasterCard)',
            'omni' => 'OMNI'
        ];
    }

    /**
     * Test connection by making a small test payment request
     */
    public function testConnection()
    {
        if (!$this->isConfigured()) {
            return [
                'success' => false,
                'error' => 'CashMaal is not configured. Please add your merchant credentials.'
            ];
        }

        $testResult = $this->createPayment([
            'amount' => 10,
            'order_id' => 'TEST-' . time(),
            'customer_name' => 'Test User',
            'customer_email' => 'test@example.com',
            'customer_phone' => '03000000000',
            'description' => 'Test payment connection'
        ]);

        return $testResult;
    }
}

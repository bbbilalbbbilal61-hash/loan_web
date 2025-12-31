<?php
/**
 * Payment Model
 * Handles payment records for loan applications
 */

class Payment
{
    private $db;
    private $table = 'payments';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Get payment by ID
     *
     * @param int $id
     * @return array|null
     */
    public function findById($id)
    {
        return $this->db->fetchOne("SELECT * FROM {$this->table} WHERE id = ?", [$id]);
    }

    /**
     * Get payment by transaction ID
     *
     * @param string $transactionId
     * @return array|null
     */
    public function findByTransactionId($transactionId)
    {
        return $this->db->fetchOne("SELECT * FROM {$this->table} WHERE transaction_id = ?", [$transactionId]);
    }

    /**
     * Get payment by order ID
     *
     * @param string $orderId
     * @return array|null
     */
    public function findByOrderId($orderId)
    {
        return $this->db->fetchOne("SELECT * FROM {$this->table} WHERE order_id = ?", [$orderId]);
    }

    /**
     * Get all payments for a user
     *
     * @param int $userId
     * @return array
     */
    public function findByUserId($userId)
    {
        return $this->db->fetchAll("SELECT * FROM {$this->table} WHERE user_id = ? ORDER BY created_at DESC", [$userId]);
    }

    /**
     * Get all payments for an application
     *
     * @param int $applicationId
     * @return array
     */
    public function findByApplicationId($applicationId)
    {
        return $this->db->fetchAll("SELECT * FROM {$this->table} WHERE application_id = ? ORDER BY created_at DESC", [$applicationId]);
    }

    /**
     * Get all payments with pagination
     *
     * @param int $page
     * @param int $perPage
     * @return array
     */
    public function getAll($page = 1, $perPage = 20)
    {
        $offset = ($page - 1) * $perPage;

        $payments = $this->db->fetchAll(
            "SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT ? OFFSET ?",
            [$perPage, $offset]
        );

        $total = $this->db->fetchOne("SELECT COUNT(*) as count FROM {$this->table}")->count;

        return [
            'payments' => $payments,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => ceil($total / $perPage)
        ];
    }

    /**
     * Get payments by status
     *
     * @param string $status
     * @param int $page
     * @param int $perPage
     * @return array
     */
    public function getByStatus($status, $page = 1, $perPage = 20)
    {
        $offset = ($page - 1) * $perPage;

        $payments = $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE status = ? ORDER BY created_at DESC LIMIT ? OFFSET ?",
            [$status, $perPage, $offset]
        );

        $total = $this->db->fetchOne(
            "SELECT COUNT(*) as count FROM {$this->table} WHERE status = ?",
            [$status]
        )->count;

        return [
            'payments' => $payments,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => ceil($total / $perPage)
        ];
    }

    /**
     * Create a new payment record
     *
     * @param array $data
     * @return int|bool
     */
    public function create($data)
    {
        $fields = [
            'application_id' => $data['application_id'] ?? null,
            'user_id' => $data['user_id'] ?? null,
            'order_id' => $data['order_id'],
            'transaction_id' => $data['transaction_id'] ?? null,
            'amount' => $data['amount'],
            'currency' => $data['currency'] ?? 'PKR',
            'payment_method' => $data['payment_method'] ?? 'cashmaal',
            'status' => $data['status'] ?? 'pending',
            'type' => $data['type'] ?? 'application_fee', // application_fee, processing_fee, partial_payment, full_payment
            'description' => $data['description'] ?? '',
            'customer_name' => $data['customer_name'] ?? '',
            'customer_email' => $data['customer_email'] ?? '',
            'customer_phone' => $data['customer_phone'] ?? '',
            'gateway_response' => json_encode($data['gateway_response'] ?? []),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $result = $this->db->insert($this->table, $fields);

        return $result ? $this->db->lastInsertId() : false;
    }

    /**
     * Update payment record
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data)
    {
        $fields = [
            'transaction_id' => $data['transaction_id'] ?? null,
            'status' => $data['status'] ?? null,
            'payment_method' => $data['payment_method'] ?? null,
            'gateway_response' => json_encode($data['gateway_response'] ?? []),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Remove null values
        $fields = array_filter($fields, function ($value) {
            return $value !== null;
        });

        if (empty($fields)) {
            return false;
        }

        return $this->db->update($this->table, $fields, 'id = ?', [$id]);
    }

    /**
     * Update payment status
     *
     * @param int $id
     * @param string $status
     * @param array $additionalData
     * @return bool
     */
    public function updateStatus($id, $status, $additionalData = [])
    {
        $data = array_merge(['status' => $status], $additionalData);
        return $this->update($id, $data);
    }

    /**
     * Mark payment as completed
     *
     * @param int $id
     * @param string $transactionId
     * @param array $gatewayResponse
     * @return bool
     */
    public function markAsCompleted($id, $transactionId = null, $gatewayResponse = [])
    {
        return $this->update($id, [
            'transaction_id' => $transactionId,
            'status' => 'completed',
            'gateway_response' => $gatewayResponse
        ]);
    }

    /**
     * Mark payment as failed
     *
     * @param int $id
     * @param string $reason
     * @return bool
     */
    public function markAsFailed($id, $reason = '')
    {
        return $this->update($id, [
            'status' => 'failed',
            'gateway_response' => ['error' => $reason]
        ]);
    }

    /**
     * Generate unique order ID
     *
     * @return string
     */
    public static function generateOrderId()
    {
        return 'PAY-' . strtoupper(uniqid() . bin2hex(random_bytes(4)));
    }

    /**
     * Get payment statistics
     *
     * @return array
     */
    public function getStatistics()
    {
        $stats = [];

        // Total payments
        $stats['total'] = $this->db->fetchOne("SELECT COUNT(*) as count FROM {$this->table}")->count;

        // Total amount
        $stats['total_amount'] = $this->db->fetchOne(
            "SELECT COALESCE(SUM(amount), 0) as total FROM {$this->table} WHERE status = 'completed'"
        )->total;

        // By status
        $byStatus = $this->db->fetchAll(
            "SELECT status, COUNT(*) as count, COALESCE(SUM(amount), 0) as total FROM {$this->table} GROUP BY status"
        );

        $stats['by_status'] = [];
        foreach ($byStatus as $row) {
            $stats['by_status'][$row->status] = [
                'count' => $row->count,
                'total' => $row->total
            ];
        }

        // By type
        $byType = $this->db->fetchAll(
            "SELECT type, COUNT(*) as count, COALESCE(SUM(amount), 0) as total FROM {$this->table} GROUP BY type"
        );

        $stats['by_type'] = [];
        foreach ($byType as $row) {
            $stats['by_type'][$row->type] = [
                'count' => $row->count,
                'total' => $row->total
            ];
        }

        // Recent payments
        $stats['recent'] = $this->db->fetchAll(
            "SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT 10"
        );

        return $stats;
    }

    /**
     * Delete a payment record
     *
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        return $this->db->delete($this->table, 'id = ?', [$id]);
    }

    /**
     * Get status display name
     *
     * @param string $status
     * @return string
     */
    public static function getStatusDisplayName($status)
    {
        $names = [
            'pending' => 'Pending',
            'processing' => 'Processing',
            'completed' => 'Completed',
            'failed' => 'Failed',
            'cancelled' => 'Cancelled',
            'refunded' => 'Refunded'
        ];

        return $names[$status] ?? ucfirst($status);
    }

    /**
     * Get type display name
     *
     * @param string $type
     * @return string
     */
    public static function getTypeDisplayName($type)
    {
        $names = [
            'application_fee' => 'Application Fee',
            'processing_fee' => 'Processing Fee',
            'partial_payment' => 'Partial Payment',
            'full_payment' => 'Full Payment',
            'other' => 'Other'
        ];

        return $names[$type] ?? ucfirst(str_replace('_', ' ', $type));
    }
}

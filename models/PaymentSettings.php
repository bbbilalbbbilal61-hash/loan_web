<?php
/**
 * PaymentSettings Model
 * Handles payment gateway settings
 */

class PaymentSettings
{
    private $db;
    private $table = 'payment_settings';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Get a setting by key
     *
     * @param string $key
     * @param mixed $default Default value if setting not found
     * @return mixed
     */
    public function get($key, $default = null)
    {
        $setting = $this->db->fetchOne(
            "SELECT setting_value, setting_type FROM {$this->table} WHERE setting_key = ?",
            [$key]
        );

        if (!$setting) {
            return $default;
        }

        return $this->castValue($setting->setting_value, $setting->setting_type);
    }

    /**
     * Get all settings by group
     *
     * @param string $group
     * @return array
     */
    public function getByGroup($group)
    {
        $settings = $this->db->fetchAll(
            "SELECT setting_key, setting_value, setting_type, description FROM {$this->table} WHERE group_name = ? ORDER BY id",
            [$group]
        );

        $result = [];
        foreach ($settings as $setting) {
            $result[$setting->setting_key] = [
                'value' => $this->castValue($setting->setting_value, $setting->setting_type),
                'description' => $setting->description
            ];
        }

        return $result;
    }

    /**
     * Get all settings
     *
     * @return array
     */
    public function getAll()
    {
        $settings = $this->db->fetchAll(
            "SELECT * FROM {$this->table} ORDER BY group_name, id"
        );

        $result = [];
        foreach ($settings as $setting) {
            $group = $setting->group_name;
            if (!isset($result[$group])) {
                $result[$group] = [];
            }
            $result[$group][$setting->setting_key] = [
                'value' => $this->castValue($setting->setting_value, $setting->setting_type),
                'type' => $setting->setting_type,
                'description' => $setting->description,
                'is_encrypted' => (bool)$setting->is_encrypted
            ];
        }

        return $result;
    }

    /**
     * Set a setting
     *
     * @param string $key
     * @param mixed $value
     * @param string $type
     * @param string $group
     * @param string $description
     * @return bool
     */
    public function set($key, $value, $type = 'string', $group = 'general', $description = '')
    {
        // Check if setting exists
        $existing = $this->db->fetchOne(
            "SELECT id FROM {$this->table} WHERE setting_key = ?",
            [$key]
        );

        $data = [
            'setting_key' => $key,
            'setting_value' => $this->prepareValueForStorage($value),
            'setting_type' => $type,
            'group_name' => $group,
            'description' => $description,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($existing) {
            return $this->db->update($this->table, $data, 'id = ?', [$existing->id]);
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        return (bool) $this->db->insert($this->table, $data);
    }

    /**
     * Update multiple settings at once
     *
     * @param array $settings Key-value pairs
     * @param string $group Group name
     * @return bool
     */
    public function setMultiple($settings, $group = 'general')
    {
        foreach ($settings as $key => $value) {
            if (is_array($value) && isset($value['value'])) {
                $this->set(
                    $key,
                    $value['value'],
                    $value['type'] ?? 'string',
                    $group,
                    $value['description'] ?? ''
                );
            } else {
                $this->set($key, $value, 'string', $group);
            }
        }
        return true;
    }

    /**
     * Delete a setting
     *
     * @param string $key
     * @return bool
     */
    public function delete($key)
    {
        return $this->db->delete($this->table, 'setting_key = ?', [$key]);
    }

    /**
     * Check if a setting exists
     *
     * @param string $key
     * @return bool
     */
    public function exists($key)
    {
        $result = $this->db->fetchOne(
            "SELECT 1 FROM {$this->table} WHERE setting_key = ?",
            [$key]
        );
        return (bool) $result;
    }

    /**
     * Get CashMaal configuration
     *
     * @return array
     */
    public function getCashMaalConfig()
    {
        return [
            'enabled' => $this->get('cashmaal_enabled', false),
            'merchant_id' => $this->get('cashmaal_merchant_id', ''),
            'secret_key' => $this->get('cashmaal_secret_key', ''),
            'api_key' => $this->get('cashmaal_api_key', ''),
            'test_mode' => $this->get('cashmaal_test_mode', true)
        ];
    }

    /**
     * Get application fee settings
     *
     * @return array
     */
    public function getApplicationFeeSettings()
    {
        return [
            'enabled' => $this->get('application_fee_enabled', true),
            'amount' => $this->get('application_fee_amount', 500),
            'description' => $this->get('application_fee_description', 'Loan Application Fee')
        ];
    }

    /**
     * Get processing fee settings
     *
     * @return array
     */
    public function getProcessingFeeSettings()
    {
        return [
            'enabled' => $this->get('processing_fee_enabled', true),
            'percentage' => $this->get('processing_fee_percentage', 1.5),
            'min' => $this->get('processing_fee_min', 500),
            'max' => $this->get('processing_fee_max', 5000)
        ];
    }

    /**
     * Calculate processing fee for a given loan amount
     *
     * @param float $loanAmount
     * @return float|null Processing fee or null if disabled
     */
    public function calculateProcessingFee($loanAmount)
    {
        if (!$this->get('processing_fee_enabled', true)) {
            return null;
        }

        $percentage = $this->get('processing_fee_percentage', 1.5);
        $min = $this->get('processing_fee_min', 500);
        $max = $this->get('processing_fee_max', 5000);

        $fee = ($loanAmount * $percentage) / 100;

        // Apply min/max limits
        if ($fee < $min) {
            $fee = $min;
        } elseif ($fee > $max) {
            $fee = $max;
        }

        return round($fee, 2);
    }

    /**
     * Cast value to correct type
     *
     * @param string $value
     * @param string $type
     * @return mixed
     */
    private function castValue($value, $type)
    {
        switch ($type) {
            case 'boolean':
            case 'bool':
                return $value === 'true' || $value === '1' || $value === true;
            case 'number':
            case 'int':
            case 'integer':
                return (int) $value;
            case 'float':
            case 'decimal':
                return (float) $value;
            case 'json':
            case 'array':
                return json_decode($value, true) ?? [];
            default:
                return $value;
        }
    }

    /**
     * Prepare value for database storage
     *
     * @param mixed $value
     * @return string
     */
    private function prepareValueForStorage($value)
    {
        if (is_array($value)) {
            return json_encode($value);
        }
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        return (string) $value;
    }
}

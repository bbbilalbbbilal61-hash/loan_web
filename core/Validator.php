<?php
/**
 * Validator Class
 * Input validation and sanitization
 */

class Validator {
    private $errors = [];
    private $data = [];

    public function __construct($data = []) {
        $this->data = $data;
    }

    /**
     * Validate required field
     */
    public function required($field, $message = null) {
        if (!isset($this->data[$field]) || trim($this->data[$field]) === '') {
            $this->addError($field, $message ?? "{$field} is required");
        }
        return $this;
    }

    /**
     * Validate email
     */
    public function email($field, $message = null) {
        if (isset($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->addError($field, $message ?? "Invalid email format");
        }
        return $this;
    }

    /**
     * Validate minimum length
     */
    public function minLength($field, $length, $message = null) {
        if (isset($this->data[$field]) && strlen($this->data[$field]) < $length) {
            $this->addError($field, $message ?? "{$field} must be at least {$length} characters");
        }
        return $this;
    }

    /**
     * Validate maximum length
     */
    public function maxLength($field, $length, $message = null) {
        if (isset($this->data[$field]) && strlen($this->data[$field]) > $length) {
            $this->addError($field, $message ?? "{$field} must not exceed {$length} characters");
        }
        return $this;
    }

    /**
     * Validate CNIC format (xxxxx-xxxxxxx-x)
     */
    public function cnic($field, $message = null) {
        if (isset($this->data[$field])) {
            $pattern = '/^\d{5}-\d{7}-\d{1}$/';
            if (!preg_match($pattern, $this->data[$field])) {
                $this->addError($field, $message ?? "Invalid CNIC format (xxxxx-xxxxxxx-x)");
            }
        }
        return $this;
    }

    /**
     * Validate phone number
     */
    public function phone($field, $message = null) {
        if (isset($this->data[$field])) {
            $pattern = '/^(\+92|0)?[0-9]{10}$/';
            if (!preg_match($pattern, $this->data[$field])) {
                $this->addError($field, $message ?? "Invalid phone number");
            }
        }
        return $this;
    }

    /**
     * Validate numeric value
     */
    public function numeric($field, $message = null) {
        if (isset($this->data[$field]) && !is_numeric($this->data[$field])) {
            $this->addError($field, $message ?? "{$field} must be numeric");
        }
        return $this;
    }

    /**
     * Validate minimum value
     */
    public function min($field, $min, $message = null) {
        if (isset($this->data[$field]) && $this->data[$field] < $min) {
            $this->addError($field, $message ?? "{$field} must be at least {$min}");
        }
        return $this;
    }

    /**
     * Validate maximum value
     */
    public function max($field, $max, $message = null) {
        if (isset($this->data[$field]) && $this->data[$field] > $max) {
            $this->addError($field, $message ?? "{$field} must not exceed {$max}");
        }
        return $this;
    }

    /**
     * Validate matching fields (e.g., password confirmation)
     */
    public function matches($field, $matchField, $message = null) {
        if (isset($this->data[$field]) && isset($this->data[$matchField])) {
            if ($this->data[$field] !== $this->data[$matchField]) {
                $this->addError($field, $message ?? "{$field} does not match {$matchField}");
            }
        }
        return $this;
    }

    /**
     * Validate date format
     */
    public function date($field, $format = 'Y-m-d', $message = null) {
        if (isset($this->data[$field])) {
            $d = DateTime::createFromFormat($format, $this->data[$field]);
            if (!$d || $d->format($format) !== $this->data[$field]) {
                $this->addError($field, $message ?? "Invalid date format");
            }
        }
        return $this;
    }

    /**
     * Validate pattern (regex)
     */
    public function pattern($field, $pattern, $message = null) {
        if (isset($this->data[$field]) && !preg_match($pattern, $this->data[$field])) {
            $this->addError($field, $message ?? "{$field} format is invalid");
        }
        return $this;
    }

    /**
     * Validate field is in array of values
     */
    public function in($field, $values, $message = null) {
        if (isset($this->data[$field]) && !in_array($this->data[$field], $values)) {
            $this->addError($field, $message ?? "{$field} is invalid");
        }
        return $this;
    }

    /**
     * Validate unique value in database
     */
    public function unique($field, $table, $column = null, $excludeId = null, $message = null) {
        $column = $column ?? $field;
        $value = $this->data[$field] ?? null;

        if ($value) {
            $sql = "SELECT COUNT(*) as count FROM {$table} WHERE {$column} = :value";
            $params = [':value' => $value];

            if ($excludeId) {
                $sql .= " AND id != :id";
                $params[':id'] = $excludeId;
            }

            $result = Database::fetchOne($sql, $params);
            if ($result->count > 0) {
                $this->addError($field, $message ?? "{$field} already exists");
            }
        }
        return $this;
    }

    /**
     * Add custom error
     */
    public function addError($field, $message) {
        $this->errors[$field][] = $message;
    }

    /**
     * Check if validation passed
     */
    public function passes() {
        return empty($this->errors);
    }

    /**
     * Check if validation failed
     */
    public function fails() {
        return !$this->passes();
    }

    /**
     * Get all errors
     */
    public function getErrors() {
        return $this->errors;
    }

    /**
     * Get errors for specific field
     */
    public function getError($field) {
        return $this->errors[$field] ?? [];
    }

    /**
     * Get first error message
     */
    public function getFirstError($field) {
        return $this->errors[$field][0] ?? '';
    }

    /**
     * Sanitize string
     */
    public static function sanitize($value) {
        return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Sanitize array of values
     */
    public static function sanitizeArray($array) {
        $sanitized = [];
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $sanitized[$key] = self::sanitizeArray($value);
            } else {
                $sanitized[$key] = self::sanitize($value);
            }
        }
        return $sanitized;
    }
}

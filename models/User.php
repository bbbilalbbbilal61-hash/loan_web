<?php
/**
 * User Model
 * Handles user authentication and management
 */

class User {
    /**
     * Find user by CNIC
     */
    public static function findByCNIC($cnic) {
        return Database::fetchOne(
            "SELECT * FROM users WHERE cnic = :cnic",
            [':cnic' => $cnic]
        );
    }

    /**
     * Find user by ID
     */
    public static function findById($id) {
        return Database::fetchOne(
            "SELECT * FROM users WHERE id = :id",
            [':id' => $id]
        );
    }

    /**
     * Find user by email
     */
    public static function findByEmail($email) {
        return Database::fetchOne(
            "SELECT * FROM users WHERE email = :email",
            [':email' => $email]
        );
    }

    /**
     * Create new user
     */
    public static function create($data) {
        // Hash password
        $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        unset($data['password']);
        unset($data['password_confirmation']);

        // Set timestamps
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        // Insert user
        return Database::insert('users', $data);
    }

    /**
     * Update user
     */
    public static function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');

        return Database::update(
            'users',
            $data,
            'id = :id',
            [':id' => $id]
        );
    }

    /**
     * Verify password
     */
    public static function verifyPassword($cnic, $password) {
        $user = self::findByCNIC($cnic);

        if ($user && password_verify($password, $user->password_hash)) {
            return $user;
        }

        return false;
    }

    /**
     * Check if CNIC exists
     */
    public static function cnicExists($cnic, $excludeId = null) {
        $sql = "SELECT COUNT(*) as count FROM users WHERE cnic = :cnic";
        $params = [':cnic' => $cnic];

        if ($excludeId) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }

        $result = Database::fetchOne($sql, $params);
        return $result->count > 0;
    }

    /**
     * Check if email exists
     */
    public static function emailExists($email, $excludeId = null) {
        $sql = "SELECT COUNT(*) as count FROM users WHERE email = :email";
        $params = [':email' => $email];

        if ($excludeId) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }

        $result = Database::fetchOne($sql, $params);
        return $result->count > 0;
    }

    /**
     * Update last login
     */
    public static function updateLastLogin($id) {
        return Database::update(
            'users',
            ['updated_at' => date('Y-m-d H:i:s')],
            'id = :id',
            [':id' => $id]
        );
    }

    /**
     * Get all users (for admin)
     */
    public static function getAll($limit = 50, $offset = 0) {
        return Database::fetchAll(
            "SELECT * FROM users ORDER BY created_at DESC LIMIT :limit OFFSET :offset",
            [':limit' => $limit, ':offset' => $offset]
        );
    }

    /**
     * Count total users
     */
    public static function count() {
        $result = Database::fetchOne("SELECT COUNT(*) as count FROM users");
        return $result->count;
    }

    /**
     * Update user status
     */
    public static function updateStatus($id, $status) {
        $validStatuses = ['active', 'inactive', 'blocked'];

        if (!in_array($status, $validStatuses)) {
            return false;
        }

        return Database::update(
            'users',
            ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')],
            'id = :id',
            [':id' => $id]
        );
    }

    /**
     * Save registration data (JSON field for dynamic form data)
     */
    public static function saveRegistrationData($id, $formData) {
        $dbType = getenv('DB_TYPE');
        $jsonData = json_encode($formData);

        return Database::update(
            'users',
            ['registration_data' => $jsonData, 'updated_at' => date('Y-m-d H:i:s')],
            'id = :id',
            [':id' => $id]
        );
    }

    /**
     * Get registration data
     */
    public static function getRegistrationData($id) {
        $user = self::findById($id);

        if ($user && $user->registration_data) {
            return json_decode($user->registration_data, true);
        }

        return [];
    }
}

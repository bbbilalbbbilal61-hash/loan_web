<?php
/**
 * AdminUser Model
 * Handles admin authentication and management
 */

class AdminUser {
    /**
     * Find admin by username
     */
    public static function findByUsername($username) {
        return Database::fetchOne(
            "SELECT * FROM admin_users WHERE username = :username",
            [':username' => $username]
        );
    }

    /**
     * Find admin by ID
     */
    public static function findById($id) {
        return Database::fetchOne(
            "SELECT * FROM admin_users WHERE id = :id",
            [':id' => $id]
        );
    }

    /**
     * Find admin by email
     */
    public static function findByEmail($email) {
        return Database::fetchOne(
            "SELECT * FROM admin_users WHERE email = :email",
            [':email' => $email]
        );
    }

    /**
     * Verify admin credentials
     */
    public static function verifyCredentials($username, $password) {
        $admin = self::findByUsername($username);

        if ($admin && password_verify($password, $admin->password_hash)) {
            return $admin;
        }

        return false;
    }

    /**
     * Create new admin
     */
    public static function create($data) {
        $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        unset($data['password']);
        unset($data['password_confirmation']);

        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return Database::insert('admin_users', $data);
    }

    /**
     * Update admin
     */
    public static function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');

        return Database::update(
            'admin_users',
            $data,
            'id = :id',
            [':id' => $id]
        );
    }

    /**
     * Update password
     */
    public static function updatePassword($id, $newPassword) {
        return self::update($id, [
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);
    }

    /**
     * Update last login timestamp
     */
    public static function updateLastLogin($id) {
        return Database::update(
            'admin_users',
            ['last_login' => date('Y-m-d H:i:s')],
            'id = :id',
            [':id' => $id]
        );
    }

    /**
     * Get all admins
     */
    public static function getAll() {
        return Database::fetchAll(
            "SELECT * FROM admin_users ORDER BY created_at DESC"
        );
    }

    /**
     * Check if username exists
     */
    public static function usernameExists($username, $excludeId = null) {
        $sql = "SELECT COUNT(*) as count FROM admin_users WHERE username = :username";
        $params = [':username' => $username];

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
        $sql = "SELECT COUNT(*) as count FROM admin_users WHERE email = :email";
        $params = [':email' => $email];

        if ($excludeId) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }

        $result = Database::fetchOne($sql, $params);
        return $result->count > 0;
    }

    /**
     * Update status
     */
    public static function updateStatus($id, $status) {
        $validStatuses = ['active', 'inactive'];

        if (!in_array($status, $validStatuses)) {
            return false;
        }

        return self::update($id, ['is_active' => ($status === 'active')]);
    }
}

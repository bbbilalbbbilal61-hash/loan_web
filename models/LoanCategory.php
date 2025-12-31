<?php
/**
 * LoanCategory Model
 */

class LoanCategory {
    /**
     * Get all categories
     */
    public static function getAll($activeOnly = false) {
        $sql = "SELECT * FROM loan_categories";

        if ($activeOnly) {
            $sql .= " WHERE is_active = TRUE";
        }

        $sql .= " ORDER BY display_order ASC";

        return Database::fetchAll($sql);
    }

    /**
     * Find category by ID
     */
    public static function findById($id) {
        return Database::fetchOne(
            "SELECT * FROM loan_categories WHERE id = :id",
            [':id' => $id]
        );
    }

    /**
     * Create category
     */
    public static function create($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return Database::insert('loan_categories', $data);
    }

    /**
     * Update category
     */
    public static function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');

        return Database::update(
            'loan_categories',
            $data,
            'id = :id',
            [':id' => $id]
        );
    }

    /**
     * Delete category
     */
    public static function delete($id) {
        return Database::delete('loan_categories', 'id = :id', [':id' => $id]);
    }

    /**
     * Count categories
     */
    public static function count() {
        $result = Database::fetchOne("SELECT COUNT(*) as count FROM loan_categories");
        return $result->count;
    }
}

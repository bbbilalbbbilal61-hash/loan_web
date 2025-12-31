<?php
/**
 * LoanPlan Model
 */

class LoanPlan {
    /**
     * Get all plans
     */
    public static function getAll($activeOnly = false) {
        $sql = "SELECT lp.*, lc.name_en as category_name_en, lc.name_ur as category_name_ur
                FROM loan_plans lp
                JOIN loan_categories lc ON lp.category_id = lc.id";

        if ($activeOnly) {
            $sql .= " WHERE lp.is_active = TRUE AND lc.is_active = TRUE";
        }

        $sql .= " ORDER BY lc.display_order, lp.id";

        return Database::fetchAll($sql);
    }

    /**
     * Get plans by category
     */
    public static function getByCategory($categoryId, $activeOnly = true) {
        $sql = "SELECT * FROM loan_plans WHERE category_id = :category_id";

        if ($activeOnly) {
            $sql .= " AND is_active = TRUE";
        }

        return Database::fetchAll($sql, [':category_id' => $categoryId]);
    }

    /**
     * Find plan by ID
     */
    public static function findById($id) {
        return Database::fetchOne(
            "SELECT * FROM loan_plans WHERE id = :id",
            [':id' => $id]
        );
    }

    /**
     * Create plan
     */
    public static function create($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return Database::insert('loan_plans', $data);
    }

    /**
     * Update plan
     */
    public static function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');

        return Database::update(
            'loan_plans',
            $data,
            'id = :id',
            [':id' => $id]
        );
    }

    /**
     * Delete plan
     */
    public static function delete($id) {
        return Database::delete('loan_plans', 'id = :id', [':id' => $id]);
    }

    /**
     * Count plans
     */
    public static function count() {
        $result = Database::fetchOne("SELECT COUNT(*) as count FROM loan_plans");
        return $result->count;
    }
}

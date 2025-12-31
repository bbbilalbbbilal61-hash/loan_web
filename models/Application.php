<?php
/**
 * Application Model
 * Manages loan applications
 */

class Application {
    public static function getAll($limit = 50, $offset = 0) {
        return Database::fetchAll(
            "SELECT a.*, u.cnic, u.email, u.phone,
                    lc.name_en as category_name_en, lc.name_ur as category_name_ur,
                    lp.plan_name_en, lp.plan_name_ur
             FROM applications a
             JOIN users u ON a.user_id = u.id
             JOIN loan_categories lc ON a.category_id = lc.id
             JOIN loan_plans lp ON a.plan_id = lp.id
             ORDER BY a.created_at DESC
             LIMIT :limit OFFSET :offset",
            [':limit' => $limit, ':offset' => $offset]
        );
    }

    public static function findById($id) {
        return Database::fetchOne(
            "SELECT a.*, u.cnic, u.email, u.phone,
                    lc.name_en as category_name_en, lc.name_ur as category_name_ur,
                    lp.plan_name_en, lp.plan_name_ur, lp.min_amount, lp.max_amount, lp.duration_months
             FROM applications a
             JOIN users u ON a.user_id = u.id
             JOIN loan_categories lc ON a.category_id = lc.id
             JOIN loan_plans lp ON a.plan_id = lp.id
             WHERE a.id = :id",
            [':id' => $id]
        );
    }

    public static function create($data) {
        $data['application_number'] = self::generateApplicationNumber();
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return Database::insert('applications', $data);
    }

    public static function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return Database::update('applications', $data, 'id = :id', [':id' => $id]);
    }

    public static function updateStatus($id, $status, $adminId, $remarks = null) {
        return self::update($id, [
            'status' => $status,
            'reviewed_at' => date('Y-m-d H:i:s'),
            'reviewed_by' => $adminId,
            'admin_remarks' => $remarks
        ]);
    }

    private static function generateApplicationNumber() {
        $year = date('Y');
        $result = Database::fetchOne(
            "SELECT MAX(id) as max_id FROM applications"
        );
        $nextId = ($result->max_id ?? 0) + 1;
        return sprintf("SPFND-%s-%05d", $year, $nextId);
    }

    public static function count() {
        $result = Database::fetchOne("SELECT COUNT(*) as count FROM applications");
        return $result->count;
    }

    public static function countByStatus($status) {
        $result = Database::fetchOne(
            "SELECT COUNT(*) as count FROM applications WHERE status = :status",
            [':status' => $status]
        );
        return $result->count;
    }
}

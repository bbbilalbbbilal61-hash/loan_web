<?php
/**
 * LandingContent Model
 * Manages landing page sections
 */

class LandingContent {
    /**
     * Get all sections
     */
    public static function getAll($activeOnly = false) {
        $sql = "SELECT * FROM landing_sections";

        if ($activeOnly) {
            $sql .= " WHERE is_active = TRUE";
        }

        $sql .= " ORDER BY display_order ASC";

        return Database::fetchAll($sql);
    }

    /**
     * Find section by ID
     */
    public static function findById($id) {
        return Database::fetchOne(
            "SELECT * FROM landing_sections WHERE id = :id",
            [':id' => $id]
        );
    }

    /**
     * Find section by key
     */
    public static function findByKey($key) {
        return Database::fetchOne(
            "SELECT * FROM landing_sections WHERE section_key = :key",
            [':key' => $key]
        );
    }

    /**
     * Create section
     */
    public static function create($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return Database::insert('landing_sections', $data);
    }

    /**
     * Update section
     */
    public static function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');

        return Database::update(
            'landing_sections',
            $data,
            'id = :id',
            [':id' => $id]
        );
    }

    /**
     * Delete section
     */
    public static function delete($id) {
        return Database::delete('landing_sections', 'id = :id', [':id' => $id]);
    }

    /**
     * Toggle active status
     */
    public static function toggleActive($id) {
        $section = self::findById($id);
        if ($section) {
            return self::update($id, ['is_active' => !$section->is_active]);
        }
        return false;
    }
}

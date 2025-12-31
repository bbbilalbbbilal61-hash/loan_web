<?php
/**
 * HeroImage Model
 * Manages hero slider images
 */

class HeroImage {
    /**
     * Get all hero images
     */
    public static function getAll($activeOnly = false) {
        $sql = "SELECT * FROM hero_images";

        if ($activeOnly) {
            $sql .= " WHERE is_active = TRUE";
        }

        $sql .= " ORDER BY display_order ASC";

        return Database::fetchAll($sql);
    }

    /**
     * Get single hero image by ID
     */
    public static function findById($id) {
        return Database::fetchOne(
            "SELECT * FROM hero_images WHERE id = :id",
            [':id' => $id]
        );
    }

    /**
     * Create new hero image
     */
    public static function create($data) {
        return Database::insert('hero_images', $data);
    }

    /**
     * Update hero image
     */
    public static function update($id, $data) {
        return Database::update(
            'hero_images',
            $data,
            'id = :id',
            [':id' => $id]
        );
    }

    /**
     * Delete hero image
     */
    public static function delete($id) {
        return Database::delete('hero_images', 'id = :id', [':id' => $id]);
    }

    /**
     * Toggle active status
     */
    public static function toggleActive($id) {
        $image = self::findById($id);
        if ($image) {
            return self::update($id, [
                'is_active' => !$image->is_active
            ]);
        }
        return false;
    }

    /**
     * Get next display order
     */
    public static function getNextOrder() {
        $result = Database::fetchOne(
            "SELECT MAX(display_order) as max_order FROM hero_images"
        );
        return ($result->max_order ?? 0) + 1;
    }

    /**
     * Reorder images
     */
    public static function reorder($imageId, $newOrder) {
        return self::update($imageId, ['display_order' => $newOrder]);
    }

    /**
     * Get total count
     */
    public static function count() {
        $result = Database::fetchOne("SELECT COUNT(*) as count FROM hero_images");
        return $result->count ?? 0;
    }
}

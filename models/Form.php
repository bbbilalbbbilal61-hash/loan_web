<?php
/**
 * Form Model
 * Manages dynamic forms
 */

class Form {
    /**
     * Get all forms
     */
    public static function getAll() {
        return Database::fetchAll(
            "SELECT * FROM forms ORDER BY created_at DESC"
        );
    }

    /**
     * Get form by type
     */
    public static function getByType($type, $activeOnly = true) {
        $sql = "SELECT * FROM forms WHERE form_type = :type";

        if ($activeOnly) {
            $sql .= " AND is_active = TRUE";
        }

        $sql .= " ORDER BY created_at DESC LIMIT 1";

        return Database::fetchOne($sql, [':type' => $type]);
    }

    /**
     * Find form by ID
     */
    public static function findById($id) {
        return Database::fetchOne(
            "SELECT * FROM forms WHERE id = :id",
            [':id' => $id]
        );
    }

    /**
     * Create form
     */
    public static function create($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return Database::insert('forms', $data);
    }

    /**
     * Update form
     */
    public static function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');

        return Database::update(
            'forms',
            $data,
            'id = :id',
            [':id' => $id]
        );
    }

    /**
     * Delete form (and all related steps/fields via CASCADE)
     */
    public static function delete($id) {
        return Database::delete('forms', 'id = :id', [':id' => $id]);
    }

    /**
     * Get form with steps
     */
    public static function getWithSteps($formId) {
        $form = self::findById($formId);

        if ($form && $form->is_multi_step) {
            $form->steps = Database::fetchAll(
                "SELECT * FROM form_steps WHERE form_id = :form_id ORDER BY step_number ASC",
                [':form_id' => $formId]
            );
        }

        return $form;
    }

    /**
     * Get complete form structure (form + steps + fields)
     */
    public static function getFullStructure($formId) {
        $form = self::getWithSteps($formId);

        if (!$form) {
            return null;
        }

        if ($form->is_multi_step && isset($form->steps)) {
            // Multi-step form
            foreach ($form->steps as $step) {
                $step->fields = Database::fetchAll(
                    "SELECT * FROM form_fields WHERE step_id = :step_id ORDER BY display_order ASC",
                    [':step_id' => $step->id]
                );
            }
        } else {
            // Single-step form
            $form->fields = Database::fetchAll(
                "SELECT * FROM form_fields WHERE form_id = :form_id AND step_id IS NULL ORDER BY display_order ASC",
                [':form_id' => $formId]
            );
        }

        return $form;
    }

    /**
     * Toggle active status
     */
    public static function toggleActive($id) {
        $form = self::findById($id);
        if ($form) {
            return self::update($id, ['is_active' => !$form->is_active]);
        }
        return false;
    }

    /**
     * Count forms
     */
    public static function count() {
        $result = Database::fetchOne("SELECT COUNT(*) as count FROM forms");
        return $result->count;
    }
}

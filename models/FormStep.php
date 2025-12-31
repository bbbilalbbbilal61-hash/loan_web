<?php
/**
 * FormStep Model
 * Manages multi-step form structure
 */

class FormStep {
    /**
     * Get steps by form ID
     */
    public static function getByFormId($formId) {
        return Database::fetchAll(
            "SELECT * FROM form_steps WHERE form_id = :form_id ORDER BY step_number ASC",
            [':form_id' => $formId]
        );
    }

    /**
     * Find step by ID
     */
    public static function findById($id) {
        return Database::fetchOne(
            "SELECT * FROM form_steps WHERE id = :id",
            [':id' => $id]
        );
    }

    /**
     * Create step
     */
    public static function create($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return Database::insert('form_steps', $data);
    }

    /**
     * Update step
     */
    public static function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');

        return Database::update(
            'form_steps',
            $data,
            'id = :id',
            [':id' => $id]
        );
    }

    /**
     * Delete step
     */
    public static function delete($id) {
        return Database::delete('form_steps', 'id = :id', [':id' => $id]);
    }

    /**
     * Get next step number for form
     */
    public static function getNextStepNumber($formId) {
        $result = Database::fetchOne(
            "SELECT MAX(step_number) as max_step FROM form_steps WHERE form_id = :form_id",
            [':form_id' => $formId]
        );

        return ($result->max_step ?? 0) + 1;
    }

    /**
     * Get next display order for form
     */
    public static function getNextOrder($formId) {
        $result = Database::fetchOne(
            "SELECT MAX(display_order) as max_order FROM form_steps WHERE form_id = :form_id",
            [':form_id' => $formId]
        );

        return ($result->max_order ?? 0) + 1;
    }
}

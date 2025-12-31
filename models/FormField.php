<?php
/**
 * FormField Model
 * Manages dynamic form fields
 */

class FormField {
    /**
     * Get fields by form ID
     */
    public static function getByFormId($formId) {
        return Database::fetchAll(
            "SELECT * FROM form_fields WHERE form_id = :form_id AND step_id IS NULL ORDER BY display_order ASC",
            [':form_id' => $formId]
        );
    }

    /**
     * Get fields by step ID
     */
    public static function getByStepId($stepId) {
        return Database::fetchAll(
            "SELECT * FROM form_fields WHERE step_id = :step_id ORDER BY display_order ASC",
            [':step_id' => $stepId]
        );
    }

    /**
     * Find field by ID
     */
    public static function findById($id) {
        return Database::fetchOne(
            "SELECT * FROM form_fields WHERE id = :id",
            [':id' => $id]
        );
    }

    /**
     * Create field
     */
    public static function create($data) {
        // Convert validation_rules and options to JSON if array
        if (isset($data['validation_rules']) && is_array($data['validation_rules'])) {
            $data['validation_rules'] = json_encode($data['validation_rules']);
        }

        if (isset($data['options']) && is_array($data['options'])) {
            $data['options'] = json_encode($data['options']);
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return Database::insert('form_fields', $data);
    }

    /**
     * Update field
     */
    public static function update($id, $data) {
        // Convert validation_rules and options to JSON if array
        if (isset($data['validation_rules']) && is_array($data['validation_rules'])) {
            $data['validation_rules'] = json_encode($data['validation_rules']);
        }

        if (isset($data['options']) && is_array($data['options'])) {
            $data['options'] = json_encode($data['options']);
        }

        $data['updated_at'] = date('Y-m-d H:i:s');

        return Database::update(
            'form_fields',
            $data,
            'id = :id',
            [':id' => $id]
        );
    }

    /**
     * Delete field
     */
    public static function delete($id) {
        return Database::delete('form_fields', 'id = :id', [':id' => $id]);
    }

    /**
     * Get next display order
     */
    public static function getNextOrder($formId, $stepId = null) {
        return self::getNextDisplayOrder($formId, $stepId);
    }

    /**
     * Get next display order (alias)
     */
    public static function getNextDisplayOrder($formId, $stepId = null) {
        if ($stepId) {
            $result = Database::fetchOne(
                "SELECT MAX(display_order) as max_order FROM form_fields WHERE step_id = :step_id",
                [':step_id' => $stepId]
            );
        } else {
            $result = Database::fetchOne(
                "SELECT MAX(display_order) as max_order FROM form_fields WHERE form_id = :form_id AND step_id IS NULL",
                [':form_id' => $formId]
            );
        }

        return ($result->max_order ?? 0) + 1;
    }

    /**
     * Parse validation rules from JSON
     */
    public static function parseValidationRules($field) {
        if (is_string($field->validation_rules)) {
            return json_decode($field->validation_rules, true) ?? [];
        }
        return $field->validation_rules ?? [];
    }

    /**
     * Parse options from JSON
     */
    public static function parseOptions($field) {
        if (is_string($field->options)) {
            return json_decode($field->options, true) ?? [];
        }
        return $field->options ?? [];
    }
}

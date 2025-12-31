<?php
/**
 * ApplicationData Model
 * Manages dynamic form submission data (EAV pattern)
 */

class ApplicationData {
    public static function save($applicationId, $fieldId, $value) {
        // Check if already exists
        $existing = Database::fetchOne(
            "SELECT id FROM application_data WHERE application_id = :app_id AND field_id = :field_id",
            [':app_id' => $applicationId, ':field_id' => $fieldId]
        );

        if ($existing) {
            return Database::update(
                'application_data',
                ['field_value' => $value, 'updated_at' => date('Y-m-d H:i:s')],
                'id = :id',
                [':id' => $existing->id]
            );
        } else {
            return Database::insert('application_data', [
                'application_id' => $applicationId,
                'field_id' => $fieldId,
                'field_value' => $value,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
    }

    public static function getByApplication($applicationId) {
        return Database::fetchAll(
            "SELECT ad.*, ff.field_name, ff.label_en, ff.label_ur, ff.field_type
             FROM application_data ad
             JOIN form_fields ff ON ad.field_id = ff.id
             WHERE ad.application_id = :app_id
             ORDER BY ff.display_order",
            [':app_id' => $applicationId]
        );
    }

    public static function getAsArray($applicationId) {
        $data = self::getByApplication($applicationId);
        $result = [];

        foreach ($data as $item) {
            $result[$item->field_name] = $item->field_value;
        }

        return $result;
    }
}

<?php
/**
 * Document Model
 * Manages uploaded documents
 */

class Document {
    public static function create($data) {
        $data['uploaded_at'] = date('Y-m-d H:i:s');
        return Database::insert('documents', $data);
    }

    public static function getByApplication($applicationId) {
        return Database::fetchAll(
            "SELECT d.*, ff.label_en, ff.label_ur
             FROM documents d
             JOIN form_fields ff ON d.field_id = ff.id
             WHERE d.application_id = :app_id",
            [':app_id' => $applicationId]
        );
    }

    public static function findById($id) {
        return Database::fetchOne(
            "SELECT * FROM documents WHERE id = :id",
            [':id' => $id]
        );
    }

    public static function delete($id) {
        return Database::delete('documents', 'id = :id', [':id' => $id]);
    }
}

<?php
/**
 * Setting Model
 */

class Setting {
    public static function get($key, $default = null) {
        $result = Database::fetchOne(
            "SELECT setting_value FROM settings WHERE setting_key = :key",
            [':key' => $key]
        );

        return $result ? $result->setting_value : $default;
    }

    public static function set($key, $value, $type = 'text') {
        $existing = Database::fetchOne(
            "SELECT id FROM settings WHERE setting_key = :key",
            [':key' => $key]
        );

        if ($existing) {
            return Database::update(
                'settings',
                ['setting_value' => $value, 'updated_at' => date('Y-m-d H:i:s')],
                'setting_key = :key',
                [':key' => $key]
            );
        } else {
            return Database::insert('settings', [
                'setting_key' => $key,
                'setting_value' => $value,
                'setting_type' => $type,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
    }

    public static function getAll() {
        return Database::fetchAll("SELECT * FROM settings ORDER BY setting_key");
    }
}

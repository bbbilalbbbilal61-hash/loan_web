<?php
/**
 * Language Class
 * Bilingual support (English/Urdu) with RTL handling
 */

class Language {
    /**
     * Set current language
     */
    public static function setLanguage($lang) {
        $lang = in_array($lang, ['en', 'ur']) ? $lang : 'en';
        Session::set('language', $lang);
    }

    /**
     * Get current language
     */
    public static function getCurrentLanguage() {
        return Session::get('language', 'en');
    }

    /**
     * Check if current language is RTL
     */
    public static function isRTL() {
        return self::getCurrentLanguage() === 'ur';
    }

    /**
     * Get text direction
     */
    public static function getDirection() {
        return self::isRTL() ? 'rtl' : 'ltr';
    }

    /**
     * Get language name
     */
    public static function getLanguageName() {
        $names = [
            'en' => 'English',
            'ur' => 'اردو'
        ];
        return $names[self::getCurrentLanguage()] ?? 'English';
    }

    /**
     * Toggle language
     */
    public static function toggleLanguage() {
        $current = self::getCurrentLanguage();
        $new = ($current === 'en') ? 'ur' : 'en';
        self::setLanguage($new);
        return $new;
    }

    /**
     * Get bilingual text
     * Returns text in current language from object/array with _en and _ur properties
     */
    public static function getText($item, $field) {
        $lang = self::getCurrentLanguage();
        $fieldName = $field . '_' . $lang;

        if (is_object($item)) {
            return $item->$fieldName ?? $item->{$field . '_en'} ?? '';
        } elseif (is_array($item)) {
            return $item[$fieldName] ?? $item[$field . '_en'] ?? '';
        }

        return '';
    }

    /**
     * Common translations
     */
    private static $translations = [
        'en' => [
            'welcome' => 'Welcome',
            'login' => 'Login',
            'register' => 'Register',
            'logout' => 'Logout',
            'submit' => 'Submit',
            'cancel' => 'Cancel',
            'save' => 'Save',
            'delete' => 'Delete',
            'edit' => 'Edit',
            'view' => 'View',
            'back' => 'Back',
            'next' => 'Next',
            'previous' => 'Previous',
            'search' => 'Search',
            'required' => 'Required',
            'optional' => 'Optional',
            'loading' => 'Loading...',
            'success' => 'Success',
            'error' => 'Error',
            'warning' => 'Warning',
            'info' => 'Information',
            'confirm' => 'Are you sure?',
            'yes' => 'Yes',
            'no' => 'No',
        ],
        'ur' => [
            'welcome' => 'خوش آمدید',
            'login' => 'لاگ ان',
            'register' => 'رجسٹر',
            'logout' => 'لاگ آؤٹ',
            'submit' => 'جمع کرائیں',
            'cancel' => 'منسوخ کریں',
            'save' => 'محفوظ کریں',
            'delete' => 'حذف کریں',
            'edit' => 'ترمیم',
            'view' => 'دیکھیں',
            'back' => 'واپس',
            'next' => 'اگلا',
            'previous' => 'پچھلا',
            'search' => 'تلاش کریں',
            'required' => 'ضروری',
            'optional' => 'اختیاری',
            'loading' => 'لوڈ ہو رہا ہے...',
            'success' => 'کامیابی',
            'error' => 'خرابی',
            'warning' => 'انتباہ',
            'info' => 'معلومات',
            'confirm' => 'کیا آپ کو یقین ہے؟',
            'yes' => 'ہاں',
            'no' => 'نہیں',
        ]
    ];

    /**
     * Translate common string
     */
    public static function translate($key) {
        $lang = self::getCurrentLanguage();
        return self::$translations[$lang][$key] ?? $key;
    }

    /**
     * Alias for translate
     */
    public static function t($key) {
        return self::translate($key);
    }
}

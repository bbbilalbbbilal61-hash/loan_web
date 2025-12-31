<?php
/**
 * Language Controller
 * Handles language switching
 */

class LanguageController {
    /**
     * Switch language
     */
    public function switch() {
        Language::toggleLanguage();

        // Redirect back to previous page
        $referer = $_SERVER['HTTP_REFERER'] ?? baseUrl('/');
        redirect($referer);
    }
}

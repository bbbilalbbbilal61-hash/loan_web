<?php
/**
 * FileUpload Class
 * Secure file upload handler with validation
 */

class FileUpload {
    private $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/svg+xml', 'application/pdf'];
    private $maxFileSize;
    private $uploadDir;
    private $errors = [];

    public function __construct($uploadDir = null) {
        $config = require __DIR__ . '/../config/app.php';
        $this->maxFileSize = $config['max_file_size'];
        $this->uploadDir = $uploadDir ?? __DIR__ . '/../public/uploads/documents/';

        // Ensure upload directory exists
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    /**
     * Upload file with security validation
     */
    public function upload($file, $subfolder = '') {
        // Check if file was uploaded
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            $this->errors[] = 'No file uploaded';
            return false;
        }

        // Check file size
        if ($file['size'] > $this->maxFileSize) {
            $sizeMB = round($this->maxFileSize / 1048576, 2);
            $this->errors[] = "File size exceeds maximum allowed ({$sizeMB}MB)";
            return false;
        }

        // Check MIME type (actual file content, not just extension)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $this->allowedMimeTypes)) {
            $this->errors[] = 'Invalid file type. Only JPG, PNG, and PDF files are allowed';
            return false;
        }

        // Generate secure filename
        $extension = $this->getExtensionFromMime($mimeType);
        $hashedName = hash('sha256', uniqid() . $file['name'] . time()) . '.' . $extension;

        // Create subfolder if specified
        $targetDir = $this->uploadDir;
        if ($subfolder) {
            $targetDir .= rtrim($subfolder, '/') . '/';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
        }

        // Move uploaded file
        $destination = $targetDir . $hashedName;
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $this->errors[] = 'Failed to move uploaded file';
            return false;
        }

        // Return file information with success flag
        return [
            'success' => true,
            'path' => '/uploads/' . ($subfolder ? $subfolder . '/' : '') . $hashedName,
            'original_name' => $file['name'],
            'stored_name' => $hashedName,
            'file_path' => ($subfolder ? $subfolder . '/' : '') . $hashedName,
            'mime_type' => $mimeType,
            'size' => $file['size']
        ];
    }

    /**
     * Delete uploaded file
     */
    public function delete($filePath) {
        $fullPath = $this->uploadDir . $filePath;
        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }
        return false;
    }

    /**
     * Get extension from MIME type
     */
    private function getExtensionFromMime($mimeType) {
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/jpg' => 'jpg',
            'image/png' => 'png',
            'image/svg+xml' => 'svg',
            'application/pdf' => 'pdf'
        ];
        return $extensions[$mimeType] ?? 'bin';
    }

    /**
     * Validate file
     */
    public function validate($file) {
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            $this->errors[] = 'No file uploaded';
            return false;
        }

        if ($file['size'] > $this->maxFileSize) {
            $sizeMB = round($this->maxFileSize / 1048576, 2);
            $this->errors[] = "File size exceeds maximum allowed ({$sizeMB}MB)";
            return false;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $this->allowedMimeTypes)) {
            $this->errors[] = 'Invalid file type';
            return false;
        }

        return true;
    }

    /**
     * Get errors
     */
    public function getErrors() {
        return $this->errors;
    }

    /**
     * Check if has errors
     */
    public function hasErrors() {
        return !empty($this->errors);
    }

    /**
     * Get first error
     */
    public function getFirstError() {
        return $this->errors[0] ?? '';
    }
}

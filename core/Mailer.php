<?php
/**
 * Mailer Class - SMTP Email Handler
 * Handles sending emails via SMTP with template support
 */

class Mailer {
    private $smtpHost;
    private $smtpPort;
    private $smtpUser;
    private $smtpPass;
    private $smtpSecure; // tls or ssl
    private $fromEmail;
    private $fromName;
    private $isEnabled;
    private $debugMode;

    private $to = [];
    private $cc = [];
    private $bcc = [];
    private $subject = '';
    private $body = '';
    private $altBody = '';
    private $attachments = [];
    private $replyTo = [];
    private $headers = [];

    private $lastError = '';

    /**
     * Constructor - Load SMTP settings
     */
    public function __construct() {
        $this->loadSettings();
    }

    /**
     * Load SMTP settings from database or config
     */
    private function loadSettings() {
        // Try to load from database first
        try {
            $db = Database::getInstance();
            $settings = $db->query("SELECT setting_key, setting_value FROM settings WHERE setting_key LIKE 'smtp_%' OR setting_key LIKE 'email_%'")->fetchAll(PDO::FETCH_KEY_PAIR);

            $this->smtpHost = $settings['smtp_host'] ?? '';
            $this->smtpPort = (int)($settings['smtp_port'] ?? 587);
            $this->smtpUser = $settings['smtp_username'] ?? '';
            $this->smtpPass = $settings['smtp_password'] ?? '';
            $this->smtpSecure = $settings['smtp_encryption'] ?? 'tls';
            $this->fromEmail = $settings['email_from_address'] ?? '';
            $this->fromName = $settings['email_from_name'] ?? 'S.P Foundation';
            $this->isEnabled = ($settings['email_enabled'] ?? '0') === '1';
            $this->debugMode = ($settings['smtp_debug'] ?? '0') === '1';
        } catch (Exception $e) {
            // Fallback to config file
            $config = $this->getConfigSettings();
            $this->smtpHost = $config['smtp_host'] ?? '';
            $this->smtpPort = (int)($config['smtp_port'] ?? 587);
            $this->smtpUser = $config['smtp_username'] ?? '';
            $this->smtpPass = $config['smtp_password'] ?? '';
            $this->smtpSecure = $config['smtp_encryption'] ?? 'tls';
            $this->fromEmail = $config['email_from_address'] ?? '';
            $this->fromName = $config['email_from_name'] ?? 'S.P Foundation';
            $this->isEnabled = $config['email_enabled'] ?? false;
            $this->debugMode = $config['smtp_debug'] ?? false;
        }
    }

    /**
     * Get config settings from file
     */
    private function getConfigSettings() {
        $configFile = __DIR__ . '/../config/email.php';
        if (file_exists($configFile)) {
            return require $configFile;
        }
        return [];
    }

    /**
     * Set recipient
     */
    public function to($email, $name = '') {
        $this->to[] = ['email' => $email, 'name' => $name];
        return $this;
    }

    /**
     * Set CC
     */
    public function cc($email, $name = '') {
        $this->cc[] = ['email' => $email, 'name' => $name];
        return $this;
    }

    /**
     * Set BCC
     */
    public function bcc($email, $name = '') {
        $this->bcc[] = ['email' => $email, 'name' => $name];
        return $this;
    }

    /**
     * Set Reply-To
     */
    public function replyTo($email, $name = '') {
        $this->replyTo = ['email' => $email, 'name' => $name];
        return $this;
    }

    /**
     * Set subject
     */
    public function subject($subject) {
        $this->subject = $subject;
        return $this;
    }

    /**
     * Set HTML body
     */
    public function body($body) {
        $this->body = $body;
        return $this;
    }

    /**
     * Set plain text body
     */
    public function altBody($text) {
        $this->altBody = $text;
        return $this;
    }

    /**
     * Add attachment
     */
    public function attach($filePath, $fileName = '') {
        if (file_exists($filePath)) {
            $this->attachments[] = [
                'path' => $filePath,
                'name' => $fileName ?: basename($filePath)
            ];
        }
        return $this;
    }

    /**
     * Load and render email template
     */
    public function template($templateName, $data = []) {
        $templatePath = __DIR__ . '/../views/emails/' . $templateName . '.php';

        if (!file_exists($templatePath)) {
            $this->lastError = "Email template not found: {$templateName}";
            return $this;
        }

        // Extract data for template
        extract($data);

        // Capture template output
        ob_start();
        include $templatePath;
        $content = ob_get_clean();

        // Wrap in base layout
        $this->body = $this->wrapInLayout($content, $data);

        // Generate plain text version
        $this->altBody = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $content));

        return $this;
    }

    /**
     * Wrap content in email layout
     */
    private function wrapInLayout($content, $data = []) {
        $layoutPath = __DIR__ . '/../views/emails/layouts/default.php';

        if (!file_exists($layoutPath)) {
            return $content;
        }

        extract($data);
        $emailContent = $content;

        ob_start();
        include $layoutPath;
        return ob_get_clean();
    }

    /**
     * Send email via SMTP
     */
    public function send() {
        if (!$this->isEnabled) {
            $this->lastError = 'Email sending is disabled';
            $this->logEmail('disabled');
            return false;
        }

        if (empty($this->to)) {
            $this->lastError = 'No recipient specified';
            return false;
        }

        if (empty($this->smtpHost) || empty($this->smtpUser)) {
            $this->lastError = 'SMTP settings not configured';
            return false;
        }

        try {
            // Use native PHP mail with SMTP or socket-based SMTP
            $result = $this->sendViaSMTP();

            if ($result) {
                $this->logEmail('sent');
                $this->reset();
                return true;
            } else {
                $this->logEmail('failed');
                return false;
            }
        } catch (Exception $e) {
            $this->lastError = $e->getMessage();
            $this->logEmail('error');
            return false;
        }
    }

    /**
     * Send email via SMTP socket
     */
    private function sendViaSMTP() {
        $port = $this->smtpPort;
        $host = $this->smtpSecure === 'ssl' ? 'ssl://' . $this->smtpHost : $this->smtpHost;

        // Open connection
        $socket = @fsockopen($host, $port, $errno, $errstr, 30);

        if (!$socket) {
            $this->lastError = "Could not connect to SMTP server: {$errstr} ({$errno})";
            return false;
        }

        // Set timeout
        stream_set_timeout($socket, 30);

        try {
            // Read greeting
            $this->getResponse($socket);

            // EHLO
            $this->sendCommand($socket, "EHLO " . gethostname());
            $response = $this->getResponse($socket);

            // STARTTLS if needed
            if ($this->smtpSecure === 'tls') {
                $this->sendCommand($socket, "STARTTLS");
                $this->getResponse($socket);

                // Enable TLS
                stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);

                // EHLO again after TLS
                $this->sendCommand($socket, "EHLO " . gethostname());
                $this->getResponse($socket);
            }

            // AUTH LOGIN
            $this->sendCommand($socket, "AUTH LOGIN");
            $this->getResponse($socket);

            // Username
            $this->sendCommand($socket, base64_encode($this->smtpUser));
            $this->getResponse($socket);

            // Password
            $this->sendCommand($socket, base64_encode($this->smtpPass));
            $response = $this->getResponse($socket);

            if (strpos($response, '235') === false && strpos($response, '250') === false) {
                throw new Exception('SMTP authentication failed');
            }

            // MAIL FROM
            $this->sendCommand($socket, "MAIL FROM:<{$this->fromEmail}>");
            $this->getResponse($socket);

            // RCPT TO
            foreach ($this->to as $recipient) {
                $this->sendCommand($socket, "RCPT TO:<{$recipient['email']}>");
                $this->getResponse($socket);
            }

            foreach ($this->cc as $recipient) {
                $this->sendCommand($socket, "RCPT TO:<{$recipient['email']}>");
                $this->getResponse($socket);
            }

            foreach ($this->bcc as $recipient) {
                $this->sendCommand($socket, "RCPT TO:<{$recipient['email']}>");
                $this->getResponse($socket);
            }

            // DATA
            $this->sendCommand($socket, "DATA");
            $this->getResponse($socket);

            // Build and send message
            $message = $this->buildMessage();
            fwrite($socket, $message);
            fwrite($socket, "\r\n.\r\n");
            $this->getResponse($socket);

            // QUIT
            $this->sendCommand($socket, "QUIT");

            fclose($socket);
            return true;

        } catch (Exception $e) {
            fclose($socket);
            $this->lastError = $e->getMessage();
            return false;
        }
    }

    /**
     * Send SMTP command
     */
    private function sendCommand($socket, $command) {
        fwrite($socket, $command . "\r\n");

        if ($this->debugMode) {
            error_log("SMTP >> " . $command);
        }
    }

    /**
     * Get SMTP response
     */
    private function getResponse($socket) {
        $response = '';
        while ($line = fgets($socket, 515)) {
            $response .= $line;
            if (substr($line, 3, 1) == ' ') break;
        }

        if ($this->debugMode) {
            error_log("SMTP << " . trim($response));
        }

        return $response;
    }

    /**
     * Build email message
     */
    private function buildMessage() {
        $boundary = md5(uniqid(time()));
        $headers = [];

        // From
        $headers[] = "From: {$this->fromName} <{$this->fromEmail}>";

        // To
        $toList = [];
        foreach ($this->to as $recipient) {
            $toList[] = $recipient['name'] ? "{$recipient['name']} <{$recipient['email']}>" : $recipient['email'];
        }
        $headers[] = "To: " . implode(', ', $toList);

        // CC
        if (!empty($this->cc)) {
            $ccList = [];
            foreach ($this->cc as $recipient) {
                $ccList[] = $recipient['name'] ? "{$recipient['name']} <{$recipient['email']}>" : $recipient['email'];
            }
            $headers[] = "Cc: " . implode(', ', $ccList);
        }

        // Reply-To
        if (!empty($this->replyTo)) {
            $headers[] = "Reply-To: {$this->replyTo['name']} <{$this->replyTo['email']}>";
        }

        // Subject
        $headers[] = "Subject: " . $this->encodeHeader($this->subject);

        // Date
        $headers[] = "Date: " . date('r');

        // Message ID
        $headers[] = "Message-ID: <" . md5(uniqid()) . "@" . $_SERVER['SERVER_NAME'] . ">";

        // MIME
        $headers[] = "MIME-Version: 1.0";

        // Content Type
        if (!empty($this->attachments)) {
            $headers[] = "Content-Type: multipart/mixed; boundary=\"{$boundary}\"";
        } else {
            $headers[] = "Content-Type: multipart/alternative; boundary=\"{$boundary}\"";
        }

        // Build body
        $body = "\r\n";

        if (!empty($this->attachments)) {
            // With attachments
            $altBoundary = md5(uniqid(time() . 'alt'));

            $body .= "--{$boundary}\r\n";
            $body .= "Content-Type: multipart/alternative; boundary=\"{$altBoundary}\"\r\n\r\n";

            // Plain text
            if ($this->altBody) {
                $body .= "--{$altBoundary}\r\n";
                $body .= "Content-Type: text/plain; charset=UTF-8\r\n";
                $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
                $body .= chunk_split(base64_encode($this->altBody)) . "\r\n";
            }

            // HTML
            $body .= "--{$altBoundary}\r\n";
            $body .= "Content-Type: text/html; charset=UTF-8\r\n";
            $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
            $body .= chunk_split(base64_encode($this->body)) . "\r\n";
            $body .= "--{$altBoundary}--\r\n\r\n";

            // Attachments
            foreach ($this->attachments as $attachment) {
                $content = file_get_contents($attachment['path']);
                $encoded = chunk_split(base64_encode($content));
                $mime = mime_content_type($attachment['path']);

                $body .= "--{$boundary}\r\n";
                $body .= "Content-Type: {$mime}; name=\"{$attachment['name']}\"\r\n";
                $body .= "Content-Transfer-Encoding: base64\r\n";
                $body .= "Content-Disposition: attachment; filename=\"{$attachment['name']}\"\r\n\r\n";
                $body .= $encoded . "\r\n";
            }

            $body .= "--{$boundary}--";
        } else {
            // Without attachments
            // Plain text
            if ($this->altBody) {
                $body .= "--{$boundary}\r\n";
                $body .= "Content-Type: text/plain; charset=UTF-8\r\n";
                $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
                $body .= chunk_split(base64_encode($this->altBody)) . "\r\n";
            }

            // HTML
            $body .= "--{$boundary}\r\n";
            $body .= "Content-Type: text/html; charset=UTF-8\r\n";
            $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
            $body .= chunk_split(base64_encode($this->body)) . "\r\n";

            $body .= "--{$boundary}--";
        }

        return implode("\r\n", $headers) . $body;
    }

    /**
     * Encode header for UTF-8
     */
    private function encodeHeader($text) {
        if (preg_match('/[^\x20-\x7E]/', $text)) {
            return '=?UTF-8?B?' . base64_encode($text) . '?=';
        }
        return $text;
    }

    /**
     * Log email to database
     */
    private function logEmail($status) {
        try {
            $db = Database::getInstance();
            $db->query(
                "INSERT INTO email_logs (recipient, subject, status, error_message, created_at) VALUES (?, ?, ?, ?, NOW())",
                [
                    $this->to[0]['email'] ?? 'unknown',
                    $this->subject,
                    $status,
                    $this->lastError
                ]
            );
        } catch (Exception $e) {
            // Silently fail if logging fails
        }
    }

    /**
     * Reset mailer for reuse
     */
    public function reset() {
        $this->to = [];
        $this->cc = [];
        $this->bcc = [];
        $this->subject = '';
        $this->body = '';
        $this->altBody = '';
        $this->attachments = [];
        $this->replyTo = [];
        $this->lastError = '';
        return $this;
    }

    /**
     * Get last error
     */
    public function getError() {
        return $this->lastError;
    }

    /**
     * Check if email is enabled
     */
    public function isEnabled() {
        return $this->isEnabled;
    }

    /**
     * Test SMTP connection
     */
    public function testConnection() {
        $port = $this->smtpPort;
        $host = $this->smtpSecure === 'ssl' ? 'ssl://' . $this->smtpHost : $this->smtpHost;

        $socket = @fsockopen($host, $port, $errno, $errstr, 10);

        if (!$socket) {
            return ['success' => false, 'message' => "Connection failed: {$errstr}"];
        }

        $response = fgets($socket, 515);
        fclose($socket);

        if (strpos($response, '220') !== false) {
            return ['success' => true, 'message' => 'SMTP server connection successful'];
        }

        return ['success' => false, 'message' => 'Unexpected server response'];
    }

    /**
     * Static helper to send quick email
     */
    public static function sendMail($to, $subject, $template, $data = []) {
        $mailer = new self();
        return $mailer->to($to)
                      ->subject($subject)
                      ->template($template, $data)
                      ->send();
    }
}

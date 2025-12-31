<?php
/**
 * Notification Service
 * Handles sending notifications via email and other channels
 */

require_once __DIR__ . '/Mailer.php';
require_once __DIR__ . '/../models/Setting.php';

class NotificationService {
    private $mailer;
    private $settings = [];

    public function __construct() {
        $this->mailer = new Mailer();
        $this->loadSettings();
    }

    /**
     * Load notification settings
     */
    private function loadSettings() {
        try {
            $this->settings = [
                'email_enabled' => Setting::get('email_enabled', '0') === '1',
                'notify_on_application' => Setting::get('notify_on_application', '1') === '1',
                'notify_user_on_status' => Setting::get('notify_user_on_status', '1') === '1',
                'send_welcome_email' => Setting::get('send_welcome_email', '1') === '1',
                'send_submission_email' => Setting::get('send_submission_email', '1') === '1',
                'admin_notification_email' => Setting::get('admin_notification_email', ''),
            ];
        } catch (Exception $e) {
            // Use defaults
            $this->settings = [
                'email_enabled' => false,
                'notify_on_application' => true,
                'notify_user_on_status' => true,
                'send_welcome_email' => true,
                'send_submission_email' => true,
                'admin_notification_email' => '',
            ];
        }
    }

    /**
     * Check if email notifications are enabled
     */
    public function isEnabled() {
        return $this->settings['email_enabled'] && $this->mailer->isEnabled();
    }

    /**
     * Send welcome email to new user
     */
    public function sendWelcomeEmail($user) {
        if (!$this->isEnabled() || !$this->settings['send_welcome_email']) {
            return false;
        }

        return $this->mailer
            ->to($user['email'], $user['full_name'] ?? '')
            ->subject('Welcome to S.P Foundation')
            ->template('welcome', [
                'name' => $user['full_name'] ?? 'User',
                'email' => $user['email'],
                'cnic' => $user['cnic'] ?? ''
            ])
            ->send();
    }

    /**
     * Send application submitted notification
     */
    public function sendApplicationSubmitted($application, $user) {
        if (!$this->isEnabled()) {
            return false;
        }

        $results = ['user' => false, 'admin' => false];

        // Send to user
        if ($this->settings['send_submission_email'] && !empty($user['email'])) {
            $results['user'] = $this->mailer
                ->to($user['email'], $user['full_name'] ?? '')
                ->subject('Application Submitted Successfully - #' . $application['id'])
                ->template('application_submitted', [
                    'name' => $user['full_name'] ?? 'Applicant',
                    'application_id' => $application['id'],
                    'category' => $application['category_name'] ?? 'Loan',
                    'plan' => $application['plan_name'] ?? 'Standard',
                    'amount' => $application['loan_amount'] ?? 0,
                    'submitted_date' => date('F j, Y')
                ])
                ->send();

            $this->mailer->reset();
        }

        // Send to admin
        if ($this->settings['notify_on_application'] && !empty($this->settings['admin_notification_email'])) {
            $results['admin'] = $this->mailer
                ->to($this->settings['admin_notification_email'])
                ->subject('New Loan Application - #' . $application['id'])
                ->template('admin_new_application', [
                    'application_id' => $application['id'],
                    'applicant_name' => $user['full_name'] ?? 'Unknown',
                    'applicant_email' => $user['email'] ?? '',
                    'applicant_cnic' => $user['cnic'] ?? '',
                    'category' => $application['category_name'] ?? 'Loan',
                    'plan' => $application['plan_name'] ?? 'Standard',
                    'amount' => $application['loan_amount'] ?? 0,
                    'submitted_date' => date('F j, Y H:i')
                ])
                ->send();

            $this->mailer->reset();
        }

        return $results;
    }

    /**
     * Send application status update notification
     */
    public function sendStatusUpdate($application, $user, $status, $additionalData = []) {
        if (!$this->isEnabled() || !$this->settings['notify_user_on_status']) {
            return false;
        }

        if (empty($user['email'])) {
            return false;
        }

        $template = 'application_pending';
        $subject = 'Application Status Update - #' . $application['id'];

        switch ($status) {
            case 'approved':
                $template = 'application_approved';
                $subject = 'Congratulations! Your Application is Approved - #' . $application['id'];
                break;
            case 'rejected':
                $template = 'application_rejected';
                $subject = 'Application Status Update - #' . $application['id'];
                break;
            case 'pending':
            case 'under_review':
                $template = 'application_pending';
                $subject = 'Additional Information Required - #' . $application['id'];
                break;
        }

        $data = array_merge([
            'name' => $user['full_name'] ?? 'Applicant',
            'application_id' => $application['id'],
            'category' => $application['category_name'] ?? 'Loan',
            'amount' => $application['loan_amount'] ?? 0,
            'decision_date' => date('F j, Y')
        ], $additionalData);

        return $this->mailer
            ->to($user['email'], $user['full_name'] ?? '')
            ->subject($subject)
            ->template($template, $data)
            ->send();
    }

    /**
     * Send application approved notification
     */
    public function sendApprovalNotification($application, $user, $loanDetails = []) {
        return $this->sendStatusUpdate($application, $user, 'approved', $loanDetails);
    }

    /**
     * Send application rejected notification
     */
    public function sendRejectionNotification($application, $user, $reason = '') {
        return $this->sendStatusUpdate($application, $user, 'rejected', [
            'reason' => $reason,
            'wait_period' => 30
        ]);
    }

    /**
     * Send password reset email
     */
    public function sendPasswordReset($user, $resetToken) {
        if (!$this->isEnabled()) {
            return false;
        }

        $resetLink = baseUrl('reset-password?token=' . $resetToken);

        return $this->mailer
            ->to($user['email'], $user['full_name'] ?? '')
            ->subject('Password Reset Request')
            ->template('password_reset', [
                'name' => $user['full_name'] ?? 'User',
                'reset_link' => $resetLink,
                'expiry_hours' => 24
            ])
            ->send();
    }

    /**
     * Send email verification
     */
    public function sendVerificationEmail($user, $verificationToken) {
        if (!$this->isEnabled()) {
            return false;
        }

        $verificationLink = baseUrl('verify-email?token=' . $verificationToken);

        return $this->mailer
            ->to($user['email'], $user['full_name'] ?? '')
            ->subject('Verify Your Email Address')
            ->template('verification', [
                'name' => $user['full_name'] ?? 'User',
                'verification_link' => $verificationLink,
                'expiry_hours' => 48
            ])
            ->send();
    }

    /**
     * Send custom email
     */
    public function sendCustomEmail($to, $subject, $template, $data = []) {
        if (!$this->isEnabled()) {
            return false;
        }

        $toEmail = is_array($to) ? $to['email'] : $to;
        $toName = is_array($to) ? ($to['name'] ?? '') : '';

        return $this->mailer
            ->to($toEmail, $toName)
            ->subject($subject)
            ->template($template, $data)
            ->send();
    }

    /**
     * Get last error
     */
    public function getError() {
        return $this->mailer->getError();
    }

    /**
     * Static helper to get instance
     */
    public static function getInstance() {
        static $instance = null;
        if ($instance === null) {
            $instance = new self();
        }
        return $instance;
    }
}

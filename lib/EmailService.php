<?php
/**
 * Email Service
 * Handles email notifications
 */

class EmailService {
    private $config;

    public function __construct() {
        $this->config = require __DIR__ . '/../config/mail.php';
    }

    public function send($to, $subject, $body, $isHtml = true) {
        $headers = [
            'From: ' . $this->config['from_name'] . ' <' . $this->config['from_email'] . '>',
            'Reply-To: ' . $this->config['from_email'],
            'X-Mailer: PHP/' . phpversion()
        ];

        if ($isHtml) {
            $headers[] = 'MIME-Version: 1.0';
            $headers[] = 'Content-type: text/html; charset=UTF-8';
        }

        $success = mail($to, $subject, $body, implode("\r\n", $headers));

        // Log email
        $this->logEmail($to, $subject, $body, $success);

        return $success;
    }

    public function sendRegistrationConfirmation($user) {
        $lang = Language::getCurrentLanguage();

        if ($lang === 'en') {
            $subject = 'Welcome to S.P Foundation';
            $body = $this->getRegistrationTemplate($user, 'en');
        } else {
            $subject = 'ایس پی فاؤنڈیشن میں خوش آمدید';
            $body = $this->getRegistrationTemplate($user, 'ur');
        }

        return $this->send($user->email, $subject, $body);
    }

    public function sendApplicationConfirmation($application, $user) {
        $lang = Language::getCurrentLanguage();

        if ($lang === 'en') {
            $subject = 'Application Submitted - ' . $application->application_number;
            $body = $this->getApplicationTemplate($application, $user, 'en');
        } else {
            $subject = 'درخواست جمع - ' . $application->application_number;
            $body = $this->getApplicationTemplate($application, $user, 'ur');
        }

        return $this->send($user->email, $subject, $body);
    }

    public function sendStatusUpdate($application, $user) {
        $lang = Language::getCurrentLanguage();

        if ($lang === 'en') {
            $subject = 'Application Status Updated - ' . $application->application_number;
            $body = $this->getStatusUpdateTemplate($application, $user, 'en');
        } else {
            $subject = 'درخواست کی حیثیت اپ ڈیٹ - ' . $application->application_number;
            $body = $this->getStatusUpdateTemplate($application, $user, 'ur');
        }

        return $this->send($user->email, $subject, $body);
    }

    private function getRegistrationTemplate($user, $lang) {
        if ($lang === 'en') {
            return '<html><body style="font-family: Arial, sans-serif;">
                <h2>Welcome to S.P Foundation!</h2>
                <p>Dear User,</p>
                <p>Your account has been successfully created.</p>
                <p><strong>CNIC:</strong> ' . $user->cnic . '</p>
                <p>You can now login and apply for loans.</p>
                <p>Best regards,<br>S.P Foundation Team</p>
                </body></html>';
        } else {
            return '<html><body style="font-family: \'Noto Nastaliq Urdu\', serif; direction: rtl;">
                <h2>ایس پی فاؤنڈیشن میں خوش آمدید!</h2>
                <p>محترم صارف،</p>
                <p>آپ کا اکاؤنٹ کامیابی سے بن گیا ہے۔</p>
                <p><strong>CNIC:</strong> ' . $user->cnic . '</p>
                <p>اب آپ لاگ ان کر کے قرض کے لیے درخواست دے سکتے ہیں۔</p>
                <p>بہترین نیک خواہشات،<br>ایس پی فاؤنڈیشن ٹیم</p>
                </body></html>';
        }
    }

    private function getApplicationTemplate($application, $user, $lang) {
        if ($lang === 'en') {
            return '<html><body style="font-family: Arial, sans-serif;">
                <h2>Application Submitted Successfully</h2>
                <p>Dear Applicant,</p>
                <p>Your loan application has been received.</p>
                <p><strong>Application Number:</strong> ' . $application->application_number . '</p>
                <p><strong>Status:</strong> Pending Review</p>
                <p>We will notify you once your application is reviewed.</p>
                <p>Best regards,<br>S.P Foundation Team</p>
                </body></html>';
        } else {
            return '<html><body style="font-family: \'Noto Nastaliq Urdu\', serif; direction: rtl;">
                <h2>درخواست کامیابی سے جمع ہو گئی</h2>
                <p>محترم درخواست گزار،</p>
                <p>آپ کی قرض کی درخواست موصول ہو گئی ہے۔</p>
                <p><strong>درخواست نمبر:</strong> ' . $application->application_number . '</p>
                <p><strong>حیثیت:</strong> زیر غور</p>
                <p>آپ کی درخواست کا جائزہ لینے کے بعد آپ کو مطلع کیا جائے گا۔</p>
                <p>بہترین نیک خواہشات،<br>ایس پی فاؤنڈیشن ٹیم</p>
                </body></html>';
        }
    }

    private function getStatusUpdateTemplate($application, $user, $lang) {
        $statusText = [
            'en' => ['approved' => 'Approved', 'rejected' => 'Rejected', 'under_review' => 'Under Review'],
            'ur' => ['approved' => 'منظور شدہ', 'rejected' => 'مسترد', 'under_review' => 'زیر غور']
        ];

        if ($lang === 'en') {
            return '<html><body style="font-family: Arial, sans-serif;">
                <h2>Application Status Update</h2>
                <p>Dear Applicant,</p>
                <p>Your application status has been updated.</p>
                <p><strong>Application Number:</strong> ' . $application->application_number . '</p>
                <p><strong>New Status:</strong> ' . $statusText['en'][$application->status] . '</p>
                ' . ($application->admin_remarks ? '<p><strong>Remarks:</strong> ' . $application->admin_remarks . '</p>' : '') . '
                <p>Best regards,<br>S.P Foundation Team</p>
                </body></html>';
        } else {
            return '<html><body style="font-family: \'Noto Nastaliq Urdu\', serif; direction: rtl;">
                <h2>درخواست کی حیثیت اپ ڈیٹ</h2>
                <p>محترم درخواست گزار،</p>
                <p>آپ کی درخواست کی حیثیت اپ ڈیٹ کر دی گئی ہے۔</p>
                <p><strong>درخواست نمبر:</strong> ' . $application->application_number . '</p>
                <p><strong>نئی حیثیت:</strong> ' . $statusText['ur'][$application->status] . '</p>
                ' . ($application->admin_remarks ? '<p><strong>تبصرے:</strong> ' . $application->admin_remarks . '</p>' : '') . '
                <p>بہترین نیک خواہشات،<br>ایس پی فاؤنڈیشن ٹیم</p>
                </body></html>';
        }
    }

    private function logEmail($to, $subject, $body, $success) {
        try {
            Database::insert('email_logs', [
                'user_id' => userId(),
                'email_type' => 'notification',
                'recipient_email' => $to,
                'subject' => $subject,
                'body' => $body,
                'status' => $success ? 'sent' : 'failed',
                'error_message' => $success ? null : 'Mail function returned false'
            ]);
        } catch (Exception $e) {
            // Silent fail - don't break application if logging fails
        }
    }
}

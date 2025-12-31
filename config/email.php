<?php
/**
 * Email Configuration
 * These settings are used as fallback if database settings are not available
 */

return [
    // Enable/Disable email sending
    'email_enabled' => false,

    // SMTP Server Settings
    'smtp_host' => 'smtp.gmail.com',      // SMTP server hostname
    'smtp_port' => 587,                    // SMTP port (587 for TLS, 465 for SSL, 25 for none)
    'smtp_username' => '',                 // SMTP username (usually email address)
    'smtp_password' => '',                 // SMTP password or app password
    'smtp_encryption' => 'tls',            // Encryption: 'tls', 'ssl', or ''

    // From Address
    'email_from_address' => 'noreply@spfoundation.org',
    'email_from_name' => 'S.P Foundation',

    // Reply-To Address (optional)
    'email_reply_to' => '',

    // Debug Mode (logs SMTP commands)
    'smtp_debug' => false,

    // Email Templates
    'templates' => [
        'welcome' => 'Welcome to S.P Foundation',
        'application_submitted' => 'Application Submitted Successfully',
        'application_approved' => 'Your Loan Application Has Been Approved',
        'application_rejected' => 'Application Status Update',
        'application_pending' => 'Additional Information Required',
        'password_reset' => 'Password Reset Request',
        'verification' => 'Verify Your Email Address',
    ],

    // Common SMTP Providers Reference:
    // Gmail: smtp.gmail.com, port 587 (TLS) or 465 (SSL)
    // Outlook: smtp-mail.outlook.com, port 587 (TLS)
    // Yahoo: smtp.mail.yahoo.com, port 587 (TLS) or 465 (SSL)
    // SendGrid: smtp.sendgrid.net, port 587 (TLS)
    // Mailgun: smtp.mailgun.org, port 587 (TLS)
];

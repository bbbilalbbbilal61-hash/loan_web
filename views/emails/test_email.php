<h2>Test Email from S.P Foundation</h2>

<p>Dear <?php echo $name ?? 'User'; ?>,</p>

<p>This is a test email to verify that your SMTP configuration is working correctly.</p>

<div class="info-box">
    <h3>Test Information</h3>
    <p><strong>Sent at:</strong> <?php echo $test_time ?? date('Y-m-d H:i:s'); ?></p>
    <p><strong>Server:</strong> <?php echo $_SERVER['SERVER_NAME'] ?? 'localhost'; ?></p>
</div>

<p>If you received this email, your email configuration is working properly!</p>

<p style="text-align: center;">
    <span style="display: inline-block; padding: 10px 20px; background: #d4edda; color: #155724; border-radius: 6px; font-weight: 600;">
        <i class="fas fa-check-circle"></i> SMTP Configuration Successful
    </span>
</p>

<p>You can now enable email notifications in your admin settings.</p>

<p>Best regards,<br>
<strong>S.P Foundation System</strong></p>

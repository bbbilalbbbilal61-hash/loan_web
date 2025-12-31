<h2>Verify Your Email Address</h2>

<p>Dear <?php echo $name ?? 'User'; ?>,</p>

<p>Thank you for registering with S.P Foundation. Please verify your email address to complete your registration and access all features.</p>

<p style="text-align: center;">
    <a href="<?php echo $verification_link ?? '#'; ?>" class="btn">Verify Email Address</a>
</p>

<p>Or copy and paste this link into your browser:</p>
<p style="background: #f8f9fa; padding: 15px; border-radius: 6px; word-break: break-all; font-size: 13px; color: #666;">
    <?php echo $verification_link ?? '#'; ?>
</p>

<div class="info-box">
    <h3>Why Verify?</h3>
    <ul style="margin: 0; padding-left: 20px; color: #555;">
        <li>Receive important notifications about your applications</li>
        <li>Get updates on new loan products and offers</li>
        <li>Secure your account with verified contact details</li>
    </ul>
</div>

<p><strong>Note:</strong> This verification link will expire in <strong><?php echo $expiry_hours ?? '48'; ?> hours</strong>.</p>

<p>If you did not create an account, please ignore this email.</p>

<p>Best regards,<br>
<strong>S.P Foundation Team</strong></p>

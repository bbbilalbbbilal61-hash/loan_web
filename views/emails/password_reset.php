<h2>Password Reset Request</h2>

<p>Dear <?php echo $name ?? 'User'; ?>,</p>

<p>We received a request to reset the password for your S.P Foundation account.</p>

<p style="text-align: center;">
    <a href="<?php echo $reset_link ?? '#'; ?>" class="btn">Reset Your Password</a>
</p>

<p>Or copy and paste this link into your browser:</p>
<p style="background: #f8f9fa; padding: 15px; border-radius: 6px; word-break: break-all; font-size: 13px; color: #666;">
    <?php echo $reset_link ?? '#'; ?>
</p>

<div class="info-box" style="background-color: #fff3cd; border-left-color: #ffc107;">
    <h3 style="color: #856404;">Important</h3>
    <p>This link will expire in <strong><?php echo $expiry_hours ?? '24'; ?> hours</strong>.</p>
    <p>If you did not request a password reset, please ignore this email or contact support if you have concerns.</p>
</div>

<p>For security reasons:</p>
<ul>
    <li>Never share your password with anyone</li>
    <li>Use a strong, unique password</li>
    <li>Enable two-factor authentication if available</li>
</ul>

<p>If you did not make this request, your account is still secure and you can safely ignore this email.</p>

<p>Best regards,<br>
<strong>S.P Foundation Security Team</strong></p>

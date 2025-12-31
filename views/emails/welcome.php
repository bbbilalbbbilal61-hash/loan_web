<h2>Welcome to S.P Foundation!</h2>

<p>Dear <?php echo $name ?? 'Valued Member'; ?>,</p>

<p>Thank you for registering with S.P Foundation. We are delighted to have you as part of our community dedicated to financial empowerment and support.</p>

<div class="info-box">
    <h3>Your Account Details</h3>
    <p><strong>Email:</strong> <?php echo $email ?? ''; ?></p>
    <p><strong>CNIC:</strong> <?php echo $cnic ?? ''; ?></p>
    <p><strong>Registered:</strong> <?php echo date('F j, Y'); ?></p>
</div>

<p>With your new account, you can:</p>
<ul>
    <li>Apply for various loan categories</li>
    <li>Track your application status</li>
    <li>Manage your documents</li>
    <li>Access financial resources</li>
</ul>

<p style="text-align: center;">
    <a href="<?php echo baseUrl('loan/categories'); ?>" class="btn">Explore Loan Options</a>
</p>

<p>If you have any questions or need assistance, please don't hesitate to contact our support team.</p>

<p>Best regards,<br>
<strong>S.P Foundation Team</strong></p>

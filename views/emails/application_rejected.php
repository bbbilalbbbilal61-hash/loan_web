<h2>Application Status Update</h2>

<p>Dear <?php echo $name ?? 'Applicant'; ?>,</p>

<p>We regret to inform you that after careful review, we are unable to approve your loan application at this time.</p>

<p style="text-align: center;">
    <span class="status-badge status-rejected">Application Not Approved</span>
</p>

<div class="info-box">
    <h3>Application Details</h3>
    <p><strong>Application ID:</strong> #<?php echo $application_id ?? '000000'; ?></p>
    <p><strong>Loan Category:</strong> <?php echo $category ?? 'General Loan'; ?></p>
    <p><strong>Requested Amount:</strong> PKR <?php echo number_format($amount ?? 0); ?></p>
    <p><strong>Decision Date:</strong> <?php echo $decision_date ?? date('F j, Y'); ?></p>
</div>

<?php if (!empty($reason)): ?>
<div class="info-box" style="background-color: #f8f9fa;">
    <h3>Reason for Decision</h3>
    <p><?php echo $reason; ?></p>
</div>
<?php endif; ?>

<h3>What You Can Do</h3>
<ul>
    <li><strong>Review Your Information</strong> - Ensure all your details are accurate and up-to-date</li>
    <li><strong>Improve Documentation</strong> - Provide additional supporting documents</li>
    <li><strong>Wait Period</strong> - You may reapply after <?php echo $wait_period ?? '30'; ?> days</li>
    <li><strong>Contact Us</strong> - Speak with our team for guidance on improving your application</li>
</ul>

<p>We encourage you to consider our other loan options that may better suit your current situation:</p>

<p style="text-align: center;">
    <a href="<?php echo baseUrl('loan/categories'); ?>" class="btn">Explore Other Options</a>
</p>

<p>If you believe this decision was made in error or have additional information to provide, please contact our support team.</p>

<p>We appreciate your interest in S.P Foundation and hope to assist you in the future.</p>

<p>Best regards,<br>
<strong>S.P Foundation Loan Department</strong></p>

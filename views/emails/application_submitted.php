<h2>Application Submitted Successfully</h2>

<p>Dear <?php echo $name ?? 'Applicant'; ?>,</p>

<p>Thank you for submitting your loan application. We have received your application and our team will review it shortly.</p>

<div class="info-box">
    <h3>Application Details</h3>
    <p><strong>Application ID:</strong> #<?php echo $application_id ?? '000000'; ?></p>
    <p><strong>Loan Category:</strong> <?php echo $category ?? 'General Loan'; ?></p>
    <p><strong>Loan Plan:</strong> <?php echo $plan ?? 'Standard Plan'; ?></p>
    <p><strong>Requested Amount:</strong> PKR <?php echo number_format($amount ?? 0); ?></p>
    <p><strong>Submitted On:</strong> <?php echo $submitted_date ?? date('F j, Y'); ?></p>
</div>

<p style="text-align: center;">
    <span class="status-badge status-pending">Status: Under Review</span>
</p>

<h3>What Happens Next?</h3>
<ol>
    <li><strong>Document Verification</strong> - Our team will verify your submitted documents</li>
    <li><strong>Background Check</strong> - Standard verification process</li>
    <li><strong>Review & Decision</strong> - Application reviewed by loan committee</li>
    <li><strong>Notification</strong> - You will be notified of the decision via email and SMS</li>
</ol>

<p>Expected processing time: <strong>3-5 business days</strong></p>

<p style="text-align: center;">
    <a href="<?php echo baseUrl('dashboard'); ?>" class="btn">Track Your Application</a>
</p>

<p>If you need to update any information or have questions, please contact our support team.</p>

<p>Best regards,<br>
<strong>S.P Foundation Loan Department</strong></p>

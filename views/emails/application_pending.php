<h2>Additional Information Required</h2>

<p>Dear <?php echo $name ?? 'Applicant'; ?>,</p>

<p>Thank you for your loan application. After reviewing your submission, we require some additional information to proceed with your application.</p>

<p style="text-align: center;">
    <span class="status-badge status-pending">Action Required</span>
</p>

<div class="info-box">
    <h3>Application Details</h3>
    <p><strong>Application ID:</strong> #<?php echo $application_id ?? '000000'; ?></p>
    <p><strong>Loan Category:</strong> <?php echo $category ?? 'General Loan'; ?></p>
    <p><strong>Current Status:</strong> Pending Additional Information</p>
</div>

<h3>Required Documents/Information</h3>
<div class="info-box" style="background-color: #fff3cd; border-left-color: #ffc107;">
    <ul style="margin: 0; padding-left: 20px; color: #555;">
        <?php if (!empty($required_items) && is_array($required_items)): ?>
            <?php foreach ($required_items as $item): ?>
                <li><?php echo $item; ?></li>
            <?php endforeach; ?>
        <?php else: ?>
            <li>Updated income proof</li>
            <li>Bank statement (last 3 months)</li>
            <li>Additional identification documents</li>
        <?php endif; ?>
    </ul>
</div>

<?php if (!empty($notes)): ?>
<h3>Notes from Our Team</h3>
<p style="background: #f8f9fa; padding: 15px; border-radius: 6px; color: #555;">
    <?php echo nl2br($notes); ?>
</p>
<?php endif; ?>

<p><strong>Deadline:</strong> Please submit the required information within <strong><?php echo $deadline_days ?? '7'; ?> days</strong> to avoid delays in processing your application.</p>

<p style="text-align: center;">
    <a href="<?php echo baseUrl('dashboard'); ?>" class="btn">Update Your Application</a>
</p>

<p>If you have any questions about the required documents, please contact our support team.</p>

<p>Best regards,<br>
<strong>S.P Foundation Loan Department</strong></p>

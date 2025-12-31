<h2>Congratulations! Your Loan Application is Approved</h2>

<p>Dear <?php echo $name ?? 'Applicant'; ?>,</p>

<p>We are pleased to inform you that your loan application has been <strong>approved</strong>!</p>

<p style="text-align: center;">
    <span class="status-badge status-approved">Application Approved</span>
</p>

<div class="info-box">
    <h3>Approved Loan Details</h3>
    <table class="data-table">
        <tr>
            <th>Application ID</th>
            <td>#<?php echo $application_id ?? '000000'; ?></td>
        </tr>
        <tr>
            <th>Loan Category</th>
            <td><?php echo $category ?? 'General Loan'; ?></td>
        </tr>
        <tr>
            <th>Approved Amount</th>
            <td><strong>PKR <?php echo number_format($approved_amount ?? 0); ?></strong></td>
        </tr>
        <tr>
            <th>Interest Rate</th>
            <td><?php echo $interest_rate ?? '0'; ?>%</td>
        </tr>
        <tr>
            <th>Loan Duration</th>
            <td><?php echo $duration ?? '12'; ?> months</td>
        </tr>
        <tr>
            <th>Monthly Installment</th>
            <td>PKR <?php echo number_format($monthly_installment ?? 0); ?></td>
        </tr>
    </table>
</div>

<h3>Next Steps</h3>
<ol>
    <li><strong>Visit Our Office</strong> - Please visit our nearest branch with original documents</li>
    <li><strong>Sign Agreement</strong> - Sign the loan agreement and terms</li>
    <li><strong>Disbursement</strong> - Funds will be transferred to your account</li>
</ol>

<div class="info-box" style="background-color: #fff3cd; border-left-color: #ffc107;">
    <h3 style="color: #856404;">Required Documents</h3>
    <p>Please bring the following original documents:</p>
    <ul style="margin: 10px 0; padding-left: 20px; color: #555;">
        <li>Original CNIC</li>
        <li>Guarantor CNIC</li>
        <li>Income Proof (if applicable)</li>
        <li>2 Passport Size Photos</li>
    </ul>
</div>

<p style="text-align: center;">
    <a href="<?php echo baseUrl('dashboard'); ?>" class="btn">View Application Details</a>
</p>

<p>If you have any questions, please contact our loan department.</p>

<p>Congratulations once again!<br>
<strong>S.P Foundation Loan Department</strong></p>

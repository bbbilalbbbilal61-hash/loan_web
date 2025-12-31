<h2>New Loan Application Received</h2>

<p>A new loan application has been submitted and requires your attention.</p>

<div class="info-box">
    <h3>Application Details</h3>
    <table class="data-table">
        <tr>
            <th style="width: 40%;">Application ID</th>
            <td><strong>#<?php echo $application_id ?? '000000'; ?></strong></td>
        </tr>
        <tr>
            <th>Applicant Name</th>
            <td><?php echo $applicant_name ?? 'Unknown'; ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?php echo $applicant_email ?? 'N/A'; ?></td>
        </tr>
        <tr>
            <th>CNIC</th>
            <td><?php echo $applicant_cnic ?? 'N/A'; ?></td>
        </tr>
        <tr>
            <th>Loan Category</th>
            <td><?php echo $category ?? 'General Loan'; ?></td>
        </tr>
        <tr>
            <th>Loan Plan</th>
            <td><?php echo $plan ?? 'Standard'; ?></td>
        </tr>
        <tr>
            <th>Requested Amount</th>
            <td><strong>PKR <?php echo number_format($amount ?? 0); ?></strong></td>
        </tr>
        <tr>
            <th>Submitted</th>
            <td><?php echo $submitted_date ?? date('F j, Y H:i'); ?></td>
        </tr>
    </table>
</div>

<p style="text-align: center;">
    <a href="<?php echo baseUrl('admin/applications/view/' . ($application_id ?? '')); ?>" class="btn">
        Review Application
    </a>
</p>

<p>Please review this application at your earliest convenience.</p>

<hr style="border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;">

<p style="color: #666; font-size: 13px;">
    This is an automated notification from the S.P Foundation Admin System.
</p>

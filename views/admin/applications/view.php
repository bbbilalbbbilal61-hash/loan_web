<div class="row"><div class="col-md-8"><div class="card mb-3"><div class="card-header"><h5>Application #<?php echo e($application->application_number); ?></h5></div><div class="card-body">
<table class="table table-bordered"><tr><th>CNIC</th><td><?php echo e($application->cnic); ?></td></tr>
<tr><th>Email</th><td><?php echo e($application->email); ?></td></tr>
<tr><th>Phone</th><td><?php echo e($application->phone); ?></td></tr>
<tr><th>Category</th><td><?php echo e($application->category_name_en); ?></td></tr>
<tr><th>Plan</th><td><?php echo e($application->plan_name_en); ?></td></tr>
<tr><th>Amount Range</th><td><?php echo formatCurrency($application->min_amount); ?> - <?php echo formatCurrency($application->max_amount); ?></td></tr>
<tr><th>Duration</th><td><?php echo $application->duration_months; ?> months</td></tr>
<tr><th>Submitted</th><td><?php echo formatDate($application->submitted_at); ?></td></tr></table>

<h5 class="mt-4">Application Data</h5>
<table class="table table-bordered">
<?php foreach ($applicationData as $data): ?>
<tr><th><?php echo e($data->label_en); ?></th><td><?php echo e($data->field_value); ?></td></tr>
<?php endforeach; ?>
</table>

<?php if (!empty($documents)): ?>
<h5 class="mt-4">Documents</h5>
<ul class="list-group">
<?php foreach ($documents as $doc): ?>
<li class="list-group-item"><i class="fas fa-file me-2"></i><?php echo e($doc->original_filename); ?> <small class="text-muted">(<?php echo formatFileSize($doc->file_size); ?>)</small></li>
<?php endforeach; ?>
</ul>
<?php endif; ?>
</div></div></div>

<div class="col-md-4"><div class="card"><div class="card-header">Update Status</div><div class="card-body">
<form method="POST" action="<?php echo baseUrl('admin/applications/status/' . $application->id); ?>">
<?php echo csrfField(); ?>
<div class="mb-3"><label class="form-label">Status</label>
<select name="status" class="form-select">
<option value="pending" <?php echo $application->status == 'pending' ? 'selected' : ''; ?>>Pending</option>
<option value="under_review" <?php echo $application->status == 'under_review' ? 'selected' : ''; ?>>Under Review</option>
<option value="approved" <?php echo $application->status == 'approved' ? 'selected' : ''; ?>>Approved</option>
<option value="rejected" <?php echo $application->status == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
</select></div>
<div class="mb-3"><label class="form-label">Admin Remarks</label><textarea name="admin_remarks" class="form-control" rows="4"><?php echo e($application->admin_remarks); ?></textarea></div>
<button type="submit" class="btn btn-primary w-100">Update Status</button>
</form></div></div></div></div>

<div class="row"><div class="col-md-8"><div class="card"><div class="card-header">Create New Loan Plan</div><div class="card-body">
<form method="POST" action="<?php echo baseUrl('admin/plans/create'); ?>">
<?php echo csrfField(); ?>
<div class="mb-3"><label class="form-label">Category <span class="text-danger">*</span></label>
<select name="category_id" class="form-select" required>
<option value="">-- Select Category --</option>
<?php foreach ($categories as $cat): ?><option value="<?php echo $cat->id; ?>"><?php echo e($cat->name_en); ?></option><?php endforeach; ?>
</select></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Plan Name (English) <span class="text-danger">*</span></label><input type="text" name="plan_name_en" class="form-control" required></div>
<div class="col-md-6 mb-3"><label class="form-label">Plan Name (Urdu) <span class="text-danger">*</span></label><input type="text" name="plan_name_ur" class="form-control" required></div></div>
<div class="row"><div class="col-md-4 mb-3"><label class="form-label">Min Amount <span class="text-danger">*</span></label><input type="number" name="min_amount" class="form-control" step="0.01" required></div>
<div class="col-md-4 mb-3"><label class="form-label">Max Amount <span class="text-danger">*</span></label><input type="number" name="max_amount" class="form-control" step="0.01" required></div>
<div class="col-md-4 mb-3"><label class="form-label">Duration (months) <span class="text-danger">*</span></label><input type="number" name="duration_months" class="form-control" required></div></div>
<div class="mb-3"><label class="form-label">Eligibility (English)</label><textarea name="eligibility_en" class="form-control" rows="3"></textarea></div>
<div class="mb-3"><label class="form-label">Eligibility (Urdu)</label><textarea name="eligibility_ur" class="form-control" rows="3"></textarea></div>
<div class="text-end"><a href="<?php echo baseUrl('admin/plans'); ?>" class="btn btn-secondary">Cancel</a><button type="submit" class="btn btn-primary">Create Plan</button></div>
</form></div></div></div></div>

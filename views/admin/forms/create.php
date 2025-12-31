<div class="row"><div class="col-md-8"><div class="card"><div class="card-header">Create New Form</div><div class="card-body">
<form method="POST" action="<?php echo baseUrl('admin/forms/create'); ?>">
<?php echo csrfField(); ?>
<div class="mb-3"><label class="form-label">Form Name <span class="text-danger">*</span></label><input type="text" name="form_name" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Form Type <span class="text-danger">*</span></label>
<select name="form_type" class="form-select" required>
<option value="">-- Select Type --</option>
<option value="registration">Registration Form</option>
<option value="loan_application">Loan Application Form</option>
</select></div>
<div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
<div class="mb-3">
<div class="form-check"><input type="checkbox" name="is_multi_step" class="form-check-input" id="is_multi_step"><label class="form-check-label" for="is_multi_step">Multi-Step Form</label></div>
</div>
<div class="mb-3">
<div class="form-check"><input type="checkbox" name="is_active" class="form-check-input" id="is_active" checked><label class="form-check-label" for="is_active">Active (Available for use)</label></div>
</div>
<div class="text-end"><a href="<?php echo baseUrl('admin/forms'); ?>" class="btn btn-secondary me-2">Cancel</a><button type="submit" class="btn btn-primary">Create Form</button></div>
</form></div></div></div></div>

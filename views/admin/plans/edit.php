<div class="row"><div class="col-md-8"><div class="card"><div class="card-header">Edit Plan: <?php echo e($plan->plan_name_en); ?></div><div class="card-body">
<form method="POST" action="<?php echo baseUrl('admin/plans/edit/' . $plan->id); ?>">
<?php echo csrfField(); ?>
<div class="mb-3"><label class="form-label">Category <span class="text-danger">*</span></label>
<select name="category_id" class="form-select" required>
<?php foreach ($categories as $cat): ?><option value="<?php echo $cat->id; ?>" <?php echo $plan->category_id == $cat->id ? 'selected' : ''; ?>><?php echo e($cat->name_en); ?></option><?php endforeach; ?>
</select></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Plan Name (English)</label><input type="text" name="plan_name_en" class="form-control" value="<?php echo e($plan->plan_name_en); ?>" required></div>
<div class="col-md-6 mb-3"><label class="form-label">Plan Name (Urdu)</label><input type="text" name="plan_name_ur" class="form-control" value="<?php echo e($plan->plan_name_ur); ?>" required></div></div>
<div class="row"><div class="col-md-4 mb-3"><label class="form-label">Min Amount</label><input type="number" name="min_amount" class="form-control" value="<?php echo $plan->min_amount; ?>" step="0.01" required></div>
<div class="col-md-4 mb-3"><label class="form-label">Max Amount</label><input type="number" name="max_amount" class="form-control" value="<?php echo $plan->max_amount; ?>" step="0.01" required></div>
<div class="col-md-4 mb-3"><label class="form-label">Duration (months)</label><input type="number" name="duration_months" class="form-control" value="<?php echo $plan->duration_months; ?>" required></div></div>
<div class="mb-3"><label class="form-label">Eligibility (English)</label><textarea name="eligibility_en" class="form-control" rows="3"><?php echo e($plan->eligibility_en); ?></textarea></div>
<div class="mb-3"><label class="form-label">Eligibility (Urdu)</label><textarea name="eligibility_ur" class="form-control" rows="3"><?php echo e($plan->eligibility_ur); ?></textarea></div>
<div class="mb-3"><div class="form-check"><input type="checkbox" name="is_active" class="form-check-input" id="is_active" <?php echo $plan->is_active ? 'checked' : ''; ?>><label class="form-check-label" for="is_active">Active</label></div></div>
<div class="text-end"><a href="<?php echo baseUrl('admin/plans'); ?>" class="btn btn-secondary">Cancel</a><button type="submit" class="btn btn-primary">Update Plan</button></div>
</form></div></div></div></div>

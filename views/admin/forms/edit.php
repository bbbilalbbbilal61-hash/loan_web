<div class="row"><div class="col-md-12"><div class="card"><div class="card-header">Edit Form: <?php echo e($form->form_name); ?></div><div class="card-body">
<form method="POST" action="<?php echo baseUrl('admin/forms/edit/' . $form->id); ?>">
<?php echo csrfField(); ?>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Form Name</label><input type="text" name="form_name" class="form-control" value="<?php echo e($form->form_name); ?>" required></div>
<div class="col-md-6 mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"><?php echo e($form->description); ?></textarea></div></div>
<div class="mb-3"><div class="form-check"><input type="checkbox" name="is_active" class="form-check-input" id="is_active" <?php echo $form->is_active ? 'checked' : ''; ?>><label class="form-check-label" for="is_active">Active</label></div></div>
<button type="submit" class="btn btn-primary">Update Form</button>
</form>

<hr class="my-4">
<h5>Form Structure</h5>
<div class="alert alert-info"><i class="fas fa-info-circle me-2"></i>Form builder UI coming soon. For now, add fields directly via database.</div>

<?php if ($form->is_multi_step && isset($form->steps)): ?>
<h6 class="mt-4">Steps (<?php echo count($form->steps); ?>)</h6>
<?php foreach ($form->steps as $step): ?>
<div class="card mb-2"><div class="card-body"><strong>Step <?php echo $step->step_number; ?>:</strong> <?php echo e($step->step_name_en); ?> / <?php echo e($step->step_name_ur); ?>
<div class="mt-2"><small class="text-muted">Fields: <?php echo count($step->fields ?? []); ?></small></div></div></div>
<?php endforeach; ?>
<?php else: ?>
<p>Single-step form with <?php echo count($form->fields ?? []); ?> fields</p>
<?php endif; ?>
</div></div></div></div>

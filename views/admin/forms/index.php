<div class="d-flex justify-content-between mb-4">
<h4>Form Builder</h4>
<a href="<?php echo baseUrl('admin/forms/create'); ?>" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Create New Form</a>
</div>
<div class="card"><div class="card-body">
<?php if (empty($forms)): ?>
<div class="text-center py-5"><i class="fas fa-wpforms fa-3x text-muted mb-3"></i><p>No forms created yet</p></div>
<?php else: ?>
<table class="table"><thead><tr><th>ID</th><th>Form Name</th><th>Type</th><th>Multi-Step</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($forms as $form): ?>
<tr><td><?php echo $form->id; ?></td><td><?php echo e($form->form_name); ?></td><td><span class="badge bg-info"><?php echo e($form->form_type); ?></span></td>
<td><?php echo $form->is_multi_step ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-muted"></i>'; ?></td>
<td><span class="badge <?php echo $form->is_active ? 'bg-success' : 'bg-secondary'; ?>"><?php echo $form->is_active ? 'Active' : 'Inactive'; ?></span></td>
<td><a href="<?php echo baseUrl('admin/forms/edit/' . $form->id); ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i> Edit</a>
<form method="POST" action="<?php echo baseUrl('admin/forms/delete/' . $form->id); ?>" style="display: inline;" onsubmit="return confirm('Delete?');"><?php echo csrfField(); ?><button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button></form></td></tr>
<?php endforeach; ?>
</tbody></table>
<?php endif; ?>
</div></div>

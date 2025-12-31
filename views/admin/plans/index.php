<div class="d-flex justify-content-between mb-4">
    <h4>Manage Loan Plans</h4>
    <a href="<?php echo baseUrl('admin/plans/create'); ?>" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add New Plan</a>
</div>
<div class="card"><div class="card-body">
<?php if (empty($plans)): ?>
    <div class="text-center py-5"><i class="fas fa-inbox fa-3x text-muted mb-3"></i><p class="text-muted">No plans found</p></div>
<?php else: ?>
    <table class="table"><thead><tr><th>ID</th><th>Category</th><th>Plan Name (EN)</th><th>Amount Range</th><th>Duration</th><th>Status</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($plans as $plan): ?>
    <tr><td><?php echo $plan->id; ?></td><td><?php echo e($plan->category_name_en); ?></td><td><?php echo e($plan->plan_name_en); ?></td>
    <td><?php echo formatCurrency($plan->min_amount); ?> - <?php echo formatCurrency($plan->max_amount); ?></td>
    <td><?php echo $plan->duration_months; ?> months</td>
    <td><span class="badge <?php echo $plan->is_active ? 'bg-success' : 'bg-secondary'; ?>"><?php echo $plan->is_active ? 'Active' : 'Inactive'; ?></span></td>
    <td><a href="<?php echo baseUrl('admin/plans/edit/' . $plan->id); ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
    <form method="POST" action="<?php echo baseUrl('admin/plans/delete/' . $plan->id); ?>" style="display: inline;" onsubmit="return confirm('Delete?');"><?php echo csrfField(); ?><button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button></form></td></tr>
    <?php endforeach; ?>
    </tbody></table>
<?php endif; ?>
</div></div>

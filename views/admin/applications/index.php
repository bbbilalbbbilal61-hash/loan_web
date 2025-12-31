<h4 class="mb-4">Loan Applications</h4>
<div class="card"><div class="card-body">
<?php if (empty($applications)): ?>
<div class="text-center py-5"><i class="fas fa-inbox fa-3x text-muted mb-3"></i><p>No applications yet</p></div>
<?php else: ?>
<table class="table"><thead><tr><th>App #</th><th>Applicant</th><th>Category</th><th>Plan</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($applications as $app): ?>
<tr><td><strong><?php echo e($app->application_number); ?></strong></td>
<td><?php echo e($app->cnic); ?><?php if($app->email): ?><br><small class="text-muted"><?php echo e($app->email); ?></small><?php endif; ?></td>
<td><?php echo e($app->category_name_en); ?></td><td><?php echo e($app->plan_name_en); ?></td>
<td><span class="badge badge-<?php echo $app->status; ?>"><?php echo ucfirst($app->status); ?></span></td>
<td><?php echo formatDate($app->created_at); ?></td>
<td><a href="<?php echo baseUrl('admin/applications/view/' . $app->id); ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a></td></tr>
<?php endforeach; ?>
</tbody></table>
<?php if ($totalPages > 1): ?>
<nav><ul class="pagination"><?php for($i=1; $i<=$totalPages; $i++): ?><li class="page-item <?php echo $i == $page ? 'active' : ''; ?>"><a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a></li><?php endfor; ?></ul></nav>
<?php endif; ?>
<?php endif; ?>
</div></div>

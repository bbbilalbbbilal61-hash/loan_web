<div class="d-flex justify-content-between mb-4"><h4>Landing Page Content</h4><a href="<?php echo baseUrl('admin/content/create'); ?>" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Section</a></div>
<div class="card"><div class="card-body">
<?php if (empty($sections)): ?><div class="text-center py-5"><i class="fas fa-file-alt fa-3x text-muted mb-3"></i><p>No sections found</p></div>
<?php else: ?><table class="table"><thead><tr><th>Section Key</th><th>Title (EN)</th><th>Title (UR)</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($sections as $section): ?>
<tr><td><code><?php echo e($section->section_key); ?></code></td><td><?php echo e($section->title_en); ?></td><td><?php echo e($section->title_ur); ?></td><td><?php echo $section->display_order; ?></td>
<td><span class="badge <?php echo $section->is_active ? 'bg-success' : 'bg-secondary'; ?>"><?php echo $section->is_active ? 'Active' : 'Inactive'; ?></span></td>
<td><a href="<?php echo baseUrl('admin/content/edit/' . $section->id); ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
<form method="POST" action="<?php echo baseUrl('admin/content/delete/' . $section->id); ?>" style="display: inline;" onsubmit="return confirm('Delete?');"><?php echo csrfField(); ?><button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button></form></td></tr>
<?php endforeach; ?></tbody></table><?php endif; ?></div></div>

<!-- Loan Categories Management -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Manage Loan Categories</h4>
    <a href="<?php echo baseUrl('admin/categories/create'); ?>" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add New Category
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($categories)): ?>
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <p class="text-muted">No categories found</p>
            </div>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name (English)</th>
                        <th>Name (Urdu)</th>
                        <th>Status</th>
                        <th>Order</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><?php echo $cat->id; ?></td>
                        <td><?php echo e($cat->name_en); ?></td>
                        <td><?php echo e($cat->name_ur); ?></td>
                        <td>
                            <span class="badge <?php echo $cat->is_active ? 'bg-success' : 'bg-secondary'; ?>">
                                <?php echo $cat->is_active ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td><?php echo $cat->display_order; ?></td>
                        <td>
                            <a href="<?php echo baseUrl('admin/categories/edit/' . $cat->id); ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="<?php echo baseUrl('admin/categories/delete/' . $cat->id); ?>" style="display: inline;" onsubmit="return confirm('Delete this category?');">
                                <?php echo csrfField(); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<!-- Hero Slider Management -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Hero Slider Management</h2>
    <a href="<?php echo baseUrl('admin/hero/create'); ?>" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add New Slide
    </a>
</div>

<?php if (empty($heroImages)): ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        No hero slides found. Click "Add New Slide" to create your first hero slide.
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="80">Order</th>
                            <th width="150">Preview</th>
                            <th>Title (EN)</th>
                            <th>Title (UR)</th>
                            <th width="100">Status</th>
                            <th width="200">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($heroImages as $image): ?>
                        <tr>
                            <td>
                                <span class="badge bg-secondary"><?php echo $image->display_order; ?></span>
                            </td>
                            <td>
                                <img src="<?php echo baseUrl($image->image_path); ?>"
                                     alt="Preview"
                                     style="width: 120px; height: 40px; object-fit: cover; border-radius: 4px;">
                            </td>
                            <td>
                                <strong><?php echo e($image->title_en); ?></strong>
                                <br>
                                <small class="text-muted"><?php echo e(substr($image->subtitle_en ?? '', 0, 50)); ?>...</small>
                            </td>
                            <td>
                                <strong><?php echo e($image->title_ur); ?></strong>
                                <br>
                                <small class="text-muted"><?php echo e(substr($image->subtitle_ur ?? '', 0, 50)); ?>...</small>
                            </td>
                            <td>
                                <?php if ($image->is_active): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="<?php echo baseUrl('admin/hero/edit/' . $image->id); ?>"
                                       class="btn btn-outline-primary"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?php echo baseUrl('admin/hero/toggle/' . $image->id); ?>"
                                       class="btn btn-outline-secondary"
                                       title="Toggle Status">
                                        <i class="fas fa-toggle-on"></i>
                                    </a>
                                    <button type="button"
                                            class="btn btn-outline-danger"
                                            onclick="deleteHeroSlide(<?php echo $image->id; ?>)"
                                            title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
function deleteHeroSlide(id) {
    if (confirm('Are you sure you want to delete this hero slide?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo baseUrl('admin/hero/delete/'); ?>' + id;

        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = 'csrf_token';
        csrfInput.value = '<?php echo Session::getCSRFToken(); ?>';
        form.appendChild(csrfInput);

        document.body.appendChild(form);
        form.submit();
    }
}
</script>

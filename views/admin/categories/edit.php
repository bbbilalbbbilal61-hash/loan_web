<!-- Edit Loan Category -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Edit Category: <?php echo e($category->name_en); ?></div>
            <div class="card-body">
                <form method="POST" action="<?php echo baseUrl('admin/categories/edit/' . $category->id); ?>">
                    <?php echo csrfField(); ?>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name (English) <span class="text-danger">*</span></label>
                            <input type="text" name="name_en" class="form-control" value="<?php echo e($category->name_en); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name (Urdu) <span class="text-danger">*</span></label>
                            <input type="text" name="name_ur" class="form-control" value="<?php echo e($category->name_ur); ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description (English)</label>
                        <textarea name="description_en" class="form-control" rows="3"><?php echo e($category->description_en); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description (Urdu)</label>
                        <textarea name="description_ur" class="form-control" rows="3"><?php echo e($category->description_ur); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Icon URL</label>
                        <input type="text" name="icon_url" class="form-control" value="<?php echo e($category->icon_url); ?>">
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" class="form-check-input" id="is_active" <?php echo $category->is_active ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>

                    <div class="text-end">
                        <a href="<?php echo baseUrl('admin/categories'); ?>" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

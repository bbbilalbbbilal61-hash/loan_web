<div class="row"><div class="col-md-10"><div class="card"><div class="card-header">Edit Section: <?php echo e($section->section_key); ?></div><div class="card-body">
<form method="POST" action="<?php echo baseUrl('admin/content/edit/' . $section->id); ?>">
<?php echo csrfField(); ?>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Title (English)</label><input type="text" name="title_en" class="form-control" value="<?php echo e($section->title_en); ?>"></div>
<div class="col-md-6 mb-3"><label class="form-label">Title (Urdu)</label><input type="text" name="title_ur" class="form-control" value="<?php echo e($section->title_ur); ?>"></div></div>
<div class="mb-3"><label class="form-label">Content (English)</label><textarea name="content_en" class="form-control" rows="4"><?php echo e($section->content_en); ?></textarea></div>
<div class="mb-3"><label class="form-label">Content (Urdu)</label><textarea name="content_ur" class="form-control" rows="4"><?php echo e($section->content_ur); ?></textarea></div>
<div class="row"><div class="col-md-8 mb-3"><label class="form-label">Image URL</label><input type="text" name="image_url" class="form-control" value="<?php echo e($section->image_url); ?>"></div>
<div class="col-md-4 mb-3"><label class="form-label">Display Order</label><input type="number" name="display_order" class="form-control" value="<?php echo $section->display_order; ?>"></div></div>
<div class="mb-3"><div class="form-check"><input type="checkbox" name="is_active" class="form-check-input" id="is_active" <?php echo $section->is_active ? 'checked' : ''; ?>><label class="form-check-label" for="is_active">Active</label></div></div>
<div class="text-end"><a href="<?php echo baseUrl('admin/content'); ?>" class="btn btn-secondary">Cancel</a><button type="submit" class="btn btn-primary">Update Section</button></div>
</form></div></div></div></div>

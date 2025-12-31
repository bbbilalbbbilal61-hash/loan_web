<div class="row"><div class="col-md-10"><div class="card"><div class="card-header">Create Landing Section</div><div class="card-body">
<form method="POST" action="<?php echo baseUrl('admin/content/create'); ?>">
<?php echo csrfField(); ?>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Section Key <span class="text-danger">*</span></label><input type="text" name="section_key" class="form-control" placeholder="e.g., hero, about" required></div>
<div class="col-md-6 mb-3"><label class="form-label">Display Order</label><input type="number" name="display_order" class="form-control" value="0"></div></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Title (English)</label><input type="text" name="title_en" class="form-control"></div>
<div class="col-md-6 mb-3"><label class="form-label">Title (Urdu)</label><input type="text" name="title_ur" class="form-control"></div></div>
<div class="mb-3"><label class="form-label">Content (English)</label><textarea name="content_en" class="form-control" rows="4"></textarea></div>
<div class="mb-3"><label class="form-label">Content (Urdu)</label><textarea name="content_ur" class="form-control" rows="4"></textarea></div>
<div class="mb-3"><label class="form-label">Image URL</label><input type="text" name="image_url" class="form-control"></div>
<div class="text-end"><a href="<?php echo baseUrl('admin/content'); ?>" class="btn btn-secondary">Cancel</a><button type="submit" class="btn btn-primary">Create Section</button></div>
</form></div></div></div></div>

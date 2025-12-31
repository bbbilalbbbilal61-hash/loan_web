<!-- Edit Hero Slide -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Edit Hero Slide</h2>
    <a href="<?php echo baseUrl('admin/hero'); ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to List
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?php echo baseUrl('admin/hero/update/' . $heroImage->id); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrfField(); ?>

            <!-- Current Image -->
            <div class="mb-4">
                <h5 class="mb-3">Current Image</h5>
                <img src="<?php echo baseUrl($heroImage->image_path); ?>"
                     alt="Current"
                     style="max-width: 400px; max-height: 150px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            </div>

            <!-- Upload New Image -->
            <div class="mb-4">
                <label class="form-label">Upload New Image (Optional)</label>
                <input type="file"
                       name="hero_image"
                       class="form-control"
                       accept="image/jpeg,image/png,image/jpg,image/svg+xml">
                <small class="text-muted">Leave empty to keep current image | Recommended: 1920x600px</small>
                <div id="imagePreview" class="mt-3"></div>
            </div>

            <hr class="my-4">

            <!-- English Content -->
            <div class="mb-4">
                <h5 class="mb-3"><i class="fas fa-globe me-2"></i>English Content</h5>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Title (English) <span class="text-danger">*</span></label>
                        <input type="text"
                               name="title_en"
                               class="form-control"
                               value="<?php echo e($heroImage->title_en); ?>"
                               required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Subtitle (English)</label>
                        <textarea name="subtitle_en"
                                  class="form-control"
                                  rows="2"><?php echo e($heroImage->subtitle_en); ?></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Button Text (English)</label>
                        <input type="text"
                               name="button_text_en"
                               class="form-control"
                               value="<?php echo e($heroImage->button_text_en); ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Button Link</label>
                        <input type="text"
                               name="button_link"
                               class="form-control"
                               value="<?php echo e($heroImage->button_link); ?>">
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <!-- Urdu Content -->
            <div class="mb-4">
                <h5 class="mb-3"><i class="fas fa-globe me-2"></i>Urdu Content / اردو مواد</h5>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Title (Urdu) / عنوان <span class="text-danger">*</span></label>
                        <input type="text"
                               name="title_ur"
                               class="form-control"
                               dir="rtl"
                               value="<?php echo e($heroImage->title_ur); ?>"
                               required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Subtitle (Urdu) / ذیلی عنوان</label>
                        <textarea name="subtitle_ur"
                                  class="form-control"
                                  dir="rtl"
                                  rows="2"><?php echo e($heroImage->subtitle_ur); ?></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Button Text (Urdu) / بٹن متن</label>
                        <input type="text"
                               name="button_text_ur"
                               class="form-control"
                               dir="rtl"
                               value="<?php echo e($heroImage->button_text_ur); ?>">
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <!-- Settings -->
            <div class="mb-4">
                <h5 class="mb-3">Settings</h5>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Display Order</label>
                        <input type="number"
                               name="display_order"
                               class="form-control"
                               value="<?php echo $heroImage->display_order; ?>"
                               min="0">
                    </div>
                    <div class="col-md-6">
                        <div class="form-check mt-4">
                            <input type="checkbox"
                                   name="is_active"
                                   class="form-check-input"
                                   id="is_active"
                                   <?php echo $heroImage->is_active ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_active">
                                Active (Display on website)
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="<?php echo baseUrl('admin/hero'); ?>" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Update Hero Slide
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Image preview
document.querySelector('input[name="hero_image"]').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('imagePreview');

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `
                <div class="card">
                    <img src="${e.target.result}"
                         class="card-img-top"
                         style="max-height: 200px; object-fit: cover;"
                         alt="Preview">
                    <div class="card-body">
                        <small class="text-muted">${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)</small>
                    </div>
                </div>
            `;
        };
        reader.readAsDataURL(file);
    }
});
</script>

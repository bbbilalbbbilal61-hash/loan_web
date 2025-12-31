<div class="container"><div class="form-card mt-4"><div class="form-card-header">
<h2 class="form-card-title"><?php echo lang() === 'en' ? 'Select Loan Category' : 'قرض کی قسم منتخب کریں'; ?></h2>
<p class="form-card-subtitle"><?php echo lang() === 'en' ? 'Choose the loan category that best fits your needs' : 'وہ قرض کی قسم منتخب کریں جو آپ کی ضروریات کے مطابق ہو'; ?></p>
</div>
<div class="row mt-4">
<?php foreach ($categories as $category): ?>
<div class="col-md-6 mb-4"><div class="card h-100 hover-card" style="cursor: pointer; transition: all 0.3s;" onclick="window.location='<?php echo baseUrl('loan/plans/' . $category->id); ?>'">
<div class="card-body"><h4 style="color: var(--primary-green);"><?php echo e(bilingualText($category, 'name')); ?></h4>
<p class="text-gray"><?php echo e(bilingualText($category, 'description')); ?></p>
<a href="<?php echo baseUrl('loan/plans/' . $category->id); ?>" class="btn btn-outline-primary mt-2">
<?php echo lang() === 'en' ? 'View Plans' : 'منصوبے دیکھیں'; ?> <i class="fas fa-arrow-right ms-2"></i>
</a></div></div></div>
<?php endforeach; ?>
</div></div></div>

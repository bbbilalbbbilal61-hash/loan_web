<div class="container"><div class="form-card mt-4"><div class="form-card-header">
<h2 class="form-card-title"><?php echo e(bilingualText($category, 'name')); ?></h2>
<p class="form-card-subtitle"><?php echo lang() === 'en' ? 'Select a loan plan' : 'قرض کا منصوبہ منتخب کریں'; ?></p>
</div>
<?php if (empty($plans)): ?><div class="alert alert-info"><?php echo lang() === 'en' ? 'No plans available for this category' : 'اس زمرے کے لیے کوئی منصوبہ دستیاب نہیں'; ?></div>
<?php else: ?>
<div class="row mt-4">
<?php foreach ($plans as $plan): ?>
<div class="col-md-4 mb-4"><div class="card h-100"><div class="card-header"><?php echo e(bilingualText($plan, 'plan_name')); ?></div><div class="card-body">
<div class="mb-3"><strong><?php echo lang() === 'en' ? 'Amount:' : 'رقم:'; ?></strong><br><?php echo formatCurrency($plan->min_amount); ?> - <?php echo formatCurrency($plan->max_amount); ?></div>
<div class="mb-3"><strong><?php echo lang() === 'en' ? 'Duration:' : 'مدت:'; ?></strong><br><?php echo $plan->duration_months; ?> <?php echo lang() === 'en' ? 'months' : 'ماہ'; ?></div>
<?php if ($plan->eligibility_en || $plan->eligibility_ur): ?>
<div class="mb-3"><strong><?php echo lang() === 'en' ? 'Eligibility:' : 'اہلیت:'; ?></strong><br><small class="text-gray"><?php echo e(bilingualText($plan, 'eligibility')); ?></small></div>
<?php endif; ?>
</div><div class="card-footer text-center">
<a href="<?php echo baseUrl('loan/apply/' . $category->id . '/' . $plan->id); ?>" class="btn btn-primary w-100">
<?php echo lang() === 'en' ? 'Apply for This Plan' : 'اس منصوبے کے لیے درخواست دیں'; ?>
</a></div></div></div>
<?php endforeach; ?>
</div>
<?php endif; ?>
<div class="text-center mt-4"><a href="<?php echo baseUrl('loan/categories'); ?>" class="btn btn-secondary"><?php echo lang() === 'en' ? 'Back to Categories' : 'زمروں پر واپس'; ?></a></div>
</div></div>

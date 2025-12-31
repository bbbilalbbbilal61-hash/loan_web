<div class="container"><div class="form-card mt-4">
<div class="form-card-header"><h2 class="form-card-title"><?php echo lang() === 'en' ? 'Review Your Application' : 'اپنی درخواست کا جائزہ لیں'; ?></h2>
<p class="form-card-subtitle"><?php echo lang() === 'en' ? 'Please review all information before submitting' : 'جمع کرانے سے پہلے تمام معلومات کا جائزہ لیں'; ?></p></div>

<div class="mb-4"><h5><?php echo lang() === 'en' ? 'Selected Loan' : 'منتخب شدہ قرض'; ?></h5>
<table class="table table-bordered"><tr><th><?php echo lang() === 'en' ? 'Category' : 'زمرہ'; ?></th><td><?php echo e(bilingualText($category, 'name')); ?></td></tr>
<tr><th><?php echo lang() === 'en' ? 'Plan' : 'منصوبہ'; ?></th><td><?php echo e(bilingualText($plan, 'plan_name')); ?></td></tr>
<tr><th><?php echo lang() === 'en' ? 'Amount Range' : 'رقم کی حد'; ?></th><td><?php echo formatCurrency($plan->min_amount); ?> - <?php echo formatCurrency($plan->max_amount); ?></td></tr>
<tr><th><?php echo lang() === 'en' ? 'Duration' : 'مدت'; ?></th><td><?php echo $plan->duration_months; ?> <?php echo lang() === 'en' ? 'months' : 'ماہ'; ?></td></tr>
</table></div>

<div class="mb-4"><h5><?php echo lang() === 'en' ? 'Your Information' : 'آپ کی معلومات'; ?></h5>
<table class="table table-bordered">
<?php foreach ($savedData as $key => $value): ?>
<?php if ($key !== 'csrf_token'): ?>
<tr><th><?php echo ucwords(str_replace('_', ' ', $key)); ?></th><td><?php echo e($value); ?></td></tr>
<?php endif; ?>
<?php endforeach; ?>
</table></div>

<form method="POST" action="<?php echo baseUrl('loan/submit'); ?>">
<?php echo csrfField(); ?>
<div class="alert alert-warning"><i class="fas fa-exclamation-triangle me-2"></i><?php echo lang() === 'en' ? 'By submitting, you confirm all information is accurate' : 'جمع کروا کر، آپ تصدیق کرتے ہیں کہ تمام معلومات درست ہیں'; ?></div>
<div class="text-end"><a href="<?php echo baseUrl('loan/step/1'); ?>" class="btn btn-secondary"><?php echo lang() === 'en' ? 'Edit' : 'ترمیم'; ?></a>
<button type="submit" class="btn btn-success btn-lg"><i class="fas fa-check me-2"></i><?php echo lang() === 'en' ? 'Submit Application' : 'درخواست جمع کرائیں'; ?></button></div>
</form></div></div>

<!-- Landing Page -->

<!-- Hero Slider -->
<?php if (!empty($heroImages)): ?>
<section class="hero-slider">
    <!-- Slides -->
    <div class="hero-slides">
        <?php foreach ($heroImages as $index => $image): ?>
        <div class="hero-slide <?php echo $index === 0 ? 'active' : ''; ?>">
            <img src="<?php echo baseUrl($image->image_path); ?>"
                 alt="<?php echo e(bilingualText($image, 'title')); ?>"
                 class="hero-slide-image">

            <div class="hero-slide-content">
                <h1 class="hero-slide-title">
                    <?php echo e(bilingualText($image, 'title')); ?>
                </h1>
                <p class="hero-slide-subtitle">
                    <?php echo e(bilingualText($image, 'subtitle')); ?>
                </p>
                <?php if ($image->button_text_en && $image->button_link): ?>
                <a href="<?php echo baseUrl($image->button_link); ?>"
                   class="hero-slide-button">
                    <?php echo e(bilingualText($image, 'button_text')); ?>
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Navigation Arrows -->
    <?php if (count($heroImages) > 1): ?>
    <div class="hero-slider-arrow prev" role="button" aria-label="Previous slide">
        <i class="fas fa-chevron-left"></i>
    </div>
    <div class="hero-slider-arrow next" role="button" aria-label="Next slide">
        <i class="fas fa-chevron-right"></i>
    </div>

    <!-- Navigation Dots -->
    <div class="hero-slider-dots">
        <?php foreach ($heroImages as $index => $image): ?>
        <div class="hero-slider-dot <?php echo $index === 0 ? 'active' : ''; ?>"
             data-slide="<?php echo $index; ?>"
             role="button"
             aria-label="Go to slide <?php echo $index + 1; ?>"></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>
<?php endif; ?>

<!-- About Loans Section -->
<?php
$aboutSection = array_filter($sections, function($s) { return $s->section_key === 'about'; });
$aboutSection = reset($aboutSection);
?>

<?php if ($aboutSection): ?>
<section id="about" class="py-5">
    <div class="container">
        <div class="form-card">
            <h2 class="form-card-title mb-3">
                <?php echo e(bilingualText($aboutSection, 'title')); ?>
            </h2>
            <p class="text-gray">
                <?php echo nl2br(e(bilingualText($aboutSection, 'content'))); ?>
            </p>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Loan Categories Section -->
<section id="categories" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3" style="color: var(--primary-green);">
                <?php echo lang() === 'en' ? 'Loan Categories' : 'قرض کی اقسام'; ?>
            </h2>
            <p class="text-gray">
                <?php echo lang() === 'en'
                    ? 'Choose from our range of loan options designed for your business needs'
                    : 'اپنی کاروباری ضروریات کے لیے ڈیزائن کیے گئے قرض کے اختیارات میں سے انتخاب کریں'; ?>
            </p>
        </div>

        <div class="row">
            <?php foreach ($categories as $category): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <?php if ($category->icon_url): ?>
                        <div class="mb-3">
                            <img src="<?php echo fileUrl($category->icon_url); ?>"
                                 alt="Icon"
                                 style="width: 60px; height: 60px; object-fit: contain;">
                        </div>
                        <?php endif; ?>

                        <h4 class="card-title mb-3" style="color: var(--primary-green);">
                            <?php echo e(bilingualText($category, 'name')); ?>
                        </h4>
                        <p class="card-text text-gray">
                            <?php echo e(bilingualText($category, 'description')); ?>
                        </p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Loan Plans Section -->
<section id="plans" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3" style="color: var(--primary-green);">
                <?php echo lang() === 'en' ? 'Loan Plans' : 'قرض کے منصوبے'; ?>
            </h2>
            <p class="text-gray">
                <?php echo lang() === 'en'
                    ? 'Flexible loan plans with competitive rates'
                    : 'مسابقتی شرح کے ساتھ لچکدار قرض کے منصوبے'; ?>
            </p>
        </div>

        <div class="row">
            <?php foreach ($plans as $plan): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <?php echo e(bilingualText($plan, 'plan_name')); ?>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <strong><?php echo lang() === 'en' ? 'Amount Range:' : 'رقم کی حد:'; ?></strong><br>
                            <?php echo formatCurrency($plan->min_amount); ?> - <?php echo formatCurrency($plan->max_amount); ?>
                        </div>
                        <div class="mb-3">
                            <strong><?php echo lang() === 'en' ? 'Duration:' : 'مدت:'; ?></strong><br>
                            <?php echo $plan->duration_months; ?>
                            <?php echo lang() === 'en' ? 'months' : 'ماہ'; ?>
                        </div>
                        <?php if ($plan->eligibility_en || $plan->eligibility_ur): ?>
                        <div class="mb-3">
                            <strong><?php echo lang() === 'en' ? 'Eligibility:' : 'اہلیت:'; ?></strong><br>
                            <small class="text-gray">
                                <?php echo e(bilingualText($plan, 'eligibility')); ?>
                            </small>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer text-center">
                        <a href="<?php echo baseUrl('register'); ?>" class="btn btn-primary w-100">
                            <i class="fas fa-hand-point-right me-2"></i>
                            <?php echo lang() === 'en' ? 'Apply Now' : 'ابھی درخواست دیں'; ?>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<?php
$howItWorksSection = array_filter($sections, function($s) { return $s->section_key === 'how_it_works'; });
$howItWorksSection = reset($howItWorksSection);
?>

<?php if ($howItWorksSection): ?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3" style="color: var(--primary-green);">
                <?php echo e(bilingualText($howItWorksSection, 'title')); ?>
            </h2>
        </div>

        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="step-circle mx-auto mb-3" style="width: 60px; height: 60px; font-size: 1.5rem; background: var(--primary-green); color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                            1
                        </div>
                        <h5><?php echo lang() === 'en' ? 'Register' : 'رجسٹر کریں'; ?></h5>
                        <p class="text-gray">
                            <?php echo lang() === 'en'
                                ? 'Create your account with CNIC'
                                : 'اپنا اکاؤنٹ CNIC کے ساتھ بنائیں'; ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="step-circle mx-auto mb-3" style="width: 60px; height: 60px; font-size: 1.5rem; background: var(--primary-green); color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                            2
                        </div>
                        <h5><?php echo lang() === 'en' ? 'Apply for Loan' : 'قرض کے لیے درخواست دیں'; ?></h5>
                        <p class="text-gray">
                            <?php echo lang() === 'en'
                                ? 'Fill the application form and upload documents'
                                : 'درخواست فارم پُر کریں اور دستاویزات اپ لوڈ کریں'; ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="step-circle mx-auto mb-3" style="width: 60px; height: 60px; font-size: 1.5rem; background: var(--primary-green); color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                            3
                        </div>
                        <h5><?php echo lang() === 'en' ? 'Get Approved' : 'منظوری حاصل کریں'; ?></h5>
                        <p class="text-gray">
                            <?php echo lang() === 'en'
                                ? 'Receive approval and get funded'
                                : 'منظوری حاصل کریں اور فنڈ حاصل کریں'; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Call to Action -->
<section class="py-5">
    <div class="container">
        <div class="form-card text-center">
            <h2 class="mb-3" style="color: var(--primary-green);">
                <?php echo lang() === 'en' ? 'Ready to Get Started?' : 'شروع کرنے کے لیے تیار ہیں؟'; ?>
            </h2>
            <p class="text-gray mb-4">
                <?php echo lang() === 'en'
                    ? 'Apply for a loan today and grow your business with S.P Foundation'
                    : 'آج ہی قرض کے لیے درخواست دیں اور ایس پی فاؤنڈیشن کے ساتھ اپنا کاروبار بڑھائیں'; ?>
            </p>
            <a href="<?php echo baseUrl('register'); ?>" class="btn btn-primary btn-lg px-5">
                <i class="fas fa-arrow-right me-2"></i>
                <?php echo lang() === 'en' ? 'Apply Now' : 'ابھی درخواست دیں'; ?>
            </a>
        </div>
    </div>
</section>

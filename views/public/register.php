<!-- Registration Page -->
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="form-card mt-4">
                <!-- Card Header -->
                <div class="form-card-header">
                    <h2 class="form-card-title">
                        <?php echo lang() === 'en' ? 'User Registration' : 'صارف رجسٹریشن'; ?>
                    </h2>
                    <p class="form-card-subtitle">
                        <?php echo lang() === 'en'
                            ? 'Create your account to apply for loans'
                            : 'قرض کے لیے درخواست دینے کے لیے اپنا اکاؤنٹ بنائیں'; ?>
                    </p>
                </div>

                <!-- Instruction Banner -->
                <div class="instruction-banner">
                    <i class="fas fa-info-circle icon"></i>
                    <p>
                        <?php echo lang() === 'en'
                            ? 'Please fill all required fields marked with (*)'
                            : 'براہ کرم (*) سے نشان زد تمام ضروری فیلڈز پُر کریں'; ?>
                    </p>
                </div>

                <!-- Registration Form -->
                <form method="POST" action="<?php echo baseUrl('register'); ?>" id="registrationForm">
                    <?php echo csrfField(); ?>

                    <!-- CNIC Field -->
                    <div class="form-group">
                        <label class="form-label">
                            <?php echo lang() === 'en' ? 'CNIC Number' : 'CNIC نمبر'; ?>
                            <span class="required">*</span>
                        </label>
                        <input type="text"
                               name="cnic"
                               class="form-control <?php echo Session::get('validation_errors')['cnic'] ?? false ? 'is-invalid' : ''; ?>"
                               placeholder="<?php echo lang() === 'en' ? 'xxxxx-xxxxxxx-x' : 'xxxxx-xxxxxxx-x'; ?>"
                               value="<?php echo e(old('cnic')); ?>"
                               maxlength="15"
                               required>
                        <?php if ($error = Session::get('validation_errors')['cnic'][0] ?? null): ?>
                            <div class="invalid-feedback"><?php echo e($error); ?></div>
                        <?php endif; ?>
                        <small class="help-text">
                            <?php echo lang() === 'en' ? 'Format: 12345-1234567-1' : 'فارمیٹ: 12345-1234567-1'; ?>
                        </small>
                    </div>

                    <!-- Email Field -->
                    <div class="form-group">
                        <label class="form-label">
                            <?php echo lang() === 'en' ? 'Email Address' : 'ای میل ایڈریس'; ?>
                        </label>
                        <input type="email"
                               name="email"
                               class="form-control <?php echo Session::get('validation_errors')['email'] ?? false ? 'is-invalid' : ''; ?>"
                               placeholder="<?php echo lang() === 'en' ? 'example@email.com' : 'مثال@ای میل.com'; ?>"
                               value="<?php echo e(old('email')); ?>">
                        <?php if ($error = Session::get('validation_errors')['email'][0] ?? null): ?>
                            <div class="invalid-feedback"><?php echo e($error); ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Phone Field -->
                    <div class="form-group">
                        <label class="form-label">
                            <?php echo lang() === 'en' ? 'Phone Number' : 'فون نمبر'; ?>
                        </label>
                        <input type="text"
                               name="phone"
                               class="form-control"
                               placeholder="<?php echo lang() === 'en' ? '03001234567' : '03001234567'; ?>"
                               value="<?php echo e(old('phone')); ?>">
                    </div>

                    <hr class="section-divider">

                    <!-- Password Field -->
                    <div class="form-group">
                        <label class="form-label">
                            <?php echo lang() === 'en' ? 'Password' : 'پاس ورڈ'; ?>
                            <span class="required">*</span>
                        </label>
                        <input type="password"
                               name="password"
                               class="form-control <?php echo Session::get('validation_errors')['password'] ?? false ? 'is-invalid' : ''; ?>"
                               placeholder="<?php echo lang() === 'en' ? 'Minimum 6 characters' : 'کم از کم 6 حروف'; ?>"
                               required>
                        <?php if ($error = Session::get('validation_errors')['password'][0] ?? null): ?>
                            <div class="invalid-feedback"><?php echo e($error); ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="form-group">
                        <label class="form-label">
                            <?php echo lang() === 'en' ? 'Confirm Password' : 'پاس ورڈ کی تصدیق کریں'; ?>
                            <span class="required">*</span>
                        </label>
                        <input type="password"
                               name="password_confirmation"
                               class="form-control <?php echo Session::get('validation_errors')['password_confirmation'] ?? false ? 'is-invalid' : ''; ?>"
                               placeholder="<?php echo lang() === 'en' ? 'Re-enter password' : 'پاس ورڈ دوبارہ درج کریں'; ?>"
                               required>
                        <?php if ($error = Session::get('validation_errors')['password_confirmation'][0] ?? null): ?>
                            <div class="invalid-feedback"><?php echo e($error); ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            <i class="fas fa-user-plus me-2"></i>
                            <?php echo t('register'); ?>
                        </button>
                    </div>

                    <!-- Login Link -->
                    <div class="text-center mt-3">
                        <p class="text-gray">
                            <?php echo lang() === 'en' ? 'Already have an account?' : 'پہلے سے اکاؤنٹ ہے؟'; ?>
                            <a href="<?php echo baseUrl('login'); ?>" style="color: var(--primary-green); font-weight: 500;">
                                <?php echo t('login'); ?>
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// Clear validation errors after displaying
Session::remove('validation_errors');
?>

<script>
// CNIC auto-formatting
document.querySelector('input[name="cnic"]').addEventListener('input', function(e) {
    let value = e.target.value.replace(/[^0-9]/g, '');

    if (value.length > 5) {
        value = value.substring(0, 5) + '-' + value.substring(5);
    }
    if (value.length > 13) {
        value = value.substring(0, 13) + '-' + value.substring(13);
    }
    if (value.length > 15) {
        value = value.substring(0, 15);
    }

    e.target.value = value;
});
</script>

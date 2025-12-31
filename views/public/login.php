<!-- Login Page -->
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="form-card mt-4">
                <!-- Card Header -->
                <div class="form-card-header">
                    <h2 class="form-card-title">
                        <?php echo lang() === 'en' ? 'User Login' : 'صارف لاگ ان'; ?>
                    </h2>
                    <p class="form-card-subtitle">
                        <?php echo lang() === 'en'
                            ? 'Login to access loan application system'
                            : 'قرض کی درخواست کے نظام تک رسائی کے لیے لاگ ان کریں'; ?>
                    </p>
                </div>

                <!-- Login Form -->
                <form method="POST" action="<?php echo baseUrl('login'); ?>">
                    <?php echo csrfField(); ?>

                    <!-- CNIC Field -->
                    <div class="form-group">
                        <label class="form-label">
                            <?php echo lang() === 'en' ? 'CNIC Number' : 'CNIC نمبر'; ?>
                            <span class="required">*</span>
                        </label>
                        <input type="text"
                               name="cnic"
                               class="form-control"
                               placeholder="<?php echo lang() === 'en' ? 'xxxxx-xxxxxxx-x' : 'xxxxx-xxxxxxx-x'; ?>"
                               value="<?php echo e(old('cnic')); ?>"
                               maxlength="15"
                               required
                               autofocus>
                        <small class="help-text">
                            <?php echo lang() === 'en' ? 'Enter your 13-digit CNIC' : 'اپنا 13 ہندسوں والا CNIC درج کریں'; ?>
                        </small>
                    </div>

                    <!-- Password Field -->
                    <div class="form-group">
                        <label class="form-label">
                            <?php echo lang() === 'en' ? 'Password' : 'پاس ورڈ'; ?>
                            <span class="required">*</span>
                        </label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="<?php echo lang() === 'en' ? 'Enter your password' : 'اپنا پاس ورڈ درج کریں'; ?>"
                               required>
                    </div>

                    <!-- CAPTCHA -->
                    <?php include __DIR__ . '/../components/captcha.php'; ?>

                    <!-- Submit Button -->
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            <?php echo t('login'); ?>
                        </button>
                    </div>

                    <!-- Register Link -->
                    <div class="text-center mt-3">
                        <p class="text-gray">
                            <?php echo lang() === 'en' ? "Don't have an account?" : 'اکاؤنٹ نہیں ہے؟'; ?>
                            <a href="<?php echo baseUrl('register'); ?>" style="color: var(--primary-green); font-weight: 500;">
                                <?php echo t('register'); ?>
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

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

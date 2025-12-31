<!-- CAPTCHA Component -->
<?php
// Generate CAPTCHA text
$captchaText = AuthController::generateCaptcha();
?>

<div class="form-group">
    <label class="form-label">
        <?php echo lang() === 'en' ? 'Security Code (CAPTCHA)' : 'سیکیورٹی کوڈ (CAPTCHA)'; ?>
        <span class="required">*</span>
    </label>

    <!-- CAPTCHA Display -->
    <div class="captcha-container mb-2" style="background: #f5f5f5; padding: 1rem; border-radius: 4px; border: 2px solid var(--border-gray); text-align: center;">
        <div style="font-family: 'Courier New', monospace; font-size: 2rem; font-weight: bold; letter-spacing: 8px; color: var(--primary-green); user-select: none;">
            <?php echo $captchaText; ?>
        </div>
        <button type="button"
                class="btn btn-sm btn-secondary mt-2"
                onclick="window.location.reload();">
            <i class="fas fa-sync-alt me-1"></i>
            <?php echo lang() === 'en' ? 'Refresh' : 'تازہ کریں'; ?>
        </button>
    </div>

    <!-- CAPTCHA Input -->
    <input type="text"
           name="captcha"
           class="form-control"
           placeholder="<?php echo lang() === 'en' ? 'Enter the code above' : 'اوپر کا کوڈ درج کریں'; ?>"
           maxlength="6"
           required
           autocomplete="off"
           style="text-transform: uppercase; letter-spacing: 4px; text-align: center; font-size: 1.25rem;">

    <small class="help-text">
        <?php echo lang() === 'en'
            ? 'Enter the 6-character code shown above'
            : 'اوپر دکھائے گئے 6 حروف کا کوڈ درج کریں'; ?>
    </small>
</div>

<script>
// Auto-uppercase CAPTCHA input
document.querySelector('input[name="captcha"]').addEventListener('input', function(e) {
    e.target.value = e.target.value.toUpperCase();
});
</script>

<?php
// Get settings as key-value pairs
$settingsArray = [];
foreach ($settings as $setting) {
    $settingsArray[$setting->setting_key] = $setting->setting_value;
}
?>

<div class="row">
    <div class="col-12">
        <h4 class="mb-4">
            <i class="fas fa-cog me-2"></i>System Settings
        </h4>
    </div>
</div>

<form method="POST" action="<?php echo baseUrl('admin/settings'); ?>" id="settingsForm">
    <?php echo csrfField(); ?>

    <div class="row">
        <!-- Left Column - General & Email Settings -->
        <div class="col-lg-8">
            <!-- General Settings -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-sliders-h me-2"></i>General Settings</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Site Name</label>
                            <input type="text" name="setting_site_name" class="form-control"
                                   value="<?php echo e($settingsArray['site_name'] ?? 'S.P Foundation'); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact Email</label>
                            <input type="email" name="setting_contact_email" class="form-control"
                                   value="<?php echo e($settingsArray['contact_email'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact Phone</label>
                            <input type="text" name="setting_contact_phone" class="form-control"
                                   value="<?php echo e($settingsArray['contact_phone'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Primary Color</label>
                            <input type="color" name="setting_primary_color" class="form-control form-control-color"
                                   value="<?php echo e($settingsArray['primary_color'] ?? '#0D6D4E'); ?>">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="setting_address" class="form-control" rows="2"><?php echo e($settingsArray['address'] ?? ''); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Email/SMTP Settings -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-envelope me-2"></i>Email Configuration (SMTP)</h5>
                    <div class="form-check form-switch mb-0">
                        <input type="checkbox" class="form-check-input" name="setting_email_enabled"
                               id="email_enabled" value="1" <?php echo ($settingsArray['email_enabled'] ?? '0') === '1' ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="email_enabled">Enable Email</label>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label">SMTP Host <span class="text-danger">*</span></label>
                            <input type="text" name="setting_smtp_host" class="form-control"
                                   value="<?php echo e($settingsArray['smtp_host'] ?? ''); ?>"
                                   placeholder="smtp.gmail.com">
                            <small class="text-muted">e.g., smtp.gmail.com, smtp-mail.outlook.com</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">SMTP Port <span class="text-danger">*</span></label>
                            <input type="number" name="setting_smtp_port" class="form-control"
                                   value="<?php echo e($settingsArray['smtp_port'] ?? '587'); ?>"
                                   placeholder="587">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">SMTP Username <span class="text-danger">*</span></label>
                            <input type="text" name="setting_smtp_username" class="form-control"
                                   value="<?php echo e($settingsArray['smtp_username'] ?? ''); ?>"
                                   placeholder="your-email@gmail.com">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">SMTP Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" name="setting_smtp_password" class="form-control"
                                       id="smtp_password" value="<?php echo e($settingsArray['smtp_password'] ?? ''); ?>"
                                       placeholder="App password or SMTP password">
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
                                    <i class="fas fa-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                            <small class="text-muted">For Gmail, use an App Password</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Encryption</label>
                            <select name="setting_smtp_encryption" class="form-select">
                                <option value="tls" <?php echo ($settingsArray['smtp_encryption'] ?? 'tls') === 'tls' ? 'selected' : ''; ?>>TLS (Recommended)</option>
                                <option value="ssl" <?php echo ($settingsArray['smtp_encryption'] ?? '') === 'ssl' ? 'selected' : ''; ?>>SSL</option>
                                <option value="" <?php echo ($settingsArray['smtp_encryption'] ?? '') === '' ? 'selected' : ''; ?>>None</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Debug Mode</label>
                            <div class="form-check form-switch mt-2">
                                <input type="checkbox" class="form-check-input" name="setting_smtp_debug"
                                       id="smtp_debug" value="1" <?php echo ($settingsArray['smtp_debug'] ?? '0') === '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="smtp_debug">Enable SMTP Debug Logging</label>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">From Email Address</label>
                            <input type="email" name="setting_email_from_address" class="form-control"
                                   value="<?php echo e($settingsArray['email_from_address'] ?? ''); ?>"
                                   placeholder="noreply@yourdomain.com">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">From Name</label>
                            <input type="text" name="setting_email_from_name" class="form-control"
                                   value="<?php echo e($settingsArray['email_from_name'] ?? 'S.P Foundation'); ?>"
                                   placeholder="S.P Foundation">
                        </div>
                    </div>

                    <!-- Test Connection -->
                    <div class="bg-light p-3 rounded mt-3">
                        <div class="row align-items-end">
                            <div class="col-md-6 mb-2 mb-md-0">
                                <label class="form-label">Test Email</label>
                                <input type="email" id="test_email" class="form-control" placeholder="Enter email to send test">
                            </div>
                            <div class="col-md-6">
                                <button type="button" class="btn btn-outline-primary me-2" onclick="testConnection()">
                                    <i class="fas fa-plug me-1"></i> Test Connection
                                </button>
                                <button type="button" class="btn btn-outline-success" onclick="sendTestEmail()">
                                    <i class="fas fa-paper-plane me-1"></i> Send Test Email
                                </button>
                            </div>
                        </div>
                        <div id="testResult" class="mt-3" style="display: none;"></div>
                    </div>
                </div>
            </div>

            <!-- Notification Settings -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bell me-2"></i>Notification Settings</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check form-switch mb-3">
                                <input type="checkbox" class="form-check-input" name="setting_notify_on_application"
                                       id="notify_on_application" value="1" <?php echo ($settingsArray['notify_on_application'] ?? '1') === '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="notify_on_application">
                                    Notify admin on new application
                                </label>
                            </div>
                            <div class="form-check form-switch mb-3">
                                <input type="checkbox" class="form-check-input" name="setting_notify_user_on_status"
                                       id="notify_user_on_status" value="1" <?php echo ($settingsArray['notify_user_on_status'] ?? '1') === '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="notify_user_on_status">
                                    Notify user on status change
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch mb-3">
                                <input type="checkbox" class="form-check-input" name="setting_send_welcome_email"
                                       id="send_welcome_email" value="1" <?php echo ($settingsArray['send_welcome_email'] ?? '1') === '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="send_welcome_email">
                                    Send welcome email on registration
                                </label>
                            </div>
                            <div class="form-check form-switch mb-3">
                                <input type="checkbox" class="form-check-input" name="setting_send_submission_email"
                                       id="send_submission_email" value="1" <?php echo ($settingsArray['send_submission_email'] ?? '1') === '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="send_submission_email">
                                    Send confirmation on application submission
                                </label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Admin Notification Email</label>
                            <input type="email" name="setting_admin_notification_email" class="form-control"
                                   value="<?php echo e($settingsArray['admin_notification_email'] ?? ''); ?>"
                                   placeholder="admin@yourdomain.com">
                            <small class="text-muted">Email address to receive admin notifications</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Help & Info -->
        <div class="col-lg-4">
            <!-- SMTP Providers Guide -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>SMTP Configuration Guide</h6>
                </div>
                <div class="card-body">
                    <div class="smtp-provider mb-3">
                        <strong>Gmail</strong>
                        <ul class="small mb-0">
                            <li>Host: smtp.gmail.com</li>
                            <li>Port: 587 (TLS) or 465 (SSL)</li>
                            <li>Use App Password (not regular password)</li>
                        </ul>
                    </div>
                    <div class="smtp-provider mb-3">
                        <strong>Outlook/Office 365</strong>
                        <ul class="small mb-0">
                            <li>Host: smtp-mail.outlook.com</li>
                            <li>Port: 587 (TLS)</li>
                        </ul>
                    </div>
                    <div class="smtp-provider mb-3">
                        <strong>Yahoo</strong>
                        <ul class="small mb-0">
                            <li>Host: smtp.mail.yahoo.com</li>
                            <li>Port: 587 (TLS) or 465 (SSL)</li>
                        </ul>
                    </div>
                    <div class="smtp-provider">
                        <strong>SendGrid</strong>
                        <ul class="small mb-0">
                            <li>Host: smtp.sendgrid.net</li>
                            <li>Port: 587 (TLS)</li>
                            <li>Username: apikey</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Gmail App Password Guide -->
            <div class="card mb-4">
                <div class="card-header bg-warning-subtle">
                    <h6 class="mb-0"><i class="fab fa-google me-2"></i>Gmail App Password</h6>
                </div>
                <div class="card-body small">
                    <p class="mb-2">To use Gmail SMTP:</p>
                    <ol class="mb-0">
                        <li>Enable 2-Factor Authentication on your Google Account</li>
                        <li>Go to Google Account > Security</li>
                        <li>Under "2-Step Verification", click on "App passwords"</li>
                        <li>Generate a new app password for "Mail"</li>
                        <li>Use the generated 16-character password</li>
                    </ol>
                </div>
            </div>

            <!-- Email Templates Info -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-envelope-open-text me-2"></i>Email Templates</h6>
                </div>
                <div class="card-body small">
                    <p>Available email templates:</p>
                    <ul class="mb-0">
                        <li><strong>Welcome</strong> - New user registration</li>
                        <li><strong>Application Submitted</strong> - Loan submission confirmation</li>
                        <li><strong>Application Approved</strong> - Approval notification</li>
                        <li><strong>Application Rejected</strong> - Rejection notification</li>
                        <li><strong>Pending Info</strong> - Additional info required</li>
                        <li><strong>Password Reset</strong> - Password reset link</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-secondary" onclick="location.reload()">
                            <i class="fas fa-undo me-1"></i> Reset
                        </button>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-1"></i> Save All Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
function togglePassword() {
    const input = document.getElementById('smtp_password');
    const icon = document.getElementById('toggleIcon');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

function testConnection() {
    const resultDiv = document.getElementById('testResult');
    resultDiv.style.display = 'block';
    resultDiv.innerHTML = '<div class="alert alert-info mb-0"><i class="fas fa-spinner fa-spin me-2"></i>Testing connection...</div>';

    // First save settings
    const form = document.getElementById('settingsForm');
    const formData = new FormData(form);

    fetch('<?php echo baseUrl("admin/settings"); ?>', {
        method: 'POST',
        body: formData
    }).then(() => {
        // Then test connection
        return fetch('<?php echo baseUrl("admin/settings/test-smtp"); ?>', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'}
        });
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            resultDiv.innerHTML = '<div class="alert alert-success mb-0"><i class="fas fa-check-circle me-2"></i>' + data.message + '</div>';
        } else {
            resultDiv.innerHTML = '<div class="alert alert-danger mb-0"><i class="fas fa-times-circle me-2"></i>' + data.message + '</div>';
        }
    })
    .catch(err => {
        resultDiv.innerHTML = '<div class="alert alert-danger mb-0"><i class="fas fa-times-circle me-2"></i>Error: ' + err.message + '</div>';
    });
}

function sendTestEmail() {
    const email = document.getElementById('test_email').value;
    if (!email) {
        alert('Please enter an email address');
        return;
    }

    const resultDiv = document.getElementById('testResult');
    resultDiv.style.display = 'block';
    resultDiv.innerHTML = '<div class="alert alert-info mb-0"><i class="fas fa-spinner fa-spin me-2"></i>Sending test email...</div>';

    // First save settings
    const form = document.getElementById('settingsForm');
    const formData = new FormData(form);

    fetch('<?php echo baseUrl("admin/settings"); ?>', {
        method: 'POST',
        body: formData
    }).then(() => {
        // Then send test email
        return fetch('<?php echo baseUrl("admin/settings/send-test-email"); ?>', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({email: email})
        });
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            resultDiv.innerHTML = '<div class="alert alert-success mb-0"><i class="fas fa-check-circle me-2"></i>' + data.message + '</div>';
        } else {
            resultDiv.innerHTML = '<div class="alert alert-danger mb-0"><i class="fas fa-times-circle me-2"></i>' + data.message + '</div>';
        }
    })
    .catch(err => {
        resultDiv.innerHTML = '<div class="alert alert-danger mb-0"><i class="fas fa-times-circle me-2"></i>Error: ' + err.message + '</div>';
    });
}
</script>

<style>
.smtp-provider {
    padding-bottom: 0.75rem;
    border-bottom: 1px solid #eee;
}
.smtp-provider:last-child {
    padding-bottom: 0;
    border-bottom: none;
}
.smtp-provider ul {
    padding-left: 1.25rem;
    margin-top: 0.25rem;
}
.form-control-color {
    width: 60px;
    padding: 0.375rem;
}
</style>

<?php
/**
 * Payment Settings Admin View
 */
$csrfToken = Session::generateCSRFToken();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title">Payment Gateway Settings</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo baseUrl('admin/dashboard'); ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?php echo baseUrl('admin/settings'); ?>">Settings</a></li>
            <li class="breadcrumb-item active">Payment</li>
        </ol>
    </nav>
</div>

<?php if (\Session::has('flash_success')): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <?php echo \Session::get('flash_success'); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (\Session::has('flash_error')): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?php echo \Session::get('flash_error'); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<form action="<?php echo baseUrl('admin/settings/payment/update'); ?>" method="POST" id="paymentSettingsForm">
    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">

    <!-- CashMaal Configuration -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>CashMaal Payment Gateway</h5>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="form-check form-switch">
                        <input type="checkbox" class="form-check-input" id="cashmaal_enabled"
                               name="cashmaal_enabled" value="true"
                               <?php echo ($cashmaalConfig['enabled'] ?? false) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="cashmaal_enabled">
                            <strong>Enable CashMaal</strong>
                            <small class="text-muted d-block">Enable this payment gateway for accepting payments</small>
                        </label>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="cashmaal_merchant_id" class="form-label">Merchant ID <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="cashmaal_merchant_id"
                               name="cashmaal_merchant_id"
                               value="<?php echo e($cashmaalConfig['merchant_id'] ?? ''); ?>"
                               placeholder="Enter CashMaal Merchant ID">
                        <small class="text-muted">Your CashMaal merchant account ID</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="cashmaal_api_key" class="form-label">API Key</label>
                        <input type="text" class="form-control" id="cashmaal_api_key"
                               name="cashmaal_api_key"
                               value="<?php echo e($cashmaalConfig['api_key'] ?? ''); ?>"
                               placeholder="Enter CashMaal API Key">
                        <small class="text-muted">Optional: API key for advanced features</small>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="cashmaal_secret_key" class="form-label">Secret Key <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="password" class="form-control" id="cashmaal_secret_key"
                           name="cashmaal_secret_key"
                           value="<?php echo e($cashmaalConfig['secret_key'] ?? ''); ?>"
                           placeholder="Enter CashMaal Secret Key">
                    <button type="button" class="btn btn-outline-secondary toggle-password"
                            data-target="cashmaal_secret_key">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <small class="text-danger">Keep this secret! Do not share with anyone.</small>
            </div>

            <div class="mb-3">
                <div class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" id="cashmaal_test_mode"
                           name="cashmaal_test_mode" value="true"
                           <?php echo ($cashmaalConfig['test_mode'] ?? true) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="cashmaal_test_mode">
                        Test Mode (Sandbox)
                        <small class="text-muted d-block">Enable testing without real payments</small>
                    </label>
                </div>
            </div>

            <div class="alert alert-info">
                <h6><i class="fas fa-info-circle me-2"></i>How to get cmaal.com credentials?</h6>
                <ol class="mb-0">
                    <li>Register at <a href="https://cmaal.com" target="_blank">cmaal.com</a></li>
                    <li>Complete merchant verification process</li>
                    <li>Go to Account > API Settings</li>
                    <li>Copy your Merchant ID and Secret Key</li>
                </ol>
            </div>

            <!-- Payment URLs for CashMaal Dashboard -->
            <div class="card mb-4 border-info">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-link me-2"></i>Required URLs for CashMaal</h6>
                </div>
                <div class="card-body">
                    <p class="small text-muted mb-3">Add these URLs to your cmaal.com merchant dashboard IPN/Callback settings:</p>

                    <div class="mb-2">
                        <label class="form-label small fw-bold text-primary">IPN/Callback URL</label>
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control" id="callbackUrl" value="<?php echo e($paymentUrls['callback_url']); ?>" readonly>
                            <button type="button" class="btn btn-outline-primary" onclick="copyToClipboard('callbackUrl')">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold text-success">Success URL</label>
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control" id="successUrl" value="<?php echo e($paymentUrls['success_url']); ?>" readonly>
                            <button type="button" class="btn btn-outline-success" onclick="copyToClipboard('successUrl')">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="form-label small fw-bold text-danger">Cancel URL</label>
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control" id="cancelUrl" value="<?php echo e($paymentUrls['cancel_url']); ?>" readonly>
                            <button type="button" class="btn btn-outline-danger" onclick="copyToClipboard('cancelUrl')">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <button type="button" class="btn btn-outline-primary" id="testGatewayBtn">
                <i class="fas fa-plug me-1"></i> Test Connection
            </button>
        </div>
    </div>

    <!-- Application Fee Settings -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-file-invoice me-2"></i>Application Fee</h5>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="form-check form-switch">
                        <input type="checkbox" class="form-check-input" id="application_fee_enabled"
                               name="application_fee_enabled" value="true"
                               <?php echo ($appFeeSettings['enabled'] ?? true) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="application_fee_enabled">
                            <strong>Enable Application Fee</strong>
                            <small class="text-muted d-block">Charge a fee for submitting loan applications</small>
                        </label>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="application_fee_amount" class="form-label">Fee Amount (PKR)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rs.</span>
                            <input type="number" class="form-control" id="application_fee_amount"
                                   name="application_fee_amount"
                                   value="<?php echo e($appFeeSettings['amount'] ?? 500); ?>"
                                   min="0" step="10">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="application_fee_description" class="form-label">Description</label>
                        <input type="text" class="form-control" id="application_fee_description"
                               name="application_fee_description"
                               value="<?php echo e($appFeeSettings['description'] ?? 'Loan Application Fee'); ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Processing Fee Settings -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="fas fa-calculator me-2"></i>Processing Fee</h5>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="form-check form-switch">
                        <input type="checkbox" class="form-check-input" id="processing_fee_enabled"
                               name="processing_fee_enabled" value="true"
                               <?php echo ($procFeeSettings['enabled'] ?? true) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="processing_fee_enabled">
                            <strong>Enable Processing Fee</strong>
                            <small class="text-muted d-block">Charge a percentage-based fee for loan processing</small>
                        </label>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="processing_fee_percentage" class="form-label">Fee Percentage (%)</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="processing_fee_percentage"
                                   name="processing_fee_percentage"
                                   value="<?php echo e($procFeeSettings['percentage'] ?? 1.5); ?>"
                                   min="0" max="100" step="0.1">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="processing_fee_min" class="form-label">Minimum Fee (PKR)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rs.</span>
                            <input type="number" class="form-control" id="processing_fee_min"
                                   name="processing_fee_min"
                                   value="<?php echo e($procFeeSettings['min'] ?? 500); ?>"
                                   min="0">
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="processing_fee_max" class="form-label">Maximum Fee (PKR)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rs.</span>
                            <input type="number" class="form-control" id="processing_fee_max"
                                   name="processing_fee_max"
                                   value="<?php echo e($procFeeSettings['max'] ?? 5000); ?>"
                                   min="0">
                        </div>
                    </div>
                </div>
            </div>

            <div class="alert alert-secondary">
                <strong>Example Calculation:</strong>
                For a loan of Rs. 100,000 with 1.5% processing fee:
                <br>Fee = Rs. 1,500 (within range of Rs. 500 - Rs. 5,000)
            </div>
        </div>
    </div>

    <!-- Payment Methods -->
    <div class="card mb-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="fas fa-wallet me-2"></i>Payment Methods</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="payment_methods" class="form-label">Default Payment Method</label>
                <select class="form-select" id="payment_methods" name="payment_methods">
                    <option value="all" <?php echo (($allSettings['general']['payment_methods']['value'] ?? 'all') === 'all') ? 'selected' : ''; ?>>
                        All Payment Methods
                    </option>
                    <option value="jazzcash" <?php echo (($allSettings['general']['payment_methods']['value'] ?? '') === 'jazzcash') ? 'selected' : ''; ?>>
                        JazzCash Only
                    </option>
                    <option value="easypaisa" <?php echo (($allSettings['general']['payment_methods']['value'] ?? '') === 'easypaisa') ? 'selected' : ''; ?>>
                        EasyPaisa Only
                    </option>
                    <option value="bank_card" <?php echo (($allSettings['general']['payment_methods']['value'] ?? '') === 'bank_card') ? 'selected' : ''; ?>>
                        Bank Cards Only
                    </option>
                </select>
                <small class="text-muted">Default payment method shown to users</small>
            </div>

            <div class="row mt-3">
                <div class="col-md-3 text-center">
                    <div class="p-3 border rounded">
                        <i class="fas fa-mobile-alt fa-2x text-primary mb-2"></i>
                        <h6>JazzCash</h6>
                        <small class="text-muted">Mobile Wallet</small>
                    </div>
                </div>
                <div class="col-md-3 text-center">
                    <div class="p-3 border rounded">
                        <i class="fas fa-phone fa-2x text-success mb-2"></i>
                        <h6>EasyPaisa</h6>
                        <small class="text-muted">Mobile Wallet</small>
                    </div>
                </div>
                <div class="col-md-3 text-center">
                    <div class="p-3 border rounded">
                        <i class="fas fa-credit-card fa-2x text-warning mb-2"></i>
                        <h6>Bank Cards</h6>
                        <small class="text-muted">Visa/MasterCard</small>
                    </div>
                </div>
                <div class="col-md-3 text-center">
                    <div class="p-3 border rounded">
                        <i class="fas fa-university fa-2x text-info mb-2"></i>
                        <h6>Bank Transfer</h6>
                        <small class="text-muted">Online Banking</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Submit Button -->
    <div class="d-flex justify-content-end gap-2">
        <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">
            <i class="fas fa-undo me-1"></i> Reset
        </button>
        <button type="submit" class="btn btn-success">
            <i class="fas fa-save me-1"></i> Save Settings
        </button>
    </div>
</form>

<!-- Test Connection Modal -->
<div class="modal fade" id="testConnectionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Test Payment Gateway</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="testConnectionResult"></div>
                <div class="text-center" id="testConnectionLoading" style="display: none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Testing connection...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = document.getElementById(this.dataset.target);
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });

    // Test gateway connection
    document.getElementById('testGatewayBtn').addEventListener('click', function() {
        const modal = new bootstrap.Modal(document.getElementById('testConnectionModal'));
        const resultDiv = document.getElementById('testConnectionResult');
        const loadingDiv = document.getElementById('testConnectionLoading');

        resultDiv.innerHTML = '';
        loadingDiv.style.display = 'block';
        modal.show();

        fetch('<?php echo baseUrl('admin/settings/payment/test-connection'); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            loadingDiv.style.display = 'none';
            if (data.success) {
                resultDiv.innerHTML = `
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        ${data.message}
                    </div>
                    <p class="mb-2"><strong>Test Payment URL:</strong></p>
                    <a href="${data.test_url}" target="_blank" class="btn btn-primary btn-sm">
                        <i class="fas fa-external-link-alt me-1"></i> Open Test Payment
                    </a>
                    <p class="text-muted small mt-2">Use this link to test the payment flow in a new tab.</p>
                `;
            } else {
                resultDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-times-circle me-2"></i>
                        ${data.message}
                    </div>
                `;
            }
        })
        .catch(err => {
            loadingDiv.style.display = 'none';
            resultDiv.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Connection error: ${err.message}
                </div>
            `;
        });
    });
});

function copyToClipboard(elementId) {
    const input = document.getElementById(elementId);
    input.select();
    input.setSelectionRange(0, 99999); // For mobile devices
    navigator.clipboard.writeText(input.value).then(function() {
        // Show toast notification
        alert('URL copied to clipboard!');
    }, function(err) {
        console.error('Could not copy text: ', err);
    });
}

function resetForm() {
    if (confirm('Are you sure you want to reset all settings to default?')) {
        document.getElementById('paymentSettingsForm').reset();
    }
}
</script>

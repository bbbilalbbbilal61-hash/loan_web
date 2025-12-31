<?php
/**
 * Payment Checkout Page
 */
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="fas fa-credit-card me-2"></i>Payment Details</h4>
                </div>
                <div class="card-body">
                    <!-- Application Info -->
                    <div class="alert alert-info mb-4">
                        <h6 class="alert-heading">Loan Application #<?php echo e($application['application_number']); ?></h6>
                        <p class="mb-0">
                            <strong>Requested Amount:</strong> Rs. <?php echo number_format($application['requested_amount'] ?? 0); ?>
                            <br>
                            <strong>Duration:</strong> <?php echo e($application['duration_months'] ?? 0); ?> months
                        </p>
                    </div>

                    <!-- Fee Breakdown -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Fee Breakdown</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered mb-0">
                                <tr>
                                    <td>Application Fee</td>
                                    <td class="text-end">Rs. <?php echo number_format($applicationFee, 2); ?></td>
                                </tr>
                                <?php if ($processingFee > 0): ?>
                                <tr>
                                    <td>Processing Fee (<?php echo e($procFeeSettings['percentage']); ?>%)</td>
                                    <td class="text-end">Rs. <?php echo number_format($processingFee, 2); ?></td>
                                </tr>
                                <?php endif; ?>
                                <tr class="table-active">
                                    <td><strong>Total Amount</strong></td>
                                    <td class="text-end"><strong>Rs. <?php echo number_format($totalFee, 2); ?></strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Payment Form -->
                    <form id="paymentForm">
                        <input type="hidden" name="application_id" value="<?php echo $application['id']; ?>">
                        <input type="hidden" name="payment_type" value="application_fee">
                        <input type="hidden" name="amount" value="<?php echo $totalFee; ?>">

                        <div class="mb-4">
                            <label class="form-label">Select Payment Type</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="form-check payment-type-option">
                                        <input type="radio" class="form-check-input" name="payment_type_select"
                                               id="type_application" value="application_fee"
                                               checked onchange="updateAmount(<?php echo $applicationFee; ?>)">
                                        <label class="form-check-label w-100 p-3 border rounded" for="type_application">
                                            <i class="fas fa-file-alt fa-2x d-block mb-2 text-primary"></i>
                                            <strong>Application Fee</strong>
                                            <small class="d-block text-muted">Rs. <?php echo number_format($applicationFee, 2); ?></small>
                                        </label>
                                    </div>
                                </div>
                                <?php if ($processingFee > 0): ?>
                                <div class="col-6">
                                    <div class="form-check payment-type-option">
                                        <input type="radio" class="form-check-input" name="payment_type_select"
                                               id="type_processing" value="processing_fee"
                                               onchange="updateAmount(<?php echo $processingFee; ?>)">
                                        <label class="form-check-label w-100 p-3 border rounded" for="type_processing">
                                            <i class="fas fa-calculator fa-2x d-block mb-2 text-info"></i>
                                            <strong>Processing Fee</strong>
                                            <small class="d-block text-muted">Rs. <?php echo number_format($processingFee, 2); ?></small>
                                        </label>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- User Info Preview -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Payment From</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label class="text-muted small">Name</label>
                                        <p class="mb-0"><?php echo e($user['first_name'] . ' ' . $user['last_name']); ?></p>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="text-muted small">Email</label>
                                        <p class="mb-0"><?php echo e($user['email']); ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small">Phone</label>
                                        <p class="mb-0"><?php echo e($user['phone'] ?? 'N/A'); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg" id="payBtn">
                                <i class="fas fa-lock me-2"></i>
                                Pay Rs. <span id="payAmount"><?php echo number_format($totalFee, 2); ?></span>
                            </button>
                            <a href="<?php echo baseUrl('dashboard'); ?>" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>

                    <div class="mt-4 text-center">
                        <div class="d-flex justify-content-center align-items-center gap-3 text-muted small">
                            <span><i class="fas fa-shield-alt me-1 text-success"></i> Secure Payment</span>
                            <span>|</span>
                            <span><i class="fas fa-lock me-1 text-success"></i> SSL Encrypted</span>
                            <span>|</span>
                            <span><i class="fas fa-check-circle me-1 text-success"></i> Verified Gateway</span>
                        </div>
                        <img src="https://via.placeholder.com/300x50?text=Payment+Methods:+JazzCash+|+EasyPaisa+|+Bank+Cards"
                             alt="Payment Methods" class="mt-3 img-fluid" style="max-height: 40px;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="paymentLoading" class="position-fixed top-0 start-0 w-100 h-100 bg-white d-flex align-items-center justify-content-center" style="z-index: 9999; display: none;">
    <div class="text-center">
        <div class="spinner-border text-success" style="width: 3rem; height: 3rem;" role="status">
            <span class="visually-hidden">Processing...</span>
        </div>
        <h5 class="mt-3">Processing Payment...</h5>
        <p class="text-muted">Please do not close this window.</p>
    </div>
</div>

<script>
function updateAmount(amount) {
    document.getElementById('payAmount').textContent = amount.toLocaleString('en-PK', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    document.querySelector('input[name="amount"]').value = amount;
    document.querySelector('input[name="payment_type"]').value = document.querySelector('input[name="payment_type_select"]:checked').value;
}

document.getElementById('paymentForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const btn = document.getElementById('payBtn');
    const loading = document.getElementById('paymentLoading');

    // Show loading
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
    loading.style.display = 'flex';

    const formData = {
        application_id: this.querySelector('[name="application_id"]').value,
        payment_type: this.querySelector('[name="payment_type"]').value,
        amount: this.querySelector('[name="amount"]').value
    };

    fetch('<?php echo baseUrl('payment/process'); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(formData)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Redirect to payment gateway
            window.location.href = data.payment_url;
        } else {
            loading.style.display = 'none';
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-lock me-2"></i>Pay Rs. ' + parseFloat(formData.amount).toLocaleString();
            alert('Error: ' + data.error);
        }
    })
    .catch(err => {
        loading.style.display = 'none';
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-lock me-2"></i>Pay Rs. ' + parseFloat(formData.amount).toLocaleString();
        alert('An error occurred. Please try again.');
        console.error(err);
    });
});
</script>

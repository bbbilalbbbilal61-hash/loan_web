<?php
/**
 * Payment History Page
 */
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="page-title">Payment History</h4>
        <a href="<?php echo baseUrl('dashboard'); ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>

    <?php if (empty($payments)): ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-receipt text-muted" style="font-size: 4rem;"></i>
                <h5 class="mt-3">No Payment History</h5>
                <p class="text-muted">You haven't made any payments yet.</p>
            </div>
        </div>
    <?php else: ?>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Your Payments</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($payments as $payment): ?>
                            <tr>
                                <td>
                                    <code><?php echo e($payment['order_id']); ?></code>
                                </td>
                                <td>
                                    <?php echo e(Payment::getTypeDisplayName($payment['type'])); ?>
                                </td>
                                <td>
                                    <strong>Rs. <?php echo number_format($payment['amount'], 2); ?></strong>
                                </td>
                                <td>
                                    <span class="badge bg-<?php
                                        echo $payment['status'] === 'completed' ? 'success' :
                                            ($payment['status'] === 'failed' ? 'danger' :
                                            ($payment['status'] === 'cancelled' ? 'warning' : 'secondary'));
                                    ?>">
                                        <?php echo e(Payment::getStatusDisplayName($payment['status'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo e(date('d M Y, h:i A', strtotime($payment['created_at']))); ?>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                            onclick="viewPaymentDetails(<?php echo $payment['id']; ?>)">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Payment Summary -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-muted">Total Paid</h6>
                        <h4 class="text-success">
                            Rs. <?php
                                $totalPaid = 0;
                                foreach ($payments as $p) {
                                    if ($p['status'] === 'completed') {
                                        $totalPaid += $p['amount'];
                                    }
                                }
                                echo number_format($totalPaid, 2);
                            ?>
                        </h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-muted">Total Transactions</h6>
                        <h4><?php echo count($payments); ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-muted">Pending Payments</h6>
                        <h4 class="text-warning">
                            <?php
                                $pending = 0;
                                foreach ($payments as $p) {
                                    if ($p['status'] === 'pending') {
                                        $pending++;
                                    }
                                }
                                echo $pending;
                            ?>
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Payment Details Modal -->
<div class="modal fade" id="paymentDetailsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Payment Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="paymentDetailsContent">
                Loading...
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function viewPaymentDetails(paymentId) {
    const modal = new bootstrap.Modal(document.getElementById('paymentDetailsModal'));
    const content = document.getElementById('paymentDetailsContent');

    content.innerHTML = '<div class="text-center py-4"><div class="spinner-border"></div></div>';
    modal.show();

    // In a real app, fetch payment details via AJAX
    // For now, show basic info
    content.innerHTML = `
        <div class="text-center text-muted py-4">
            <i class="fas fa-info-circle fa-3x mb-3"></i>
            <p>Detailed payment information will be shown here.</p>
            <small>Payment ID: ${paymentId}</small>
        </div>
    `;
}
</script>

<?php
/**
 * Payment Result Page
 */
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow text-center">
                <div class="card-body p-5">
                    <?php if ($status === 'success'): ?>
                        <div class="mb-4">
                            <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
                        </div>
                        <h3 class="text-success">Payment Successful!</h3>
                        <p class="text-muted">Your payment has been processed successfully.</p>
                    <?php elseif ($status === 'failed'): ?>
                        <div class="mb-4">
                            <i class="fas fa-times-circle text-danger" style="font-size: 5rem;"></i>
                        </div>
                        <h3 class="text-danger">Payment Failed</h3>
                        <p class="text-muted"><?php echo e($message); ?></p>
                    <?php elseif ($status === 'cancelled'): ?>
                        <div class="mb-4">
                            <i class="fas fa-ban text-warning" style="font-size: 5rem;"></i>
                        </div>
                        <h3 class="text-warning">Payment Cancelled</h3>
                        <p class="text-muted">Your payment was cancelled. You can try again.</p>
                    <?php else: ?>
                        <div class="mb-4">
                            <i class="fas fa-clock text-info" style="font-size: 5rem;"></i>
                        </div>
                        <h3 class="text-info">Payment Pending</h3>
                        <p class="text-muted">Your payment is being processed. Please wait.</p>
                    <?php endif; ?>

                    <?php if (!empty($payment)): ?>
                        <div class="card bg-light mt-4">
                            <div class="card-body text-start">
                                <h6>Payment Details:</h6>
                                <table class="table table-sm mb-0">
                                    <tr>
                                        <td><strong>Order ID:</strong></td>
                                        <td><?php echo e($payment['order_id']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Amount:</strong></td>
                                        <td>Rs. <?php echo number_format($payment['amount'], 2); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Status:</strong></td>
                                        <td>
                                            <span class="badge bg-<?php
                                                echo $payment['status'] === 'completed' ? 'success' :
                                                    ($payment['status'] === 'failed' ? 'danger' :
                                                    ($payment['status'] === 'cancelled' ? 'warning' : 'secondary'));
                                            ?>">
                                                <?php echo e(Payment::getStatusDisplayName($payment['status'])); ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Date:</strong></td>
                                        <td><?php echo e($payment['created_at']); ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="d-grid gap-2 mt-4">
                        <?php if ($status === 'success'): ?>
                            <a href="<?php echo baseUrl('dashboard'); ?>" class="btn btn-success">
                                <i class="fas fa-home me-2"></i> Go to Dashboard
                            </a>
                        <?php elseif ($status === 'failed' || $status === 'cancelled'): ?>
                            <a href="<?php echo baseUrl('payment/initiate/' . ($payment['application_id'] ?? '')); ?>" class="btn btn-primary">
                                <i class="fas fa-redo me-2"></i> Try Again
                            </a>
                            <a href="<?php echo baseUrl('dashboard'); ?>" class="btn btn-outline-secondary">
                                Go to Dashboard
                            </a>
                        <?php else: ?>
                            <a href="<?php echo baseUrl('dashboard'); ?>" class="btn btn-primary">
                                <i class="fas fa-home me-2"></i> Go to Dashboard
                            </a>
                        <?php endif; ?>
                    </div>

                    <div class="mt-4 text-muted small">
                        <p>Need help? <a href="<?php echo baseUrl('contact'); ?>">Contact Support</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

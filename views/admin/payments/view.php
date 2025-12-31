<?php
/**
 * Admin Payment Details View
 */
$csrfToken = Session::generateCSRFToken();

$gatewayResponse = json_decode($payment['gateway_response'] ?? '{}', true) ?? [];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="page-title">Payment #<?php echo e($payment['order_id']); ?></h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo baseUrl('admin/dashboard'); ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?php echo baseUrl('admin/payments'); ?>">Payments</a></li>
                <li class="breadcrumb-item active"><?php echo e($payment['order_id']); ?></li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo baseUrl('admin/payments'); ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>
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

<div class="row">
    <!-- Payment Details -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Payment Information</h5>
                <span class="badge bg-<?php
                    echo $payment['status'] === 'completed' ? 'success' :
                        ($payment['status'] === 'failed' ? 'danger' :
                        ($payment['status'] === 'cancelled' ? 'warning' :
                        ($payment['status'] === 'pending' ? 'secondary' : 'info')));
                ?> fs-6">
                    <?php echo e(Payment::getStatusDisplayName($payment['status'])); ?>
                </span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <td class="text-muted" style="width: 40%;">Order ID:</td>
                                <td><code><?php echo e($payment['order_id']); ?></code></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Transaction ID:</td>
                                <td><code><?php echo e($payment['transaction_id'] ?? 'N/A'); ?></code></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Amount:</td>
                                <td><strong class="fs-5">Rs. <?php echo number_format($payment['amount'], 2); ?></strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Currency:</td>
                                <td><?php echo e($payment['currency']); ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <td class="text-muted" style="width: 40%;">Payment Type:</td>
                                <td><?php echo e(Payment::getTypeDisplayName($payment['type'])); ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Method:</td>
                                <td><?php echo e(ucfirst($payment['payment_method'])); ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Created:</td>
                                <td><?php echo e(date('d M Y, h:i A', strtotime($payment['created_at']))); ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Updated:</td>
                                <td><?php echo e(date('d M Y, h:i A', strtotime($payment['updated_at']))); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Customer Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="text-muted small">Name</label>
                            <p class="mb-0 fw-bold"><?php echo e($payment['customer_name']); ?></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="text-muted small">Email</label>
                            <p class="mb-0"><?php echo e($payment['customer_email']); ?></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="text-muted small">Phone</label>
                            <p class="mb-0"><?php echo e($payment['customer_phone'] ?? 'N/A'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gateway Response -->
        <?php if (!empty($gatewayResponse)): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Gateway Response</h5>
            </div>
            <div class="card-body">
                <pre class="bg-light p-3 rounded mb-0" style="max-height: 300px; overflow: auto;"><?php
                    echo json_encode($gatewayResponse, JSON_PRETTY_PRINT);
                ?></pre>
            </div>
        </div>
        <?php endif; ?>

        <!-- Payment Logs -->
        <?php if (!empty($logs)): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Activity Log</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Time</th>
                                <th>Action</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($logs as $log): ?>
                            <tr>
                                <td><?php echo e(date('d M Y, h:i A', strtotime($log['created_at']))); ?></td>
                                <td><?php echo e($log['action']); ?></td>
                                <td><code><?php echo e($log['ip_address'] ?? 'N/A'); ?></code></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Sidebar Actions -->
    <div class="col-lg-4">
        <!-- Update Status -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Update Status</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo baseUrl('admin/payments/status/' . $payment['id']); ?>" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">

                    <div class="mb-3">
                        <label class="form-label">New Status</label>
                        <select class="form-select" name="status">
                            <option value="pending" <?php echo $payment['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="processing" <?php echo $payment['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                            <option value="completed" <?php echo $payment['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="failed" <?php echo $payment['status'] === 'failed' ? 'selected' : ''; ?>>Failed</option>
                            <option value="cancelled" <?php echo $payment['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            <option value="refunded" <?php echo $payment['status'] === 'refunded' ? 'selected' : ''; ?>>Refunded</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Admin Remarks</label>
                        <textarea class="form-control" name="admin_remarks" rows="3"
                                  placeholder="Add notes about this status change..."><?php
                            echo e($payment['admin_remarks'] ?? '');
                        ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-1"></i> Update Status
                    </button>
                </form>
            </div>
        </div>

        <!-- Related Records -->
        <?php if ($application || $user): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Related Records</h5>
            </div>
            <div class="card-body">
                <?php if ($application): ?>
                <div class="mb-3">
                    <label class="text-muted small">Application</label>
                    <p class="mb-0">
                        <a href="<?php echo baseUrl('admin/applications/view/' . $application['id']); ?>" target="_blank">
                            #<?php echo e($application['application_number']); ?>
                        </a>
                        <br>
                        <small class="text-muted">Rs. <?php echo number_format($application['requested_amount'] ?? 0, 2); ?></small>
                    </p>
                </div>
                <?php endif; ?>

                <?php if ($user): ?>
                <div>
                    <label class="text-muted small">User</label>
                    <p class="mb-0">
                        <?php echo e($user['first_name'] . ' ' . $user['last_name']); ?>
                        <br>
                        <small class="text-muted"><?php echo e($user['email']); ?></small>
                    </p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Actions -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?php echo baseUrl('admin/payments/export?order_id=' . $payment['order_id']); ?>"
                       class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-download me-1"></i> Download Receipt
                    </a>
                    <?php if (isSuperAdmin() && in_array($payment['status'], ['failed', 'cancelled'])): ?>
                    <form action="<?php echo baseUrl('admin/payments/delete/' . $payment['id']); ?>" method="POST"
                          onsubmit="return confirm('Are you sure? This cannot be undone.');">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                            <i class="fas fa-trash me-1"></i> Delete Record
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

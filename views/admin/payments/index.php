<?php
/**
 * Admin Payments Index View
 */
$csrfToken = Session::generateCSRFToken();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title">Payment Management</h4>
    <div class="d-flex gap-2">
        <a href="<?php echo baseUrl('admin/payments/stats'); ?>" class="btn btn-outline-info">
            <i class="fas fa-chart-bar me-1"></i> Statistics
        </a>
        <a href="<?php echo baseUrl('admin/payments/export') . '?' . http_build_query($_GET); ?>" class="btn btn-outline-success">
            <i class="fas fa-file-export me-1"></i> Export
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

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6 class="mb-2">Total Payments</h6>
                <h3><?php echo $stats['total']; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6 class="mb-2">Completed</h6>
                <h3><?php echo $stats['by_status']['completed']['count'] ?? 0; ?></h3>
                <small>Rs. <?php echo number_format($stats['by_status']['completed']['total'] ?? 0, 0); ?></small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h6 class="mb-2">Pending</h6>
                <h3><?php echo $stats['by_status']['pending']['count'] ?? 0; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h6 class="mb-2">Failed</h6>
                <h3><?php echo $stats['by_status']['failed']['count'] ?? 0; ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo baseUrl('admin/payments'); ?>" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text" class="form-control" name="search" placeholder="Order ID, Name..."
                       value="<?php echo e($_GET['search'] ?? ''); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select class="form-select" name="status">
                    <option value="">All Statuses</option>
                    <option value="pending" <?php echo (($_GET['status'] ?? '') === 'pending') ? 'selected' : ''; ?>>Pending</option>
                    <option value="processing" <?php echo (($_GET['status'] ?? '') === 'processing') ? 'selected' : ''; ?>>Processing</option>
                    <option value="completed" <?php echo (($_GET['status'] ?? '') === 'completed') ? 'selected' : ''; ?>>Completed</option>
                    <option value="failed" <?php echo (($_GET['status'] ?? '') === 'failed') ? 'selected' : ''; ?>>Failed</option>
                    <option value="cancelled" <?php echo (($_GET['status'] ?? '') === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-1"></i> Filter
                </button>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <a href="<?php echo baseUrl('admin/payments'); ?>" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-redo me-1"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Payments Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">All Payments</h5>
        <span class="badge bg-secondary"><?php echo $total; ?> total</span>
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
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-receipt text-muted" style="font-size: 3rem;"></i>
                            <p class="mt-2 text-muted">No payments found</p>
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td>
                                <code><?php echo e($payment['order_id']); ?></code>
                                <?php if ($payment['transaction_id']): ?>
                                <br><small class="text-muted">TXN: <?php echo e(substr($payment['transaction_id'], 0, 15)); ?>...</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-secondary"><?php echo e(Payment::getTypeDisplayName($payment['type'])); ?></span>
                            </td>
                            <td>
                                <strong>Rs. <?php echo number_format($payment['amount'], 2); ?></strong>
                            </td>
                            <td>
                                <span class="badge bg-<?php
                                    echo $payment['status'] === 'completed' ? 'success' :
                                        ($payment['status'] === 'failed' ? 'danger' :
                                        ($payment['status'] === 'cancelled' ? 'warning' :
                                        ($payment['status'] === 'pending' ? 'secondary' : 'info')));
                                ?>">
                                    <?php echo e(Payment::getStatusDisplayName($payment['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <?php echo e($payment['customer_name']); ?>
                                <br><small class="text-muted"><?php echo e($payment['customer_email']); ?></small>
                            </td>
                            <td>
                                <?php echo e(date('d M Y', strtotime($payment['created_at']))); ?>
                                <br><small class="text-muted"><?php echo e(date('h:i A', strtotime($payment['created_at']))); ?></small>
                            </td>
                            <td>
                                <a href="<?php echo baseUrl('admin/payments/view/' . $payment['id']); ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($total > $perPage): ?>
    <div class="card-footer">
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center mb-0">
                <?php
                $totalPages = ceil($total / $perPage);
                $currentPage = $page;

                // Build query string for pagination
                $queryParams = $_GET;
                unset($queryParams['page']);
                $queryString = !empty($queryParams) ? '?' . http_build_query($queryParams) . '&' : '?';
                ?>

                <?php if ($currentPage > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="<?php echo baseUrl('admin/payments' . $queryString . 'page=' . ($currentPage - 1)); ?>">Previous</a>
                </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i == 1 || $i == $totalPages || ($i >= $currentPage - 2 && $i <= $currentPage + 2)): ?>
                    <li class="page-item <?php echo $i == $currentPage ? 'active' : ''; ?>">
                        <a class="page-link" href="<?php echo baseUrl('admin/payments' . $queryString . 'page=' . $i); ?>"><?php echo $i; ?></a>
                    </li>
                    <?php elseif ($i == $currentPage - 3 || $i == $currentPage + 3): ?>
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($currentPage < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="<?php echo baseUrl('admin/payments' . $queryString . 'page=' . ($currentPage + 1)); ?>">Next</a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>

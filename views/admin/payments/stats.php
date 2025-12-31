<?php
/**
 * Admin Payment Statistics View
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="page-title">Payment Statistics</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo baseUrl('admin/dashboard'); ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?php echo baseUrl('admin/payments'); ?>">Payments</a></li>
                <li class="breadcrumb-item active">Statistics</li>
            </ol>
        </nav>
    </div>
    <a href="<?php echo baseUrl('admin/payments'); ?>" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back to Payments
    </a>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="mb-2 text-white-50">Total Payments</p>
                        <h2 class="mb-0"><?php echo number_format($stats['total']); ?></h2>
                    </div>
                    <i class="fas fa-receipt fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="mb-2 text-white-50">Total Revenue</p>
                        <h2 class="mb-0">Rs. <?php echo number_format($stats['total_amount'], 0); ?></h2>
                    </div>
                    <i class="fas fa-money-bill-wave fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="mb-2 text-white-50">Completed</p>
                        <h2 class="mb-0"><?php echo number_format($stats['by_status']['completed']['count'] ?? 0); ?></h2>
                        <small class="text-white-50">Rs. <?php echo number_format($stats['by_status']['completed']['total'] ?? 0, 0); ?></small>
                    </div>
                    <i class="fas fa-check-circle fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="mb-2 text-dark-50">Pending</p>
                        <h2 class="mb-0"><?php echo number_format($stats['by_status']['pending']['count'] ?? 0); ?></h2>
                        <small class="text-dark-50">Rs. <?php echo number_format($stats['by_status']['pending']['total'] ?? 0, 0); ?></small>
                    </div>
                    <i class="fas fa-clock fa-2x text-dark-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Status Breakdown -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">By Status</h5>
            </div>
            <div class="card-body">
                <?php foreach ($stats['by_status'] as $status => $data): ?>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <span class="badge bg-<?php
                            echo $status === 'completed' ? 'success' :
                                ($status === 'failed' ? 'danger' :
                                ($status === 'cancelled' ? 'warning' :
                                ($status === 'pending' ? 'secondary' : 'info')));
                        ?>">
                            <?php echo e(Payment::getStatusDisplayName($status)); ?>
                        </span>
                    </div>
                    <div class="text-end">
                        <div><?php echo number_format($data['count']); ?> payments</div>
                        <small class="text-muted">Rs. <?php echo number_format($data['total'], 0); ?></small>
                    </div>
                </div>
                <div class="progress mb-3" style="height: 10px;">
                    <div class="progress-bar bg-<?php
                        echo $status === 'completed' ? 'success' :
                            ($status === 'failed' ? 'danger' :
                            ($status === 'cancelled' ? 'warning' :
                            ($status === 'pending' ? 'secondary' : 'info')));
                    ?>"
                         style="width: <?php echo $stats['total'] > 0 ? ($data['count'] / $stats['total'] * 100) : 0; ?>%">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Type Breakdown -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">By Payment Type</h5>
            </div>
            <div class="card-body">
                <?php foreach ($stats['by_type'] as $type => $data): ?>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <span class="badge bg-secondary"><?php echo e(Payment::getTypeDisplayName($type)); ?></span>
                    </div>
                    <div class="text-end">
                        <div><?php echo number_format($data['count']); ?> payments</div>
                        <small class="text-muted">Rs. <?php echo number_format($data['total'], 0); ?></small>
                    </div>
                </div>
                <div class="progress mb-3" style="height: 10px;">
                    <div class="progress-bar bg-secondary" style="width: <?php echo $stats['total'] > 0 ? ($data['count'] / $stats['total'] * 100) : 0; ?>%"></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Recent Payments -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">Recent Payments</h5>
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
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stats['recent'] as $payment): ?>
                    <tr>
                        <td>
                            <a href="<?php echo baseUrl('admin/payments/view/' . $payment['id']); ?>">
                                <code><?php echo e($payment['order_id']); ?></code>
                            </a>
                        </td>
                        <td><?php echo e(Payment::getTypeDisplayName($payment['type'])); ?></td>
                        <td><strong>Rs. <?php echo number_format($payment['amount'], 2); ?></strong></td>
                        <td>
                            <span class="badge bg-<?php
                                echo $payment['status'] === 'completed' ? 'success' :
                                    ($payment['status'] === 'failed' ? 'danger' :
                                    ($payment['status'] === 'cancelled' ? 'warning' : 'secondary'));
                            ?>">
                                <?php echo e(Payment::getStatusDisplayName($payment['status'])); ?>
                            </span>
                        </td>
                        <td><?php echo e($payment['customer_name']); ?></td>
                        <td><?php echo e(date('d M Y, h:i A', strtotime($payment['created_at']))); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

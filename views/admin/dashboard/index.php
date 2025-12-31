<!-- Admin Dashboard -->

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <!-- Total Users -->
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="icon me-3">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Users</div>
                    <div class="fs-3 fw-bold"><?php echo formatNumber($stats['total_users']); ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Applications -->
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="icon me-3">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Applications</div>
                    <div class="fs-3 fw-bold"><?php echo formatNumber($stats['total_applications']); ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Applications -->
    <div class="col-md-3">
        <div class="stat-card" style="border-left-color: #FBC02D;">
            <div class="d-flex align-items-center">
                <div class="icon me-3" style="background: rgba(251, 192, 45, 0.1); color: #FBC02D;">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <div class="text-muted small">Pending</div>
                    <div class="fs-3 fw-bold"><?php echo formatNumber($stats['pending_applications']); ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Approved Applications -->
    <div class="col-md-3">
        <div class="stat-card" style="border-left-color: #4CAF50;">
            <div class="d-flex align-items-center">
                <div class="icon me-3" style="background: rgba(76, 175, 80, 0.1); color: #4CAF50;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <div class="text-muted small">Approved</div>
                    <div class="fs-3 fw-bold"><?php echo formatNumber($stats['approved_applications']); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="<?php echo baseUrl('admin/forms'); ?>" class="btn btn-outline-primary w-100 py-3">
                            <i class="fas fa-wpforms d-block mb-2" style="font-size: 2rem;"></i>
                            Form Builder
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="<?php echo baseUrl('admin/categories'); ?>" class="btn btn-outline-primary w-100 py-3">
                            <i class="fas fa-tags d-block mb-2" style="font-size: 2rem;"></i>
                            Manage Categories
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="<?php echo baseUrl('admin/plans'); ?>" class="btn btn-outline-primary w-100 py-3">
                            <i class="fas fa-clipboard-list d-block mb-2" style="font-size: 2rem;"></i>
                            Manage Plans
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="<?php echo baseUrl('admin/applications'); ?>" class="btn btn-outline-primary w-100 py-3">
                            <i class="fas fa-folder-open d-block mb-2" style="font-size: 2rem;"></i>
                            View Applications
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Applications -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Recent Applications</h5>
                <a href="<?php echo baseUrl('admin/applications'); ?>" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentApplications)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                        <p>No applications yet</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Application #</th>
                                    <th>Applicant</th>
                                    <th>Category</th>
                                    <th>Plan</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentApplications as $app): ?>
                                <tr>
                                    <td><strong><?php echo e($app->application_number); ?></strong></td>
                                    <td>
                                        <?php echo e($app->cnic); ?>
                                        <?php if ($app->email): ?>
                                            <br><small class="text-muted"><?php echo e($app->email); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e($app->category_name_en); ?></td>
                                    <td><?php echo e($app->plan_name_en); ?></td>
                                    <td>
                                        <?php
                                        $badgeClass = [
                                            'pending' => 'badge-pending',
                                            'under_review' => 'badge-under-review',
                                            'approved' => 'badge-approved',
                                            'rejected' => 'badge-rejected'
                                        ];
                                        ?>
                                        <span class="badge <?php echo $badgeClass[$app->status] ?? ''; ?>">
                                            <?php echo ucfirst($app->status); ?>
                                        </span>
                                    </td>
                                    <td><?php echo formatDate($app->created_at, 'd M Y'); ?></td>
                                    <td>
                                        <a href="<?php echo baseUrl('admin/applications/view/' . $app->id); ?>"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

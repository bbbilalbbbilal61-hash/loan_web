<!-- Admin Login Page -->
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="col-md-5">
            <div class="card shadow-lg border-0">
                <div class="card-body p-5">
                    <!-- Logo/Title -->
                    <div class="text-center mb-4">
                        <div class="mb-3">
                            <i class="fas fa-shield-alt" style="font-size: 3rem; color: var(--primary-green);"></i>
                        </div>
                        <h3 class="fw-bold mb-2" style="color: var(--primary-green);">Admin Panel</h3>
                        <p class="text-muted">S.P Foundation Loan Management</p>
                    </div>

                    <!-- Login Form -->
                    <form method="POST" action="<?php echo baseUrl('admin/login'); ?>">
                        <?php echo csrfField(); ?>

                        <!-- Username -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text"
                                       name="username"
                                       class="form-control"
                                       placeholder="Enter your username"
                                       value="<?php echo e(old('username')); ?>"
                                       required
                                       autofocus>
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password"
                                       name="password"
                                       class="form-control"
                                       placeholder="Enter your password"
                                       required>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            Login to Admin Panel
                        </button>
                    </form>

                    <!-- Back to Public Site -->
                    <div class="text-center mt-4">
                        <a href="<?php echo baseUrl('/'); ?>" class="text-muted text-decoration-none">
                            <i class="fas fa-arrow-left me-1"></i>
                            Back to Public Site
                        </a>
                    </div>
                </div>
            </div>

            <!-- Default Credentials Info (Remove in production) -->
            <div class="card mt-3 border-warning">
                <div class="card-body bg-warning bg-opacity-10">
                    <small class="text-muted">
                        <strong>Default Credentials:</strong><br>
                        Username: <code>admin</code><br>
                        Password: <code>Admin@123</code><br>
                        <em class="text-danger">⚠️ Change password after first login!</em>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

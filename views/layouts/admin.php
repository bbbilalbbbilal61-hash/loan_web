<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Admin Panel - S.P Foundation'; ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="<?php echo baseUrl('favicon.svg'); ?>">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link href="<?php echo asset('css/enhancements.css'); ?>" rel="stylesheet">
    <link href="<?php echo asset('css/responsive.css'); ?>" rel="stylesheet">

    <!-- Custom Admin CSS -->
    <style>
        :root {
            --primary-green: #0D6D4E;
            --light-green: #4A9D7F;
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 70px;
            --topbar-height: 60px;
            --transition-speed: 0.3s;
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: #f0f2f5;
            overflow-x: hidden;
        }

        /* Admin Sidebar */
        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #0a5c42 0%, #0D6D4E 50%, #0a5c42 100%);
            color: white;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 1050;
            transition: width var(--transition-speed) ease;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .admin-sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .admin-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 3px;
        }

        /* Collapsed State */
        .admin-sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .admin-sidebar.collapsed .logo-text,
        .admin-sidebar.collapsed .nav-text,
        .admin-sidebar.collapsed .nav-section-title {
            opacity: 0;
            visibility: hidden;
            width: 0;
        }

        .admin-sidebar.collapsed .logo {
            padding: 1rem 0.5rem;
        }

        .admin-sidebar.collapsed .nav-link {
            padding: 0.875rem 0;
            justify-content: center;
        }

        .admin-sidebar.collapsed .nav-link i {
            margin-right: 0;
            font-size: 1.25rem;
        }

        /* Logo Section */
        .admin-sidebar .logo {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-height: 70px;
        }

        .admin-sidebar .logo-icon {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .admin-sidebar .logo-text {
            transition: opacity var(--transition-speed), visibility var(--transition-speed);
            white-space: nowrap;
        }

        .admin-sidebar .logo-text h4 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 700;
        }

        .admin-sidebar .logo-text small {
            opacity: 0.8;
            font-size: 0.75rem;
        }

        /* Navigation */
        .admin-sidebar .nav-section-title {
            padding: 1rem 1.5rem 0.5rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.5);
            font-weight: 600;
            transition: opacity var(--transition-speed), visibility var(--transition-speed);
            white-space: nowrap;
        }

        .admin-sidebar .nav-link {
            color: rgba(255,255,255,0.85);
            padding: 0.875rem 1.5rem;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
            display: flex;
            align-items: center;
            text-decoration: none;
            position: relative;
        }

        .admin-sidebar .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: rgba(255,255,255,0.5);
        }

        .admin-sidebar .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: white;
            border-left-color: #fff;
        }

        .admin-sidebar .nav-link i {
            width: 22px;
            margin-right: 0.875rem;
            font-size: 1rem;
            text-align: center;
            flex-shrink: 0;
            transition: margin var(--transition-speed);
        }

        .admin-sidebar .nav-text {
            transition: opacity var(--transition-speed), visibility var(--transition-speed);
            white-space: nowrap;
        }

        /* Tooltip for collapsed state */
        .admin-sidebar.collapsed .nav-link:hover::after {
            content: attr(data-title);
            position: absolute;
            left: calc(var(--sidebar-collapsed-width) + 10px);
            background: #333;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.85rem;
            white-space: nowrap;
            z-index: 1100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .admin-sidebar.collapsed .nav-link:hover::before {
            content: '';
            position: absolute;
            left: calc(var(--sidebar-collapsed-width) + 2px);
            border: 6px solid transparent;
            border-right-color: #333;
        }

        /* Main Content */
        .admin-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left var(--transition-speed) ease;
        }

        .admin-main.expanded {
            margin-left: var(--sidebar-collapsed-width);
        }

        /* Top Bar */
        .admin-topbar {
            background: white;
            padding: 0 2rem;
            height: var(--topbar-height);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .sidebar-toggle {
            background: none;
            border: none;
            font-size: 1.25rem;
            color: #666;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 8px;
            transition: all 0.2s;
            margin-right: 1rem;
        }

        .sidebar-toggle:hover {
            background: #f0f0f0;
            color: var(--primary-green);
        }

        .topbar-left {
            display: flex;
            align-items: center;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .admin-user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 1rem;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .admin-user-info .avatar {
            width: 36px;
            height: 36px;
            background: var(--primary-green);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        /* Admin Content */
        .admin-content {
            padding: 1.5rem 2rem 2rem;
        }

        /* Stats Card */
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-left: 4px solid var(--primary-green);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .stat-card .icon {
            width: 50px;
            height: 50px;
            background: rgba(13, 109, 78, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-green);
            font-size: 1.5rem;
        }

        /* Breadcrumb */
        .page-header {
            margin-bottom: 0;
        }

        .page-header h5 {
            font-weight: 600;
            color: #333;
        }

        /* Alert Styles */
        .admin-content .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        /* Mobile Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1040;
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .admin-sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width) !important;
            }

            .admin-sidebar.mobile-show {
                transform: translateX(0);
            }

            .admin-sidebar.collapsed {
                transform: translateX(-100%);
            }

            .admin-main {
                margin-left: 0 !important;
            }

            .admin-topbar {
                padding: 0 1rem;
            }

            .admin-content {
                padding: 1rem;
            }
        }

        @media (max-width: 576px) {
            .admin-user-info span {
                display: none;
            }
        }
    </style>

    <?php if (isset($additionalCSS)): ?>
        <?php echo $additionalCSS; ?>
    <?php endif; ?>
</head>
<body>

    <?php if (isset($isAdminPage) && !$isAdminPage): ?>
        <!-- No sidebar for login page -->
        <div class="container">
            <?php echo $content ?? ''; ?>
        </div>
    <?php else: ?>
        <!-- Sidebar Overlay (Mobile) -->
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

        <!-- Admin Sidebar -->
        <div class="admin-sidebar" id="adminSidebar">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-hands-helping"></i>
                </div>
                <div class="logo-text">
                    <h4>S.P Foundation</h4>
                    <small>Admin Panel</small>
                </div>
            </div>

            <nav class="nav flex-column">
                <div class="nav-section-title">Main Menu</div>

                <a href="<?php echo baseUrl('admin/dashboard'); ?>" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/dashboard') !== false || $_SERVER['REQUEST_URI'] === baseUrl('admin') ? 'active' : ''; ?>" data-title="Dashboard">
                    <i class="fas fa-th-large"></i>
                    <span class="nav-text">Dashboard</span>
                </a>

                <a href="<?php echo baseUrl('admin/applications'); ?>" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/applications') !== false ? 'active' : ''; ?>" data-title="Applications">
                    <i class="fas fa-folder-open"></i>
                    <span class="nav-text">Applications</span>
                </a>

                <a href="<?php echo baseUrl('admin/payments'); ?>" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/payments') !== false ? 'active' : ''; ?>" data-title="Payments">
                    <i class="fas fa-credit-card"></i>
                    <span class="nav-text">Payments</span>
                </a>

                <div class="nav-section-title">Content Management</div>

                <a href="<?php echo baseUrl('admin/content'); ?>" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/content') !== false ? 'active' : ''; ?>" data-title="Landing Content">
                    <i class="fas fa-file-alt"></i>
                    <span class="nav-text">Landing Content</span>
                </a>

                <a href="<?php echo baseUrl('admin/hero'); ?>" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/hero') !== false ? 'active' : ''; ?>" data-title="Hero Slider">
                    <i class="fas fa-images"></i>
                    <span class="nav-text">Hero Slider</span>
                </a>

                <div class="nav-section-title">Loan Management</div>

                <a href="<?php echo baseUrl('admin/categories'); ?>" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/categories') !== false ? 'active' : ''; ?>" data-title="Loan Categories">
                    <i class="fas fa-tags"></i>
                    <span class="nav-text">Loan Categories</span>
                </a>

                <a href="<?php echo baseUrl('admin/plans'); ?>" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/plans') !== false ? 'active' : ''; ?>" data-title="Loan Plans">
                    <i class="fas fa-clipboard-list"></i>
                    <span class="nav-text">Loan Plans</span>
                </a>

                <a href="<?php echo baseUrl('admin/forms'); ?>" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/forms') !== false ? 'active' : ''; ?>" data-title="Form Builder">
                    <i class="fas fa-wpforms"></i>
                    <span class="nav-text">Form Builder</span>
                </a>

                <div class="nav-section-title">System</div>

                <div class="nav-item-dropdown">
                    <a href="#" class="nav-link dropdown-toggle <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/settings') !== false ? 'active' : ''; ?>" data-title="Settings" data-bs-toggle="dropdown">
                        <i class="fas fa-cog"></i>
                        <span class="nav-text">Settings</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?php echo baseUrl('admin/settings'); ?>">
                            <i class="fas fa-sliders-h me-2"></i>General Settings
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo baseUrl('admin/settings/payment'); ?>">
                            <i class="fas fa-credit-card me-2"></i>Payment Gateway
                        </a></li>
                    </ul>
                </div>

                <a href="<?php echo baseUrl('/'); ?>" class="nav-link" target="_blank" data-title="View Site">
                    <i class="fas fa-external-link-alt"></i>
                    <span class="nav-text">View Public Site</span>
                </a>

                <a href="<?php echo baseUrl('admin/logout'); ?>" class="nav-link" data-title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="nav-text">Logout</span>
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="admin-main" id="adminMain">
            <!-- Top Bar -->
            <div class="admin-topbar">
                <div class="topbar-left">
                    <button type="button" class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()" title="Toggle Sidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="page-header">
                        <h5 class="mb-0"><?php echo $pageTitle ?? 'Admin Panel'; ?></h5>
                    </div>
                </div>
                <div class="topbar-right">
                    <?php if (isAdmin()): ?>
                        <?php $adminData = Session::get('admin_data', []); ?>
                        <div class="admin-user-info">
                            <div class="avatar">
                                <?php echo strtoupper(substr($adminData['full_name'] ?? 'A', 0, 1)); ?>
                            </div>
                            <span><?php echo e($adminData['full_name'] ?? 'Admin'); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Flash Messages -->
            <?php if (Session::hasFlash('success')): ?>
                <div class="admin-content pb-0">
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo e(Session::getFlash('success')); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (Session::hasFlash('error')): ?>
                <div class="admin-content pb-0">
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo e(Session::getFlash('error')); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Page Content -->
            <div class="admin-content">
                <?php echo $content ?? ''; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Sidebar Toggle Functionality
        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const main = document.getElementById('adminMain');
            const overlay = document.getElementById('sidebarOverlay');
            const isMobile = window.innerWidth <= 991;

            if (isMobile) {
                sidebar.classList.toggle('mobile-show');
                overlay.classList.toggle('show');
            } else {
                sidebar.classList.toggle('collapsed');
                main.classList.toggle('expanded');

                // Save preference
                localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
            }
        }

        // Load sidebar state from localStorage
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('adminSidebar');
            const main = document.getElementById('adminMain');
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';

            if (isCollapsed && window.innerWidth > 991) {
                sidebar.classList.add('collapsed');
                main.classList.add('expanded');
            }

            // Handle window resize
            window.addEventListener('resize', function() {
                const overlay = document.getElementById('sidebarOverlay');
                if (window.innerWidth > 991) {
                    sidebar.classList.remove('mobile-show');
                    overlay.classList.remove('show');
                }
            });
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('adminSidebar');
            const toggle = document.getElementById('sidebarToggle');
            const isMobile = window.innerWidth <= 991;

            if (isMobile && sidebar.classList.contains('mobile-show')) {
                if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
                    sidebar.classList.remove('mobile-show');
                    document.getElementById('sidebarOverlay').classList.remove('show');
                }
            }
        });
    </script>

    <?php if (isset($additionalJS)): ?>
        <?php echo $additionalJS; ?>
    <?php endif; ?>

</body>
</html>

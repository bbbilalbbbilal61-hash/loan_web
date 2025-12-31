<!-- Government-Style Header -->
<header class="government-header">
    <div class="container">
        <div class="row align-items-center justify-content-between">
            <!-- Logo Only -->
            <div class="col-auto">
                <?php
                $logoUrl = Database::fetchOne("SELECT setting_value FROM settings WHERE setting_key = 'logo_url'");
                $defaultLogo = asset('images/logo.png');
                ?>
                <img src="<?php echo $logoUrl->setting_value ?? $defaultLogo; ?>"
                     alt="S.P Foundation Logo"
                     class="header-logo"
                     onerror="this.style.display='none'">
            </div>

            <!-- Language Switcher & User Menu -->
            <div class="col-auto">
                <div class="d-flex align-items-center justify-content-end gap-2">
                    <!-- Language Switcher -->
                    <a href="<?php echo baseUrl('language/switch'); ?>"
                       class="language-switcher"
                       title="<?php echo lang() === 'en' ? 'اردو' : 'English'; ?>">
                        <?php echo lang() === 'en' ? 'اردو' : 'EN'; ?>
                    </a>

                    <!-- User Menu (if authenticated) -->
                    <?php if (isAuth()): ?>
                        <div class="dropdown">
                            <a class="language-switcher dropdown-toggle"
                               href="#"
                               role="button"
                               id="userMenuDropdown"
                               data-bs-toggle="dropdown"
                               aria-expanded="false">
                                <i class="fas fa-user me-1"></i>
                                <?php echo lang() === 'en' ? 'Profile' : 'پروفائل'; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenuDropdown">
                                <li>
                                    <span class="dropdown-item-text text-muted small">
                                        <i class="fas fa-id-card me-2"></i>
                                        <?php
                                        $userData = Session::get('user_data', []);
                                        echo e($userData['cnic'] ?? 'User');
                                        ?>
                                    </span>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="<?php echo baseUrl('loan/categories'); ?>">
                                        <i class="fas fa-file-alt me-2"></i>
                                        <?php echo lang() === 'en' ? 'Apply for Loan' : 'قرض کے لیے درخواست'; ?>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item text-danger" href="<?php echo baseUrl('logout'); ?>">
                                        <i class="fas fa-sign-out-alt me-2"></i>
                                        <?php echo t('logout'); ?>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <!-- Login/Register Links -->
                        <a href="<?php echo baseUrl('login'); ?>"
                           class="language-switcher">
                            <i class="fas fa-sign-in-alt me-1"></i>
                            <?php echo t('login'); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Navigation Bar (Optional - for public pages) -->
<?php if (!isAuth() && !isset($hideNav)): ?>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo baseUrl('/'); ?>">
                        <i class="fas fa-home me-1"></i>
                        <?php echo lang() === 'en' ? 'Home' : 'ہوم'; ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo baseUrl('/#about'); ?>">
                        <i class="fas fa-info-circle me-1"></i>
                        <?php echo lang() === 'en' ? 'About Loans' : 'قرضوں کے بارے میں'; ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo baseUrl('/#categories'); ?>">
                        <i class="fas fa-list me-1"></i>
                        <?php echo lang() === 'en' ? 'Loan Categories' : 'قرض کی اقسام'; ?>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link btn btn-primary text-white px-3" href="<?php echo baseUrl('register'); ?>">
                        <i class="fas fa-user-plus me-1"></i>
                        <?php echo t('register'); ?>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<?php endif; ?>

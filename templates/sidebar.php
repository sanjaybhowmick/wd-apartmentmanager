<nav id="sidebar">
    <div class="sidebar-header">
        <h3>APM</h3>
        <small class="text-white-50">Apartment Manager</small>
    </div>

    <ul class="list-unstyled components">
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'modules') === false ? 'active' : ''; ?>">
            <a href="<?php echo SITE_URL; ?>/index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        </li>
        
        <li class="<?php echo strpos($_SERVER['REQUEST_URI'], 'modules/flats') !== false ? 'active' : ''; ?>">
            <a href="<?php echo SITE_URL; ?>/modules/flats/index.php"><i class="fas fa-building"></i> Flats</a>
        </li>
        
        <li class="<?php echo strpos($_SERVER['REQUEST_URI'], 'modules/payments') !== false ? 'active' : ''; ?>">
            <a href="<?php echo SITE_URL; ?>/modules/payments/index.php"><i class="fas fa-money-bill-wave"></i> Collections</a>
        </li>
        
        <li class="<?php echo strpos($_SERVER['REQUEST_URI'], 'modules/expenses') !== false ? 'active' : ''; ?>">
            <a href="<?php echo SITE_URL; ?>/modules/expenses/index.php"><i class="fas fa-file-invoice-dollar"></i> Expenses</a>
        </li>
        
        <li class="<?php echo strpos($_SERVER['REQUEST_URI'], 'modules/reports') !== false ? 'active' : ''; ?>">
            <a href="<?php echo SITE_URL; ?>/modules/reports/index.php"><i class="fas fa-chart-bar"></i> Reports</a>
        </li>
        
        <li class="<?php echo strpos($_SERVER['REQUEST_URI'], 'modules/settings') !== false ? 'active' : ''; ?>">
            <a href="<?php echo SITE_URL; ?>/modules/settings/index.php"><i class="fas fa-cogs"></i> Settings</a>
        </li>
    </ul>

    <div class="sidebar-footer p-3 mt-5 border-top border-secondary">
        <div class="d-grid">
            <a href="<?php echo SITE_URL; ?>/logout.php" class="btn btn-sm btn-outline-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</nav>

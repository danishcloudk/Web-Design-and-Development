<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-building"></i> ShopManage
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="shops.php" class="nav-link <?php echo $current_page == 'shops.php' ? 'active' : ''; ?>">
            <i class="fas fa-store"></i> Shops
        </a>
        <a href="tenants.php" class="nav-link <?php echo $current_page == 'tenants.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i> Tenants
        </a>
        <a href="billing.php" class="nav-link <?php echo $current_page == 'billing.php' ? 'active' : ''; ?>">
            <i class="fas fa-file-invoice-dollar"></i> Billing
        </a>
        <a href="payments.php" class="nav-link <?php echo $current_page == 'payments.php' ? 'active' : ''; ?>">
            <i class="fas fa-hand-holding-dollar"></i> Payments
        </a>
        <a href="reports.php" class="nav-link <?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
            <i class="fas fa-chart-line"></i> Reports
        </a>
    </nav>
</aside>

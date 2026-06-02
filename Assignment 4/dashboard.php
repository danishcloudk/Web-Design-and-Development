<?php
require_once 'includes/auth.php';
$page_title = 'Dashboard';

// Fetch stats
$total_shops = $pdo->query("SELECT COUNT(*) FROM shops")->fetchColumn();
$active_tenants = $pdo->query("SELECT COUNT(*) FROM tenants WHERE is_active = 1")->fetchColumn();
$total_dues = $pdo->query("SELECT SUM(outstanding_balance) FROM tenants")->fetchColumn();

// Current month collection
$current_month = date('Y-m');
$stmt = $pdo->prepare("SELECT SUM(amount_paid) FROM payments WHERE DATE_FORMAT(payment_date, '%Y-%m') = ?");
$stmt->execute([$current_month]);
$monthly_collection = $stmt->fetchColumn();

// Recent Payments
$recent_payments = $pdo->query("SELECT p.*, t.name as tenant_name, s.shop_number 
                                FROM payments p 
                                JOIN tenants t ON p.tenant_id = t.id 
                                JOIN shops s ON t.shop_id = s.id 
                                ORDER BY p.payment_date DESC LIMIT 5")->fetchAll();
                                
include 'includes/header.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-store"></i></div>
        <div class="stat-details">
            <h3>Total Shops</h3>
            <p><?php echo $total_shops; ?></p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-users"></i></div>
        <div class="stat-details">
            <h3>Active Tenants</h3>
            <p><?php echo $active_tenants; ?></p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-exclamation-circle"></i></div>
        <div class="stat-details">
            <h3>Outstanding Dues</h3>
            <p>$<?php echo number_format((float)$total_dues, 2); ?></p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-money-bill-wave"></i></div>
        <div class="stat-details">
            <h3>This Month Collection</h3>
            <p>$<?php echo number_format((float)$monthly_collection, 2); ?></p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Recent Payments</h2>
    </div>
    <div class="card-body">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Receipt No.</th>
                    <th>Tenant</th>
                    <th>Shop</th>
                    <th>Amount Paid</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($recent_payments) > 0): ?>
                    <?php foreach ($recent_payments as $payment): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($payment['payment_date']); ?></td>
                            <td><?php echo htmlspecialchars($payment['receipt_number']); ?></td>
                            <td><?php echo htmlspecialchars($payment['tenant_name']); ?></td>
                            <td><?php echo htmlspecialchars($payment['shop_number']); ?></td>
                            <td><span class="badge badge-success">$<?php echo number_format($payment['amount_paid'], 2); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">No recent payments found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

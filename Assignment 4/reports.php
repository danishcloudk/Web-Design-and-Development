<?php
require_once 'includes/auth.php';
$page_title = 'Reports';

// 1. Monthly Collection Summary
$monthly_collections = $pdo->query("
    SELECT DATE_FORMAT(payment_date, '%Y-%m') as month, SUM(amount_paid) as total_collection, COUNT(id) as payment_count 
    FROM payments 
    GROUP BY DATE_FORMAT(payment_date, '%Y-%m') 
    ORDER BY month DESC
")->fetchAll();

// 2. Outstanding Dues
$outstanding_dues = $pdo->query("
    SELECT t.name, t.contact, s.shop_number, t.outstanding_balance 
    FROM tenants t 
    LEFT JOIN shops s ON t.shop_id = s.id 
    WHERE t.outstanding_balance > 0 
    ORDER BY t.outstanding_balance DESC
")->fetchAll();

include 'includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>Monthly Rent Collection Summaries</h2>
    </div>
    <div class="card-body">
        <table>
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Number of Payments</th>
                    <th>Total Collected</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($monthly_collections) > 0): ?>
                    <?php foreach ($monthly_collections as $mc): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($mc['month']); ?></strong></td>
                            <td><?php echo htmlspecialchars($mc['payment_count']); ?></td>
                            <td><span class="badge badge-success">$<?php echo number_format($mc['total_collection'], 2); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3" style="text-align: center;">No data available.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Outstanding Dues by Tenant</h2>
    </div>
    <div class="card-body">
        <table>
            <thead>
                <tr>
                    <th>Tenant Name</th>
                    <th>Shop Number</th>
                    <th>Contact</th>
                    <th>Outstanding Balance</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($outstanding_dues) > 0): ?>
                    <?php foreach ($outstanding_dues as $due): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($due['name']); ?></td>
                            <td><?php echo htmlspecialchars($due['shop_number'] ?: 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($due['contact']); ?></td>
                            <td style="color: var(--danger); font-weight: bold;">$<?php echo number_format($due['outstanding_balance'], 2); ?></td>
                            <td>
                                <!-- Link to ledger -->
                                <a href="ledger.php" class="btn btn-sm btn-secondary">View Ledger</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align: center;">No outstanding dues. Great!</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

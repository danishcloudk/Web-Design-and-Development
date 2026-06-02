<?php
require_once 'includes/auth.php';
$page_title = 'Billing Management';

$month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');

// Generate Bills
if (isset($_POST['generate_bills'])) {
    $gen_month = $_POST['billing_month'];
    
    // Get all active tenants
    $tenants = $pdo->query("SELECT * FROM tenants WHERE is_active = 1")->fetchAll();
    
    $generated = 0;
    foreach ($tenants as $t) {
        // Check if bill already exists
        $stmt = $pdo->prepare("SELECT id FROM bills WHERE tenant_id = ? AND billing_month = ?");
        $stmt->execute([$t['id'], $gen_month]);
        if (!$stmt->fetch()) {
            // Generate bill
            $rent = $t['monthly_rent'];
            $arrears = $t['outstanding_balance'];
            $total = $rent + $arrears;
            
            // Insert bill
            $stmtInsert = $pdo->prepare("INSERT INTO bills (tenant_id, billing_month, rent_amount, arrears, total_amount) VALUES (?, ?, ?, ?, ?)");
            $stmtInsert->execute([$t['id'], $gen_month, $rent, $arrears, $total]);
            
            // Update tenant's outstanding balance
            $stmtUpdate = $pdo->prepare("UPDATE tenants SET outstanding_balance = outstanding_balance + ? WHERE id = ?");
            $stmtUpdate->execute([$rent, $t['id']]);
            
            $generated++;
        }
    }
    header("Location: billing.php?month=$gen_month&msg=generated&count=$generated");
    exit();
}

// Fetch bills for selected month
$stmt = $pdo->prepare("SELECT b.*, t.name as tenant_name, s.shop_number 
                       FROM bills b 
                       JOIN tenants t ON b.tenant_id = t.id 
                       LEFT JOIN shops s ON t.shop_id = s.id 
                       WHERE b.billing_month = ? 
                       ORDER BY b.id DESC");
$stmt->execute([$month]);
$bills = $stmt->fetchAll();

include 'includes/header.php';
?>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'generated'): ?>
    <div class="alert alert-success">Successfully generated <?php echo intval($_GET['count']); ?> new bills for <?php echo htmlspecialchars($month); ?>.</div>
<?php endif; ?>

<div class="card" style="margin-bottom: 2rem;">
    <div class="card-header">
        <h2>Generate Monthly Bills</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="billing.php" style="display:flex; gap:1rem; align-items:flex-end;">
            <div class="form-group" style="margin-bottom:0;">
                <label for="billing_month">Select Month</label>
                <input type="month" name="billing_month" id="billing_month" class="form-control" value="<?php echo date('Y-m'); ?>" required>
            </div>
            <button type="submit" name="generate_bills" class="btn btn-primary" style="width:auto;">Generate Bills</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Bills for <?php echo htmlspecialchars($month); ?></h2>
        <form method="GET" action="billing.php" style="display:flex; gap:0.5rem;">
            <input type="month" name="month" class="form-control" value="<?php echo htmlspecialchars($month); ?>" style="padding:0.25rem;">
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
        </form>
    </div>
    <div class="card-body" style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Tenant</th>
                    <th>Shop</th>
                    <th>Rent</th>
                    <th>Arrears</th>
                    <th>Total Due</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($bills) > 0): ?>
                    <?php foreach ($bills as $bill): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($bill['tenant_name']); ?></td>
                            <td><?php echo htmlspecialchars($bill['shop_number'] ?: 'N/A'); ?></td>
                            <td>$<?php echo number_format($bill['rent_amount'], 2); ?></td>
                            <td>$<?php echo number_format($bill['arrears'], 2); ?></td>
                            <td style="font-weight:bold;">$<?php echo number_format($bill['total_amount'], 2); ?></td>
                            <td>
                                <?php 
                                    if ($bill['status'] == 'Paid') echo '<span class="badge badge-success">Paid</span>';
                                    elseif ($bill['status'] == 'Partial') echo '<span class="badge badge-warning">Partial</span>';
                                    else echo '<span class="badge badge-danger">Unpaid</span>';
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">No bills found for this month.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

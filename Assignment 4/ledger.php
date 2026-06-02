<?php
require_once 'includes/auth.php';
$page_title = 'Tenant Ledger';

$tenant_id = isset($_GET['tenant_id']) ? intval($_GET['tenant_id']) : 0;
$ledger_entries = [];
$tenant = null;

if ($tenant_id > 0) {
    // Get tenant info
    $stmt = $pdo->prepare("SELECT t.*, s.shop_number FROM tenants t LEFT JOIN shops s ON t.shop_id = s.id WHERE t.id = ?");
    $stmt->execute([$tenant_id]);
    $tenant = $stmt->fetch();
    
    if ($tenant) {
        // Fetch ledger entries (Bills and Payments)
        $stmt_ledger = $pdo->prepare("
            SELECT 'Bill Generated' as type, billing_month as reference, created_at as date, total_amount as debit, 0 as credit 
            FROM bills WHERE tenant_id = ?
            UNION ALL
            SELECT 'Payment Received' as type, receipt_number as reference, payment_date as date, 0 as debit, amount_paid as credit 
            FROM payments WHERE tenant_id = ?
            ORDER BY date ASC
        ");
        $stmt_ledger->execute([$tenant_id, $tenant_id]);
        $ledger_entries = $stmt_ledger->fetchAll();
    }
}

$all_tenants = $pdo->query("SELECT id, name FROM tenants ORDER BY name ASC")->fetchAll();

include 'includes/header.php';
?>

<div class="card" style="margin-bottom: 2rem;">
    <div class="card-header">
        <h2>Select Tenant to View Ledger</h2>
    </div>
    <div class="card-body">
        <form method="GET" action="ledger.php" style="display:flex; gap:1rem; align-items:flex-end;">
            <div class="form-group" style="margin-bottom:0; flex:1;">
                <label for="tenant_id">Tenant</label>
                <select name="tenant_id" id="tenant_id" class="form-control" required>
                    <option value="">-- Select Tenant --</option>
                    <?php foreach ($all_tenants as $t): ?>
                        <option value="<?php echo $t['id']; ?>" <?php echo $tenant_id == $t['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($t['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="width:auto;">View Ledger</button>
        </form>
    </div>
</div>

<?php if ($tenant): ?>
<div class="card">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
        <div>
            <h2>Ledger for <?php echo htmlspecialchars($tenant['name']); ?></h2>
            <p style="color:var(--text-muted); font-size:0.875rem; margin-top:0.25rem;">
                Shop: <?php echo htmlspecialchars($tenant['shop_number'] ?: 'N/A'); ?> | Contact: <?php echo htmlspecialchars($tenant['contact']); ?>
            </p>
        </div>
        <div>
            <span style="font-size:1.25rem; font-weight:bold; color: <?php echo $tenant['outstanding_balance'] > 0 ? 'var(--danger)' : 'var(--secondary)'; ?>">
                Current Balance: $<?php echo number_format($tenant['outstanding_balance'], 2); ?>
            </span>
        </div>
    </div>
    <div class="card-body" style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Reference</th>
                    <th>Debit (Bill)</th>
                    <th>Credit (Payment)</th>
                    <th>Running Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $running_balance = 0; 
                if (count($ledger_entries) > 0): 
                    foreach ($ledger_entries as $entry): 
                        $running_balance += $entry['debit'] - $entry['credit'];
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars(substr($entry['date'], 0, 10)); ?></td>
                        <td><?php echo htmlspecialchars($entry['type']); ?></td>
                        <td><?php echo htmlspecialchars($entry['reference']); ?></td>
                        <td style="color:var(--danger);"><?php echo $entry['debit'] > 0 ? '$'.number_format($entry['debit'], 2) : '-'; ?></td>
                        <td style="color:var(--secondary);"><?php echo $entry['credit'] > 0 ? '$'.number_format($entry['credit'], 2) : '-'; ?></td>
                        <td style="font-weight:bold;">$<?php echo number_format($running_balance, 2); ?></td>
                    </tr>
                <?php 
                    endforeach; 
                else: 
                ?>
                    <tr><td colspan="6" style="text-align: center;">No transactions found for this tenant.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

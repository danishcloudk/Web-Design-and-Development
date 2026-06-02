<?php
require_once 'includes/auth.php';
$page_title = 'Record Payment';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tenant_id = intval($_POST['tenant_id']);
    $amount_paid = floatval($_POST['amount_paid']);
    $payment_date = $_POST['payment_date'];
    $receipt_number = 'REC-' . time() . '-' . rand(100, 999);
    
    if ($tenant_id > 0 && $amount_paid > 0) {
        $pdo->beginTransaction();
        try {
            // Get tenant current balance
            $stmt = $pdo->prepare("SELECT outstanding_balance FROM tenants WHERE id = ?");
            $stmt->execute([$tenant_id]);
            $tenant = $stmt->fetch();
            $new_balance = $tenant['outstanding_balance'] - $amount_paid;
            
            // Update tenant balance
            $stmtUpdate = $pdo->prepare("UPDATE tenants SET outstanding_balance = ? WHERE id = ?");
            $stmtUpdate->execute([$new_balance, $tenant_id]);
            
            // Insert Payment
            $stmtPay = $pdo->prepare("INSERT INTO payments (tenant_id, amount_paid, payment_date, receipt_number) VALUES (?, ?, ?, ?)");
            $stmtPay->execute([$tenant_id, $amount_paid, $payment_date, $receipt_number]);
            $payment_id = $pdo->lastInsertId();
            
            // Try to update latest bill status
            if ($new_balance <= 0) {
                $stmtBill = $pdo->prepare("UPDATE bills SET status = 'Paid' WHERE tenant_id = ? AND status != 'Paid'");
                $stmtBill->execute([$tenant_id]);
            } else {
                $stmtBill = $pdo->prepare("UPDATE bills SET status = 'Partial' WHERE tenant_id = ? AND status = 'Unpaid' ORDER BY id DESC LIMIT 1");
                $stmtBill->execute([$tenant_id]);
            }
            
            $pdo->commit();
            header("Location: receipt.php?id=$payment_id");
            exit();
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Failed to record payment: " . $e->getMessage();
        }
    } else {
        $error = "Invalid amount or tenant.";
    }
}

$tenants = $pdo->query("SELECT t.id, t.name, t.outstanding_balance, s.shop_number 
                        FROM tenants t 
                        LEFT JOIN shops s ON t.shop_id = s.id 
                        WHERE t.is_active = 1 
                        ORDER BY t.name")->fetchAll();

include 'includes/header.php';
?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header">
        <h2>Record New Payment</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="payments.php">
            <div class="form-group">
                <label for="tenant_id">Select Tenant</label>
                <select name="tenant_id" id="tenant_id" class="form-control" required onchange="updateDues()">
                    <option value="">-- Select Tenant --</option>
                    <?php foreach ($tenants as $t): ?>
                        <option value="<?php echo $t['id']; ?>" data-dues="<?php echo $t['outstanding_balance']; ?>">
                            <?php echo htmlspecialchars($t['name']); ?> <?php echo $t['shop_number'] ? '('.$t['shop_number'].')' : ''; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Current Outstanding Balance</label>
                <div id="current_dues" style="font-size: 1.5rem; font-weight: bold; color: var(--danger);">$0.00</div>
            </div>

            <div class="form-group">
                <label for="amount_paid">Amount Paid ($)</label>
                <input type="number" step="0.01" name="amount_paid" id="amount_paid" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="payment_date">Payment Date</label>
                <input type="date" name="payment_date" id="payment_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Record Payment & Generate Receipt</button>
        </form>
    </div>
</div>

<script>
function updateDues() {
    const select = document.getElementById('tenant_id');
    const option = select.options[select.selectedIndex];
    if(option.value !== "") {
        const dues = parseFloat(option.getAttribute('data-dues'));
        document.getElementById('current_dues').innerText = '$' + dues.toFixed(2);
        document.getElementById('amount_paid').value = dues > 0 ? dues : 0;
    } else {
        document.getElementById('current_dues').innerText = '$0.00';
        document.getElementById('amount_paid').value = '';
    }
}
</script>

<?php include 'includes/footer.php'; ?>

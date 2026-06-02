<?php
require_once 'includes/auth.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$payment_id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT p.*, t.name as tenant_name, t.contact, s.shop_number, t.outstanding_balance 
                       FROM payments p 
                       JOIN tenants t ON p.tenant_id = t.id 
                       LEFT JOIN shops s ON t.shop_id = s.id 
                       WHERE p.id = ?");
$stmt->execute([$payment_id]);
$payment = $stmt->fetch();

if (!$payment) {
    die("Payment not found.");
}

$page_title = 'Payment Receipt';
include 'includes/header.php';
?>

<div class="action-btns" style="margin-bottom: 2rem; display: flex; justify-content: flex-end;">
    <button class="btn btn-secondary" onclick="window.print()"><i class="fas fa-print"></i> Print Receipt</button>
</div>

<div class="receipt">
    <div class="receipt-header">
        <h1>ShopManage</h1>
        <p>Market Rental Administration</p>
    </div>
    
    <div style="margin-bottom: 2rem;">
        <h2 style="text-align: center; text-transform: uppercase; letter-spacing: 2px;">Payment Receipt</h2>
    </div>

    <div class="receipt-row">
        <strong>Receipt No:</strong>
        <span><?php echo htmlspecialchars($payment['receipt_number']); ?></span>
    </div>
    <div class="receipt-row">
        <strong>Date:</strong>
        <span><?php echo htmlspecialchars($payment['payment_date']); ?></span>
    </div>
    <div class="receipt-row">
        <strong>Received From:</strong>
        <span><?php echo htmlspecialchars($payment['tenant_name']); ?></span>
    </div>
    <div class="receipt-row">
        <strong>Shop Number:</strong>
        <span><?php echo htmlspecialchars($payment['shop_number'] ?: 'N/A'); ?></span>
    </div>
    <hr style="margin: 1.5rem 0; border: 1px dashed #ccc;">
    <div class="receipt-row" style="font-size: 1.5rem; font-weight: bold;">
        <strong>Amount Paid:</strong>
        <span>$<?php echo number_format($payment['amount_paid'], 2); ?></span>
    </div>
    <hr style="margin: 1.5rem 0; border: 1px dashed #ccc;">
    <div class="receipt-row">
        <strong>Remaining Balance:</strong>
        <span>$<?php echo number_format($payment['outstanding_balance'], 2); ?></span>
    </div>
    
    <div class="receipt-footer">
        <p>Thank you for your payment.</p>
        <p style="margin-top: 2rem;">________________________<br>Authorized Signature</p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

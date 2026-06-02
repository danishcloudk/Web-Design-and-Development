<?php
require_once 'includes/auth.php';
$page_title = 'Manage Tenants';

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $shop_id = $_POST['shop_id'] ? intval($_POST['shop_id']) : null;
    $name = trim($_POST['name']);
    $contact = trim($_POST['contact']);
    $monthly_rent = floatval($_POST['monthly_rent']);
    $outstanding_balance = floatval($_POST['outstanding_balance']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    
    if (!empty($name) && $monthly_rent > 0) {
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE tenants SET shop_id = ?, name = ?, contact = ?, monthly_rent = ?, outstanding_balance = ?, is_active = ? WHERE id = ?");
            $stmt->execute([$shop_id, $name, $contact, $monthly_rent, $outstanding_balance, $is_active, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO tenants (shop_id, name, contact, monthly_rent, outstanding_balance, is_active) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$shop_id, $name, $contact, $monthly_rent, $outstanding_balance, $is_active]);
        }
        header("Location: tenants.php?msg=success");
        exit();
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM tenants WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: tenants.php?msg=deleted");
    exit();
}

$shops = $pdo->query("SELECT id, shop_number FROM shops")->fetchAll();
$tenants = $pdo->query("SELECT t.*, s.shop_number FROM tenants t LEFT JOIN shops s ON t.shop_id = s.id ORDER BY t.id DESC")->fetchAll();

include 'includes/header.php';
?>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">Operation successful.</div>
<?php endif; ?>

<div class="form-grid">
    <div class="card">
        <div class="card-header">
            <h2>Add / Edit Tenant</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="tenants.php">
                <input type="hidden" name="id" id="tenant_id" value="">
                
                <div class="form-group">
                    <label for="name">Tenant Name</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="shop_id">Assign Shop</label>
                    <select name="shop_id" id="shop_id" class="form-control">
                        <option value="">-- None --</option>
                        <?php foreach ($shops as $shop): ?>
                            <option value="<?php echo $shop['id']; ?>"><?php echo htmlspecialchars($shop['shop_number']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="contact">Contact Info</label>
                    <input type="text" name="contact" id="contact" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="monthly_rent">Monthly Rent ($)</label>
                    <input type="number" step="0.01" name="monthly_rent" id="monthly_rent" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="outstanding_balance">Initial Outstanding Balance ($)</label>
                    <input type="number" step="0.01" name="outstanding_balance" id="outstanding_balance" class="form-control" value="0.00">
                </div>
                
                <div class="form-group" style="display:flex; align-items:center; gap: 0.5rem;">
                    <input type="checkbox" name="is_active" id="is_active" checked>
                    <label for="is_active" style="margin:0;">Active Tenant</label>
                </div>

                <button type="submit" class="btn btn-primary">Save Tenant</button>
                <button type="button" class="btn btn-secondary" onclick="resetForm()" style="margin-top:10px; width:100%">Clear Form</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Tenant List</h2>
        </div>
        <div class="card-body" style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Shop</th>
                        <th>Rent</th>
                        <th>Dues</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tenants as $tenant): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($tenant['name']); ?></td>
                            <td><?php echo htmlspecialchars($tenant['shop_number'] ?: 'None'); ?></td>
                            <td>$<?php echo number_format($tenant['monthly_rent'], 2); ?></td>
                            <td><span style="color: <?php echo $tenant['outstanding_balance'] > 0 ? 'red' : 'green'; ?>;">$<?php echo number_format($tenant['outstanding_balance'], 2); ?></span></td>
                            <td><?php echo $tenant['is_active'] ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>'; ?></td>
                            <td class="action-btns">
                                <button class="btn btn-sm btn-secondary" onclick="editTenant(
                                    <?php echo $tenant['id']; ?>, 
                                    '<?php echo htmlspecialchars(addslashes($tenant['name'])); ?>', 
                                    '<?php echo $tenant['shop_id']; ?>', 
                                    '<?php echo htmlspecialchars(addslashes($tenant['contact'])); ?>', 
                                    '<?php echo $tenant['monthly_rent']; ?>',
                                    '<?php echo $tenant['outstanding_balance']; ?>',
                                    <?php echo $tenant['is_active']; ?>
                                )">Edit</button>
                                <a href="tenants.php?delete=<?php echo $tenant['id']; ?>" class="btn btn-sm btn-danger delete-btn">Del</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function editTenant(id, name, shop_id, contact, rent, dues, active) {
    document.getElementById('tenant_id').value = id;
    document.getElementById('name').value = name;
    document.getElementById('shop_id').value = shop_id;
    document.getElementById('contact').value = contact;
    document.getElementById('monthly_rent').value = rent;
    document.getElementById('outstanding_balance').value = dues;
    document.getElementById('is_active').checked = active == 1;
}
function resetForm() {
    document.getElementById('tenant_id').value = '';
    document.getElementById('name').value = '';
    document.getElementById('shop_id').value = '';
    document.getElementById('contact').value = '';
    document.getElementById('monthly_rent').value = '';
    document.getElementById('outstanding_balance').value = '0.00';
    document.getElementById('is_active').checked = true;
}
</script>

<?php include 'includes/footer.php'; ?>

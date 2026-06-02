<?php
require_once 'includes/auth.php';
$page_title = 'Manage Shops';

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $shop_number = trim($_POST['shop_number']);
    $details = trim($_POST['details']);
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    
    if (!empty($shop_number)) {
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE shops SET shop_number = ?, details = ? WHERE id = ?");
            $stmt->execute([$shop_number, $details, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO shops (shop_number, details) VALUES (?, ?)");
            $stmt->execute([$shop_number, $details]);
        }
        header("Location: shops.php?msg=success");
        exit();
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM shops WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: shops.php?msg=deleted");
    exit();
}

$shops = $pdo->query("SELECT * FROM shops ORDER BY id DESC")->fetchAll();

include 'includes/header.php';
?>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">Operation successful.</div>
<?php endif; ?>

<div class="form-grid">
    <div class="card">
        <div class="card-header">
            <h2>Add / Edit Shop</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="shops.php">
                <input type="hidden" name="id" id="shop_id" value="">
                <div class="form-group">
                    <label for="shop_number">Shop Number</label>
                    <input type="text" name="shop_number" id="shop_number" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="details">Details (Size, Location, etc.)</label>
                    <textarea name="details" id="details" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Save Shop</button>
                <button type="button" class="btn btn-secondary" onclick="resetForm()" style="margin-top:10px; width:100%">Clear Form</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Shop List</h2>
        </div>
        <div class="card-body" style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Shop No.</th>
                        <th>Details</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($shops as $shop): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($shop['shop_number']); ?></td>
                            <td><?php echo htmlspecialchars($shop['details']); ?></td>
                            <td class="action-btns">
                                <button class="btn btn-sm btn-secondary" onclick="editShop(<?php echo $shop['id']; ?>, '<?php echo htmlspecialchars(addslashes($shop['shop_number'])); ?>', '<?php echo htmlspecialchars(addslashes($shop['details'])); ?>')">Edit</button>
                                <a href="shops.php?delete=<?php echo $shop['id']; ?>" class="btn btn-sm btn-danger delete-btn">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function editShop(id, number, details) {
    document.getElementById('shop_id').value = id;
    document.getElementById('shop_number').value = number;
    document.getElementById('details').value = details;
}
function resetForm() {
    document.getElementById('shop_id').value = '';
    document.getElementById('shop_number').value = '';
    document.getElementById('details').value = '';
}
</script>

<?php include 'includes/footer.php'; ?>

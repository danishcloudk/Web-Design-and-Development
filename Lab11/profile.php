<?php
$pageTitle = 'My Profile';
include 'includes/header.php';
include 'includes/connection.php';

// Auth guard
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'Please log in to view your profile.';
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
$errors = [];
$success = '';

// Handle Delete Account
if (isset($_POST['delete_account'])) {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    if ($stmt->execute()) {
        session_destroy();
        header("Location: index.php?msg=deleted");
        exit();
    }
    $stmt->close();
}

// Handle Profile Update
if (isset($_POST['update_profile'])) {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $newPass = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (empty($name) || strlen($name) < 2) {
        $errors['name'] = 'Name must be at least 2 characters.';
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Check email uniqueness (excluding current user)
    if (empty($errors['email'])) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->bind_param("si", $email, $userId);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors['email'] = 'This email is already in use by another account.';
        }
        $stmt->close();
    }

    if (!empty($newPass)) {
        if (strlen($newPass) < 8) {
            $errors['password'] = 'New password must be at least 8 characters.';
        } elseif ($newPass !== $confirm) {
            $errors['confirm'] = 'Passwords do not match.';
        }
    }

    if (empty($errors)) {
        if (!empty($newPass)) {
            $hashed = password_hash($newPass, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("UPDATE users SET name=?, email=?, password=? WHERE id=?");
            $stmt->bind_param("sssi", $name, $email, $hashed, $userId);
        } else {
            $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
            $stmt->bind_param("ssi", $name, $email, $userId);
        }

        if ($stmt->execute()) {
            $_SESSION['user_name']  = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['user']       = $email;
            $_SESSION['success']    = 'Profile updated successfully!';
            header("Location: profile.php");
            exit();
        }
        $stmt->close();
    }
}

// Fetch current user
$stmt = $conn->prepare("SELECT id, name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>

<section class="dashboard-section">
    <div class="container">

        <div class="page-header">
            <h1><i class="bi bi-person-circle me-2" style="color:var(--accent)"></i>My Profile</h1>
            <p>Manage your account information</p>
        </div>

        <div class="row g-4">
            <!-- Profile Summary Card -->
            <div class="col-lg-4">
                <div class="profile-card text-center">
                    <div class="profile-avatar-lg">
                        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                    </div>
                    <h4 class="fw-700 mb-1" style="color:#fff"><?php echo htmlspecialchars($user['name']); ?></h4>
                    <p class="text-muted small mb-3"><?php echo htmlspecialchars($user['email']); ?></p>
                    <span class="badge-accent"><i class="bi bi-shield-check me-1"></i>Active Account</span>

                    <hr style="border-color:var(--dark-border);margin:1.5rem 0;">

                    <div class="text-start">
                        <p class="text-muted small mb-1"><i class="bi bi-hash me-2"></i>User ID: <strong style="color:#e2e8f0"><?php echo $user['id']; ?></strong></p>
                        <p class="text-muted small mb-1"><i class="bi bi-lock me-2"></i>Password: <strong style="color:#e2e8f0">BCrypt Hashed</strong></p>
                    </div>

                    <hr style="border-color:var(--dark-border);margin:1.5rem 0;">

                    <!-- Danger Zone -->
                    <div class="text-start">
                        <p class="text-muted small mb-2" style="color:#f87171 !important"><i class="bi bi-exclamation-triangle me-2"></i><strong>Danger Zone</strong></p>
                        <form method="POST" class="d-inline">
                            <button type="submit" name="delete_account"
                                    class="btn btn-sm w-100 btn-delete-confirm"
                                    style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:#f87171;border-radius:8px;">
                                <i class="bi bi-trash me-2"></i>Delete My Account
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Update Form -->
            <div class="col-lg-8">
                <div class="profile-card">
                    <h5 class="fw-700 mb-4" style="color:#fff"><i class="bi bi-pencil-square me-2" style="color:var(--accent)"></i>Update Information</h5>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger mb-4">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Please fix the errors below before saving.
                        </div>
                    <?php endif; ?>

                    <form method="POST" novalidate>
                        <div class="row g-3">
                            <!-- Name -->
                            <div class="col-12">
                                <label for="name" class="form-label">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>"
                                           id="name" name="name"
                                           value="<?php echo htmlspecialchars($_POST['name'] ?? $user['name']); ?>" required>
                                    <?php if (isset($errors['name'])): ?>
                                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['name']); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-12">
                                <label for="email" class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                                           id="email" name="email"
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? $user['email']); ?>" required>
                                    <?php if (isset($errors['email'])): ?>
                                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['email']); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Divider -->
                            <div class="col-12">
                                <hr style="border-color:var(--dark-border);margin:0.5rem 0;">
                                <p class="text-muted small">Leave password fields empty to keep your current password.</p>
                            </div>

                            <!-- New Password -->
                            <div class="col-md-6">
                                <label for="password" class="form-label">New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>"
                                           id="password" name="new_password" placeholder="Min. 8 characters">
                                    <button type="button" class="input-group-text toggle-password" data-target="password" style="cursor:pointer;border-left:none;">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <?php if (isset($errors['password'])): ?>
                                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['password']); ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="password-strength mt-2" id="strengthBar"></div>
                                <small id="strengthText" class="form-text"></small>
                            </div>

                            <!-- Confirm Password -->
                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label">Confirm New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" class="form-control <?php echo isset($errors['confirm']) ? 'is-invalid' : ''; ?>"
                                           id="confirm_password" name="confirm_password" placeholder="Repeat password">
                                    <?php if (isset($errors['confirm'])): ?>
                                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['confirm']); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="col-12 pt-2">
                                <button type="submit" name="update_profile" class="btn btn-accent px-4 py-2">
                                    <i class="bi bi-check-lg me-2"></i>Save Changes
                                </button>
                                <a href="dashboard.php" class="btn btn-outline-light px-4 py-2 ms-2">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>

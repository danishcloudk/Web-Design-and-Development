<?php
$pageTitle = 'Register';
include 'includes/header.php';
include 'includes/connection.php';

$errors = [];
$formData = ['name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    $formData = ['name' => $name, 'email' => $email];

    // Validation
    if (empty($name) || strlen($name) < 2) {
        $errors['name'] = 'Name must be at least 2 characters.';
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm) {
        $errors['confirm'] = 'Passwords do not match.';
    }

    // Check email uniqueness
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors['email'] = 'This email is already registered.';
        }
        $stmt->close();
    }

    // Insert user
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashedPassword);
        if ($stmt->execute()) {
            $_SESSION['success'] = 'Account created successfully! Please log in.';
            header("Location: login.php");
            exit();
        } else {
            $errors['general'] = 'Registration failed. Please try again.';
        }
        $stmt->close();
    }
}
?>

<section class="auth-section">
    <div class="container">
        <div class="auth-card">
            <!-- Header -->
            <div class="text-center mb-4">
                <div class="mb-3">
                    <span style="font-size:2.5rem; color:var(--accent)"><i class="bi bi-person-plus-fill"></i></span>
                </div>
                <h2 class="auth-card-title">Create Account</h2>
                <p class="auth-card-subtitle">Join today — it's completely free</p>
            </div>

            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert-danger mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo htmlspecialchars($errors['general']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>"
                               id="name" name="name" placeholder="John Doe"
                               value="<?php echo htmlspecialchars($formData['name']); ?>" required>
                        <?php if (isset($errors['name'])): ?>
                            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['name']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                               id="email" name="email" placeholder="you@example.com"
                               value="<?php echo htmlspecialchars($formData['email']); ?>" required>
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['email']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>"
                               id="password" name="password" placeholder="Min. 8 characters" required>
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
                <div class="mb-4">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" class="form-control <?php echo isset($errors['confirm']) ? 'is-invalid' : ''; ?>"
                               id="confirm_password" name="confirm_password" placeholder="Repeat your password" required>
                        <button type="button" class="input-group-text toggle-password" data-target="confirm_password" style="cursor:pointer;border-left:none;">
                            <i class="bi bi-eye"></i>
                        </button>
                        <?php if (isset($errors['confirm'])): ?>
                            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['confirm']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <button type="submit" name="submit" class="btn btn-accent w-100 py-2 mb-3">
                    <i class="bi bi-person-plus me-2"></i>Create Account
                </button>

                <p class="text-center text-muted small mb-0">
                    Already have an account?
                    <a href="login.php" style="color:var(--accent);text-decoration:none;font-weight:600;">Sign in</a>
                </p>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

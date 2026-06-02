<?php
$pageTitle = 'Login';
include 'includes/header.php';
include 'includes/connection.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id']    = $user['id'];
                $_SESSION['user_name']  = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user']       = $user['email'];
                $_SESSION['success']    = 'Welcome back, ' . $user['name'] . '!';
                header("Location: dashboard.php");
                exit();
            } else {
                $error = 'Invalid email or password. Please try again.';
            }
        } else {
            $error = 'Invalid email or password. Please try again.';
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
                    <span style="font-size:2.5rem; color:var(--accent)"><i class="bi bi-box-arrow-in-right"></i></span>
                </div>
                <h2 class="auth-card-title">Welcome Back</h2>
                <p class="auth-card-subtitle">Sign in to your account</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email"
                               placeholder="you@example.com"
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password"
                               name="password" placeholder="Your password" required>
                        <button type="button" class="input-group-text toggle-password" data-target="password" style="cursor:pointer;border-left:none;">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" name="login" class="btn btn-accent w-100 py-2 mb-3">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                </button>

                <p class="text-center text-muted small mb-0">
                    Don't have an account?
                    <a href="register.php" style="color:var(--accent);text-decoration:none;font-weight:600;">Register now</a>
                </p>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

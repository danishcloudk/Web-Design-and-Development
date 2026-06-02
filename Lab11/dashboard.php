<?php
$pageTitle = 'Dashboard';
include 'includes/header.php';
include 'includes/connection.php';

// Auth guard
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'Please log in to access the dashboard.';
    header("Location: login.php");
    exit();
}

// Fetch all users
$usersResult = mysqli_query($conn, "SELECT id, name, email FROM users ORDER BY id DESC");
$totalUsers  = mysqli_num_rows($usersResult);
$users       = mysqli_fetch_all($usersResult, MYSQLI_ASSOC);
?>

<section class="dashboard-section">
    <div class="container">

        <!-- Page Header -->
        <div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h1><i class="bi bi-grid me-2" style="color:var(--accent)"></i>Dashboard</h1>
                <p>Welcome back, <strong style="color:var(--accent)"><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></p>
            </div>
            <div class="d-flex gap-2">
                <a href="profile.php" class="btn btn-outline-accent btn-sm px-3">
                    <i class="bi bi-person me-1"></i>My Profile
                </a>
                <a href="logout.php" class="btn btn-outline-light btn-sm px-3">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </a>
            </div>
        </div>

        <!-- Stats Row -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(0,229,160,0.12);color:var(--accent)">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="stat-value"><?php echo $totalUsers; ?></div>
                    <div class="stat-desc">Total Users</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(99,102,241,0.12);color:#818cf8">
                        <i class="bi bi-person-check-fill"></i>
                    </div>
                    <div class="stat-value">1</div>
                    <div class="stat-desc">Online Now</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(245,158,11,0.12);color:#fbbf24">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div class="stat-value">BCrypt</div>
                    <div class="stat-desc">Password Security</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(239,68,68,0.12);color:#f87171">
                        <i class="bi bi-database-check"></i>
                    </div>
                    <div class="stat-value">MySQL</div>
                    <div class="stat-desc">Database</div>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="table-card">
            <div class="table-card-header">
                <h5><i class="bi bi-table me-2" style="color:var(--accent)"></i>Registered Users</h5>
                <span class="badge-accent"><?php echo $totalUsers; ?> total</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No users found.</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($users as $i => $user): ?>
                        <tr>
                            <td style="color:#64748b;font-size:0.8rem;"><?php echo $user['id']; ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="user-avatar">
                                        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                                    </div>
                                    <span class="fw-600"><?php echo htmlspecialchars($user['name']); ?></span>
                                    <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                        <span class="badge-accent">You</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td style="color:#94a3b8;"><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <span style="display:inline-flex;align-items:center;gap:5px;font-size:0.8rem;color:#22c55e;">
                                    <span style="width:7px;height:7px;border-radius:50%;background:#22c55e;display:inline-block;"></span>Active
                                </span>
                            </td>
                            <td class="text-end">
                                <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                    <a href="profile.php" class="btn btn-outline-accent btn-sm">
                                        <i class="bi bi-pencil me-1"></i>Edit
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>

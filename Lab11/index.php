<?php
$pageTitle = 'Home';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="fade-in-up">
                    <span class="hero-badge">
                        <i class="bi bi-lightning-fill"></i> Full-Stack PHP Project
                    </span>
                </div>
                <h1 class="hero-title fade-in-up delay-1">
                    Build & Manage<br>
                    <span class="accent-word">Users</span> with PHP
                </h1>
                <p class="hero-subtitle fade-in-up delay-2">
                    A modern, secure dynamic website featuring user registration, login, 
                    profile management, and a fully styled Bootstrap dashboard.
                </p>
                <div class="hero-cta-group fade-in-up delay-3">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php" class="btn-hero-primary">
                            <i class="bi bi-grid me-2"></i>Go to Dashboard
                        </a>
                        <a href="profile.php" class="btn-hero-secondary">
                            <i class="bi bi-person me-2"></i>My Profile
                        </a>
                    <?php else: ?>
                        <a href="register.php" class="btn-hero-primary">
                            <i class="bi bi-person-plus me-2"></i>Get Started
                        </a>
                        <a href="login.php" class="btn-hero-secondary">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                        </a>
                    <?php endif; ?>
                </div>
                <div class="stats-row fade-in-up delay-4">
                    <div class="stat-item">
                        <span class="stat-number">5+</span>
                        <span class="stat-label">PHP Pages</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">100%</span>
                        <span class="stat-label">Responsive</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">Secure</span>
                        <span class="stat-label">Password Hashing</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-center align-items-center">
                <div class="hero-illustration fade-in-up delay-2">
                    <svg width="360" height="320" viewBox="0 0 360 320" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Main card -->
                        <rect x="40" y="40" width="280" height="200" rx="16" fill="#111827" stroke="rgba(255,255,255,0.08)" stroke-width="1.5"/>
                        <!-- Top bar -->
                        <rect x="40" y="40" width="280" height="48" rx="16" fill="#1a2236"/>
                        <rect x="40" y="72" width="280" height="16" fill="#1a2236"/>
                        <circle cx="70" cy="64" r="7" fill="#ef4444" opacity="0.7"/>
                        <circle cx="90" cy="64" r="7" fill="#f59e0b" opacity="0.7"/>
                        <circle cx="110" cy="64" r="7" fill="#22c55e" opacity="0.7"/>
                        <!-- URL bar -->
                        <rect x="130" y="56" width="160" height="16" rx="8" fill="rgba(255,255,255,0.06)"/>
                        <text x="145" y="68" font-size="8" fill="#64748b" font-family="monospace">localhost/mywebsite/</text>
                        <!-- Content lines -->
                        <rect x="60" y="108" width="100" height="10" rx="5" fill="#00e5a0" opacity="0.8"/>
                        <rect x="60" y="126" width="240" height="6" rx="3" fill="rgba(255,255,255,0.1)"/>
                        <rect x="60" y="140" width="200" height="6" rx="3" fill="rgba(255,255,255,0.07)"/>
                        <!-- Two buttons -->
                        <rect x="60" y="160" width="80" height="28" rx="8" fill="#00e5a0"/>
                        <text x="80" y="179" font-size="9" fill="#0a0f1e" font-weight="bold" font-family="sans-serif">Register</text>
                        <rect x="152" y="160" width="70" height="28" rx="8" fill="rgba(255,255,255,0.08)" stroke="rgba(255,255,255,0.15)" stroke-width="1"/>
                        <text x="168" y="179" font-size="9" fill="#e2e8f0" font-family="sans-serif">Login</text>
                        <!-- Floating tag -->
                        <rect x="220" y="220" width="120" height="44" rx="10" fill="#1a2236" stroke="rgba(0,229,160,0.3)" stroke-width="1"/>
                        <text x="236" y="238" font-size="8" fill="#00e5a0" font-family="sans-serif">✓ PHP Powered</text>
                        <text x="236" y="254" font-size="8" fill="#64748b" font-family="sans-serif">Bootstrap 5 UI</text>
                        <!-- Small floating card -->
                        <rect x="20" y="200" width="110" height="50" rx="10" fill="#1a2236" stroke="rgba(99,102,241,0.3)" stroke-width="1"/>
                        <circle cx="42" cy="221" r="10" fill="linear-gradient(135deg,#00e5a0,#6366f1)" opacity="0.8"/>
                        <text x="40" y="225" font-size="9" fill="#0a0f1e" font-weight="bold" font-family="sans-serif" text-anchor="middle">U</text>
                        <rect x="58" y="215" width="60" height="6" rx="3" fill="rgba(255,255,255,0.15)"/>
                        <rect x="58" y="228" width="45" height="5" rx="2.5" fill="rgba(255,255,255,0.08)"/>
                        <rect x="30" y="238" width="90" height="5" rx="2.5" fill="rgba(0,229,160,0.2)"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 mb-4">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <span class="section-label">What's Inside</span>
            <h2 class="section-title">Core Features</h2>
            <div class="divider-accent mx-auto"></div>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3 fade-in-up delay-1">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-shield-lock"></i></div>
                    <h5>Secure Auth</h5>
                    <p>Password hashing with PHP's password_hash(), session management, and login protection.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 fade-in-up delay-2">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-person-check"></i></div>
                    <h5>User Profiles</h5>
                    <p>View and update your personal information from a clean, intuitive profile page.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 fade-in-up delay-3">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-table"></i></div>
                    <h5>User Dashboard</h5>
                    <p>Admins can see all registered users displayed in a styled, sortable Bootstrap table.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 fade-in-up delay-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-layout-text-sidebar"></i></div>
                    <h5>Modular Layout</h5>
                    <p>Reusable header.php and footer.php components with Bootstrap 5 navbar and responsive grid.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

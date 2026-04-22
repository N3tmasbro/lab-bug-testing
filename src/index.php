<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';
?>

<div class="hero">
    <h1 class="hero-title">Welcome to VulnShop</h1>
    <p class="hero-subtitle">
        An intentionally vulnerable e-commerce application for bug hunting training. 
        Practice exploiting real-world vulnerabilities in a safe environment.
    </p>
    <?php if (!isLoggedIn()): ?>
        <a href="/auth/login.php" class="btn btn-primary">Login to Start</a>
        <a href="/auth/register.php" class="btn btn-secondary">Create Account</a>
    <?php else: ?>
        <a href="/products/list.php" class="btn btn-primary">Browse Products</a>
    <?php endif; ?>
</div>

<h2 style="text-align: center; margin-bottom: var(--space-lg);">Available Vulnerability Labs</h2>

<div class="vulnerability-grid">
    <div class="vuln-card">
        <div class="vuln-card-icon">💉</div>
        <span class="vuln-badge vuln-sqli">SQLi</span>
        <h3 class="vuln-card-title">SQL Injection</h3>
        <p class="vuln-card-desc">Bypass authentication and extract data using SQL injection attacks on the login form.</p>
        <a href="/auth/login.php" class="vuln-card-link">Go to Login →</a>
    </div>

    <div class="vuln-card">
        <div class="vuln-card-icon">🔓</div>
        <span class="vuln-badge vuln-idor">IDOR</span>
        <h3 class="vuln-card-title">Insecure Direct Object Reference</h3>
        <p class="vuln-card-desc">Access other users' profiles by manipulating the user ID parameter.</p>
        <a href="/profile/view.php?id=1" class="vuln-card-link">View Profiles →</a>
    </div>

    <div class="vuln-card">
        <div class="vuln-card-icon">🎭</div>
        <span class="vuln-badge vuln-csrf">CSRF</span>
        <h3 class="vuln-card-title">Cross-Site Request Forgery</h3>
        <p class="vuln-card-desc">Trick users into performing unwanted actions via malicious requests.</p>
        <a href="/profile/edit.php" class="vuln-card-link">Edit Profile →</a>
    </div>

    <div class="vuln-card">
        <div class="vuln-card-icon">📤</div>
        <span class="vuln-badge vuln-upload">File Upload</span>
        <h3 class="vuln-card-title">Unrestricted File Upload</h3>
        <p class="vuln-card-desc">Upload malicious files to achieve remote code execution.</p>
        <a href="/upload/payment.php" class="vuln-card-link">Upload Files →</a>
    </div>

    <div class="vuln-card">
        <div class="vuln-card-icon">📝</div>
        <span class="vuln-badge vuln-xss">XSS</span>
        <h3 class="vuln-card-title">Stored Cross-Site Scripting</h3>
        <p class="vuln-card-desc">Inject malicious JavaScript through product reviews that persists in the database.</p>
        <a href="/products/list.php" class="vuln-card-link">Write Reviews →</a>
    </div>

    <div class="vuln-card">
        <div class="vuln-card-icon">🌐</div>
        <span class="vuln-badge vuln-ssrf">SSRF</span>
        <h3 class="vuln-card-title">Server-Side Request Forgery</h3>
        <p class="vuln-card-desc">Make the server send requests to internal services and extract sensitive data.</p>
        <a href="/api/stock.php" class="vuln-card-link">Check Stock →</a>
    </div>
</div>

<div class="hint-box" style="margin-top: var(--space-2xl);">
    <div class="hint-title">💡 Getting Started</div>
    <div class="hint-content">
        <p><strong>Default Credentials:</strong></p>
        <ul>
            <li>Admin: <code>admin</code> / <code>admin123</code></li>
            <li>User: <code>john</code> / <code>password123</code></li>
        </ul>
        <p style="margin-top: 10px;">Check the <a href="/admin/settings.php">Settings</a> page to change difficulty levels.</p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

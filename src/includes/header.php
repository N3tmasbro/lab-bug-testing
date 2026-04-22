<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'VulnShop' ?> - VulnShop Lab</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="/" class="nav-brand">
                <span class="brand-icon">🛒</span>
                <span class="brand-text">VulnShop</span>
                <span class="badge-lab">LAB</span>
            </a>
            <ul class="nav-menu">
                <li><a href="/">Home</a></li>
                <li><a href="/products/list.php">Products</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="/profile/view.php?id=<?= getCurrentUserId() ?>">My Profile</a></li>
                    <li><a href="/upload/payment.php">Upload Payment</a></li>
                    <?php if (isAdmin()): ?>
                        <li><a href="/admin/dashboard.php" class="nav-admin">Admin</a></li>
                    <?php endif; ?>
                    <li><a href="/auth/logout.php" class="nav-logout">Logout (<?= htmlspecialchars($_SESSION['username'] ?? '') ?>)</a></li>
                <?php else: ?>
                    <li><a href="/auth/login.php">Login</a></li>
                    <li><a href="/auth/register.php">Register</a></li>
                <?php endif; ?>
            </ul>
            <div class="difficulty-badge difficulty-<?= getDifficulty() ?>">
                <?= strtoupper(getDifficulty()) ?> MODE
            </div>
        </div>
    </nav>
    <main class="main-container">
        <?php displayFlashMessage(); ?>

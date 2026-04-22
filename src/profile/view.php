<?php
/**
 * VIEW PROFILE PAGE
 * VULNERABILITY: IDOR - Can view any user's profile by changing the ID
 */
require_once __DIR__ . '/../config.php';

$difficulty = getDifficulty();
$user_id = $_GET['id'] ?? null;

// Log the access attempt
logPayload('idor', '/profile/view.php', "id=$user_id, session_user=" . getCurrentUserId());

if (!$user_id) {
    if (isLoggedIn()) {
        redirect('/profile/view.php?id=' . getCurrentUserId());
    } else {
        redirect('/auth/login.php', 'Please login to view profiles.', 'warning');
    }
}

// VULNERABLE: No authorization check - any ID can be viewed
if ($difficulty === 'easy') {
    // Direct query with the provided ID - IDOR vulnerable
    $query = "SELECT * FROM users WHERE id = $user_id";
    $result = $conn->query($query);
    
} elseif ($difficulty === 'medium') {
    // Still vulnerable but requires login
    if (!isLoggedIn()) {
        redirect('/auth/login.php', 'Please login first.', 'warning');
    }
    $query = "SELECT * FROM users WHERE id = " . intval($user_id);
    $result = $conn->query($query);
    
} else { // hard
    // Requires login and hides sensitive fields, but still IDOR
    if (!isLoggedIn()) {
        redirect('/auth/login.php', 'Please login first.', 'warning');
    }
    $query = "SELECT id, username, full_name, created_at FROM users WHERE id = " . intval($user_id);
    $result = $conn->query($query);
}

if (!$result || $result->num_rows === 0) {
    $pageTitle = 'Profile Not Found';
    require_once __DIR__ . '/../includes/header.php';
    echo '<div class="alert alert-danger">User not found.</div>';
    if ($conn->error) {
        echo '<div class="alert alert-warning">SQL Error: ' . $conn->error . '</div>';
    }
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$user = $result->fetch_assoc();
$isOwnProfile = isLoggedIn() && getCurrentUserId() == $user_id;

$pageTitle = $user['username'] . "'s Profile";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1 class="page-title">👤 <?= htmlspecialchars($user['full_name'] ?? $user['username']) ?></h1>
    <p class="page-subtitle">User Profile</p>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Profile Information</h2>
        </div>
        
        <table class="table">
            <tr>
                <th>User ID</th>
                <td><?= $user['id'] ?></td>
            </tr>
            <tr>
                <th>Username</th>
                <td><?= htmlspecialchars($user['username']) ?></td>
            </tr>
            <?php if (isset($user['full_name'])): ?>
            <tr>
                <th>Full Name</th>
                <td><?= htmlspecialchars($user['full_name']) ?></td>
            </tr>
            <?php endif; ?>
            <?php if (isset($user['email'])): ?>
            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($user['email']) ?></td>
            </tr>
            <?php endif; ?>
            <?php if (isset($user['phone'])): ?>
            <tr>
                <th>Phone</th>
                <td><?= htmlspecialchars($user['phone']) ?></td>
            </tr>
            <?php endif; ?>
            <?php if (isset($user['address'])): ?>
            <tr>
                <th>Address</th>
                <td><?= htmlspecialchars($user['address']) ?></td>
            </tr>
            <?php endif; ?>
            <?php if (isset($user['is_admin'])): ?>
            <tr>
                <th>Role</th>
                <td><?= $user['is_admin'] ? '<span style="color: var(--warning);">Admin</span>' : 'User' ?></td>
            </tr>
            <?php endif; ?>
            <tr>
                <th>Member Since</th>
                <td><?= $user['created_at'] ?></td>
            </tr>
        </table>
        
        <?php if ($isOwnProfile): ?>
            <div style="margin-top: var(--space-lg);">
                <a href="/profile/edit.php?id=<?= $user['id'] ?>" class="btn btn-primary">Edit Profile</a>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">🎯 IDOR Attack Lab</h2>
        </div>
        
        <div class="hint-box" style="margin: 0;">
            <div class="hint-title">Vulnerability: Insecure Direct Object Reference</div>
            <div class="hint-content">
                <p><strong>Current ID:</strong> <code><?= $user_id ?></code></p>
                <p><strong>Difficulty:</strong> <?= strtoupper($difficulty) ?></p>
                <hr style="margin: 10px 0; border-color: var(--border-color);">
                
                <?php if ($difficulty === 'easy'): ?>
                    <p>✅ No authentication required</p>
                    <p>✅ Full user data exposed</p>
                    <p>✅ SQL injection possible in ID parameter</p>
                    <p><strong>Try:</strong> Change <code>?id=1</code> to <code>?id=2</code></p>
                <?php elseif ($difficulty === 'medium'): ?>
                    <p>⚠️ Login required</p>
                    <p>✅ Full user data exposed</p>
                    <p>❌ ID is sanitized (intval)</p>
                    <p><strong>Try:</strong> Login as any user, then access other IDs</p>
                <?php else: ?>
                    <p>⚠️ Login required</p>
                    <p>⚠️ Limited data exposed</p>
                    <p>❌ ID is sanitized</p>
                    <p><strong>Try:</strong> Still exploitable, some data is visible</p>
                <?php endif; ?>
                
                <hr style="margin: 10px 0; border-color: var(--border-color);">
                <p><strong>Quick Access:</strong></p>
                <p>
                    <a href="/profile/view.php?id=1">User 1</a> |
                    <a href="/profile/view.php?id=2">User 2</a> |
                    <a href="/profile/view.php?id=3">User 3</a> |
                    <a href="/profile/view.php?id=4">User 4</a> |
                    <a href="/profile/view.php?id=5">User 5</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
/**
 * EDIT PROFILE PAGE
 * VULNERABILITIES: IDOR, CSRF, Mass Assignment
 */
require_once __DIR__ . '/../config.php';

$difficulty = getDifficulty();
$error = '';
$success = '';

// Get user ID from parameter
$user_id = $_GET['id'] ?? $_POST['id'] ?? null;

if (!$user_id && isLoggedIn()) {
    $user_id = getCurrentUserId();
}

if (!$user_id) {
    redirect('/auth/login.php', 'Please login to edit profile.', 'warning');
}

// Log access
logPayload('idor', '/profile/edit.php', "id=$user_id, session_user=" . getCurrentUserId());

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    
    // Log the update attempt
    logPayload('csrf', '/profile/edit.php', "POST data: " . json_encode($_POST));
    
    if ($difficulty === 'easy') {
        // VULNERABLE: No CSRF token, no authorization check, mass assignment
        // Whatever ID is in POST/GET can be modified
        $target_id = $_POST['id'] ?? $user_id;
        
        // Mass assignment vulnerability - if 'is_admin' is passed, it will be set!
        $is_admin = isset($_POST['is_admin']) ? intval($_POST['is_admin']) : null;
        
        $query = "UPDATE users SET full_name='$full_name', email='$email', phone='$phone', address='$address'";
        if ($is_admin !== null) {
            $query .= ", is_admin=$is_admin";
        }
        $query .= " WHERE id=$target_id";
        
        if ($conn->query($query)) {
            $success = 'Profile updated successfully!';
            logPayload('idor', '/profile/edit.php', "SUCCESS: Updated user $target_id");
        } else {
            $error = 'Update failed: ' . $conn->error;
        }
        
    } elseif ($difficulty === 'medium') {
        // VULNERABLE: No CSRF token, but requires login
        if (!isLoggedIn()) {
            redirect('/auth/login.php', 'Please login first.', 'warning');
        }
        
        $target_id = intval($_POST['id'] ?? $user_id);
        
        // Still IDOR vulnerable - can edit any user
        $stmt = $conn->prepare("UPDATE users SET full_name=?, email=?, phone=?, address=? WHERE id=?");
        $stmt->bind_param("ssssi", $full_name, $email, $phone, $address, $target_id);
        
        if ($stmt->execute()) {
            $success = 'Profile updated successfully!';
        } else {
            $error = 'Update failed: ' . $stmt->error;
        }
        $stmt->close();
        
    } else { // hard
        // CSRF vulnerable but authorization checked
        if (!isLoggedIn()) {
            redirect('/auth/login.php', 'Please login first.', 'warning');
        }
        
        // Authorization check - but CSRF still works!
        $target_id = getCurrentUserId();
        
        $stmt = $conn->prepare("UPDATE users SET full_name=?, email=?, phone=?, address=? WHERE id=?");
        $stmt->bind_param("ssssi", $full_name, $email, $phone, $address, $target_id);
        
        if ($stmt->execute()) {
            $success = 'Profile updated successfully!';
        } else {
            $error = 'Update failed: ' . $stmt->error;
        }
        $stmt->close();
    }
}

// Fetch current user data
$query = "SELECT * FROM users WHERE id = " . intval($user_id);
$result = $conn->query($query);

if (!$result || $result->num_rows === 0) {
    redirect('/', 'User not found.', 'error');
}

$user = $result->fetch_assoc();
$pageTitle = 'Edit Profile';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1 class="page-title">✏️ Edit Profile</h1>
    <p class="page-subtitle">Editing: <?= htmlspecialchars($user['username']) ?> (ID: <?= $user['id'] ?>)</p>
</div>

<div class="grid grid-2">
    <div class="card">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        
        <!-- VULNERABLE: No CSRF token! -->
        <form method="POST" action="/profile/edit.php">
            <input type="hidden" name="id" value="<?= $user['id'] ?>">
            
            <div class="form-group">
                <label class="form-label">Username (readonly)</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled>
            </div>
            
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="/profile/view.php?id=<?= $user['id'] ?>" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">🎯 CSRF & IDOR Attack Lab</h2>
        </div>
        
        <div class="hint-box" style="margin: 0 0 var(--space-lg) 0;">
            <div class="hint-title">Vulnerability: Cross-Site Request Forgery</div>
            <div class="hint-content">
                <p><strong>Difficulty:</strong> <?= strtoupper($difficulty) ?></p>
                <p>This form has <strong>NO CSRF TOKEN</strong> protection!</p>
                <hr style="margin: 10px 0; border-color: var(--border-color);">
                <p><strong>Attack:</strong> Create an HTML page with this form:</p>
                <pre style="background: var(--bg-primary); padding: 10px; border-radius: 5px; font-size: 0.8rem; overflow-x: auto;">
&lt;form action="http://YOUR_VPS:8080/profile/edit.php" method="POST"&gt;
  &lt;input type="hidden" name="id" value="2"&gt;
  &lt;input type="hidden" name="full_name" value="HACKED!"&gt;
  &lt;input type="hidden" name="email" value="hacked@evil.com"&gt;
  &lt;input type="submit" value="Click me!"&gt;
&lt;/form&gt;</pre>
            </div>
        </div>
        
        <div class="hint-box" style="margin: 0;">
            <div class="hint-title">Vulnerability: IDOR</div>
            <div class="hint-content">
                <p><strong>Difficulty:</strong> <?= strtoupper($difficulty) ?></p>
                <?php if ($difficulty === 'easy'): ?>
                    <p>✅ No auth required</p>
                    <p>✅ Hidden ID field can be modified</p>
                    <p><strong>Try:</strong> Change <code>id</code> in hidden field using DevTools</p>
                    <hr style="margin: 10px 0; border-color: var(--border-color);">
                    <p><strong>Mass Assignment:</strong> Add <code>is_admin=1</code> to become admin!</p>
                <?php elseif ($difficulty === 'medium'): ?>
                    <p>⚠️ Login required</p>
                    <p>✅ Can still edit other users via ID</p>
                    <p>❌ No mass assignment</p>
                <?php else: ?>
                    <p>⚠️ Login required</p>
                    <p>❌ Can only edit own profile</p>
                    <p>✅ CSRF still works!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
/**
 * LOGIN PAGE
 * VULNERABILITIES: SQL Injection, Brute Force (no rate limiting)
 */
require_once __DIR__ . '/../config.php';

$error = '';
$difficulty = getDifficulty();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Log the payload for learning
    logPayload('sqli', '/auth/login.php', "username=$username, password=$password");
    
    if ($difficulty === 'easy') {
        // VULNERABLE: Direct string concatenation - classic SQL injection
        $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
        $result = $conn->query($query);
        
    } elseif ($difficulty === 'medium') {
        // VULNERABLE: Basic escaping but single quotes can still be bypassed
        $username = str_replace("'", "''", $username);
        $password = str_replace("'", "''", $password);
        $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
        $result = $conn->query($query);
        
    } else { // hard
        // VULNERABLE: Uses mysqli_real_escape_string but still vulnerable to timing attacks
        $username = $conn->real_escape_string($username);
        $password = $conn->real_escape_string($password);
        $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
        $result = $conn->query($query);
    }
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['is_admin'] = $user['is_admin'];
        
        redirect('/', 'Welcome back, ' . $user['username'] . '!', 'success');
    } else {
        $error = 'Invalid username or password';
        // VULNERABLE: Reveals if query failed (helps with SQLi debugging)
        if ($conn->error) {
            $error .= ' (SQL Error: ' . $conn->error . ')';
        }
    }
}

$pageTitle = 'Login';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <h1 class="auth-title">🔐 Login</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter username" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>
        
        <div class="auth-footer">
            Don't have an account? <a href="/auth/register.php">Register here</a>
        </div>
    </div>
    
    <div class="hint-box">
        <div class="hint-title">🎯 Vulnerability Hints</div>
        <div class="hint-content">
            <p><strong>Target:</strong> SQL Injection & Brute Force</p>
            <p><strong>Difficulty:</strong> <?= strtoupper($difficulty) ?></p>
            <hr style="margin: 10px 0; border-color: var(--border-color);">
            <?php if ($difficulty === 'easy'): ?>
                <p>Try: <code>' OR 1=1 --</code> as username</p>
                <p>Or: <code>' UNION SELECT 1,2,3,4,5,6,7,8,9,10 --</code></p>
            <?php elseif ($difficulty === 'medium'): ?>
                <p>Basic escaping is in place. Can you bypass it?</p>
                <p>Hint: Try different quote characters or encodings.</p>
            <?php else: ?>
                <p>Real escape string is used. Consider timing attacks.</p>
                <p>Hint: <code>admin' AND SLEEP(5) --</code></p>
            <?php endif; ?>
            <hr style="margin: 10px 0; border-color: var(--border-color);">
            <p><strong>Brute Force:</strong> No rate limiting! Try common passwords.</p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
/**
 * REGISTER PAGE
 * VULNERABILITIES: SQL Injection in INSERT statement
 */
require_once __DIR__ . '/../config.php';

$error = '';
$success = '';
$difficulty = getDifficulty();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $email = $_POST['email'] ?? '';
    $full_name = $_POST['full_name'] ?? '';
    
    // Log the payload
    logPayload('sqli', '/auth/register.php', "username=$username, email=$email");
    
    if (empty($username) || empty($password)) {
        $error = 'Username and password are required';
    } else {
        if ($difficulty === 'easy') {
            // VULNERABLE: Direct INSERT - SQL injection possible
            $query = "INSERT INTO users (username, password, email, full_name) VALUES ('$username', '$password', '$email', '$full_name')";
            
            if ($conn->query($query)) {
                $success = 'Account created successfully! You can now login.';
            } else {
                $error = 'Registration failed: ' . $conn->error;
            }
        } else {
            // Medium/Hard: Use prepared statements for registration
            $stmt = $conn->prepare("INSERT INTO users (username, password, email, full_name) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $password, $email, $full_name);
            
            if ($stmt->execute()) {
                $success = 'Account created successfully! You can now login.';
            } else {
                $error = 'Registration failed: ' . $stmt->error;
            }
            $stmt->close();
        }
    }
}

$pageTitle = 'Register';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <h1 class="auth-title">📝 Register</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">Username *</label>
                <input type="text" name="username" class="form-control" placeholder="Choose a username" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Password *</label>
                <input type="password" name="password" class="form-control" placeholder="Choose a password" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="your@email.com">
            </div>
            
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" placeholder="Your full name">
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Create Account</button>
        </form>
        
        <div class="auth-footer">
            Already have an account? <a href="/auth/login.php">Login here</a>
        </div>
    </div>
    
    <?php if ($difficulty === 'easy'): ?>
    <div class="hint-box">
        <div class="hint-title">🎯 Vulnerability Hints</div>
        <div class="hint-content">
            <p><strong>Target:</strong> SQL Injection in INSERT</p>
            <p>The registration form directly inserts user input into the database.</p>
            <p>Try injecting into the email field:</p>
            <code>test@test.com', 'Test'), (99, 'hacker', 'hacked', 'hacker@evil.com', 'Hacker') --</code>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

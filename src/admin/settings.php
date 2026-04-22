<?php
/**
 * ADMIN SETTINGS - Difficulty and Toggle Controls
 */
require_once __DIR__ . '/../config.php';

$pageTitle = 'Settings';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['difficulty'])) {
        $difficulty = $conn->real_escape_string($_POST['difficulty']);
        $conn->query("UPDATE settings SET setting_value = '$difficulty' WHERE setting_key = 'difficulty'");
        $success = "Difficulty changed to " . strtoupper($difficulty);
    }
    
    // Update toggles
    $toggles = ['sqli', 'xss', 'idor', 'csrf', 'upload', 'ssrf', 'logging'];
    foreach ($toggles as $toggle) {
        $value = isset($_POST[$toggle . '_enabled']) ? '1' : '0';
        $conn->query("UPDATE settings SET setting_value = '$value' WHERE setting_key = '{$toggle}_enabled'");
    }
    
    // Handle reset
    if (isset($_POST['action']) && $_POST['action'] === 'reset_db') {
        // Clear user-generated data
        $conn->query("DELETE FROM reviews WHERE id > 5");
        $conn->query("DELETE FROM uploads");
        $conn->query("DELETE FROM payload_logs");
        $conn->query("DELETE FROM users WHERE id > 5");
        $conn->query("ALTER TABLE reviews AUTO_INCREMENT = 6");
        $conn->query("ALTER TABLE users AUTO_INCREMENT = 6");
        $success = "Database reset to initial state!";
    }
    
    if (!$success) {
        $success = "Settings updated successfully!";
    }
}

// Get current settings
$settings = [];
$result = $conn->query("SELECT * FROM settings");
while ($row = $result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$currentDifficulty = $settings['difficulty'] ?? 'easy';

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1 class="page-title">⚙️ Lab Settings</h1>
    <p class="page-subtitle">Configure difficulty levels and vulnerability modules</p>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<div class="grid grid-2">
    <div class="card">
        <div class="settings-section">
            <h2 class="settings-title">🎚️ Difficulty Level</h2>
            <p style="color: var(--text-secondary); margin-bottom: var(--space-lg);">
                Higher difficulty adds more security controls to bypass.
            </p>
            
            <form method="POST">
                <div style="display: flex; gap: var(--space-md); flex-wrap: wrap;">
                    <label class="card" style="flex: 1; min-width: 150px; cursor: pointer; padding: var(--space-lg); text-align: center; border: 2px solid <?= $currentDifficulty === 'easy' ? 'var(--success)' : 'var(--border-color)' ?>;">
                        <input type="radio" name="difficulty" value="easy" <?= $currentDifficulty === 'easy' ? 'checked' : '' ?> style="display: none;">
                        <div style="font-size: 2rem; margin-bottom: var(--space-sm);">🟢</div>
                        <div style="font-weight: 600;">EASY</div>
                        <small style="color: var(--text-muted);">No filters</small>
                    </label>
                    
                    <label class="card" style="flex: 1; min-width: 150px; cursor: pointer; padding: var(--space-lg); text-align: center; border: 2px solid <?= $currentDifficulty === 'medium' ? 'var(--warning)' : 'var(--border-color)' ?>;">
                        <input type="radio" name="difficulty" value="medium" <?= $currentDifficulty === 'medium' ? 'checked' : '' ?> style="display: none;">
                        <div style="font-size: 2rem; margin-bottom: var(--space-sm);">🟡</div>
                        <div style="font-weight: 600;">MEDIUM</div>
                        <small style="color: var(--text-muted);">Basic filters</small>
                    </label>
                    
                    <label class="card" style="flex: 1; min-width: 150px; cursor: pointer; padding: var(--space-lg); text-align: center; border: 2px solid <?= $currentDifficulty === 'hard' ? 'var(--danger)' : 'var(--border-color)' ?>;">
                        <input type="radio" name="difficulty" value="hard" <?= $currentDifficulty === 'hard' ? 'checked' : '' ?> style="display: none;">
                        <div style="font-size: 2rem; margin-bottom: var(--space-sm);">🔴</div>
                        <div style="font-weight: 600;">HARD</div>
                        <small style="color: var(--text-muted);">Advanced filters</small>
                    </label>
                </div>
                
                <button type="submit" class="btn btn-primary" style="margin-top: var(--space-lg);">Save Difficulty</button>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="settings-section">
            <h2 class="settings-title">🔘 Vulnerability Toggles</h2>
            <p style="color: var(--text-secondary); margin-bottom: var(--space-lg);">
                Enable or disable specific vulnerability modules.
            </p>
            
            <form method="POST">
                <?php
                $vulnTypes = [
                    'sqli' => ['SQL Injection', '💉'],
                    'xss' => ['Cross-Site Scripting', '📝'],
                    'idor' => ['IDOR', '🔓'],
                    'csrf' => ['CSRF', '🎭'],
                    'upload' => ['File Upload', '📤'],
                    'ssrf' => ['SSRF', '🌐'],
                    'logging' => ['Payload Logging', '📊']
                ];
                
                foreach ($vulnTypes as $key => $info): 
                    $enabled = ($settings[$key . '_enabled'] ?? '1') === '1';
                ?>
                <div class="toggle-group">
                    <span class="toggle-label"><?= $info[1] ?> <?= $info[0] ?></span>
                    <input type="hidden" name="<?= $key ?>_enabled" value="<?= $enabled ? '1' : '0' ?>">
                    <div class="toggle-switch <?= $enabled ? 'active' : '' ?>"></div>
                </div>
                <?php endforeach; ?>
                
                <button type="submit" class="btn btn-primary" style="margin-top: var(--space-lg);">Save Toggles</button>
            </form>
        </div>
    </div>
</div>

<div class="card" style="margin-top: var(--space-xl);">
    <div class="settings-section">
        <h2 class="settings-title">🔄 Reset Lab</h2>
        <p style="color: var(--text-secondary); margin-bottom: var(--space-lg);">
            Reset the database to its initial state. This will:
        </p>
        <ul style="color: var(--text-secondary); margin-bottom: var(--space-lg);">
            <li>Delete all user-created accounts (keep defaults)</li>
            <li>Delete all uploaded files</li>
            <li>Delete all custom reviews</li>
            <li>Clear all payload logs</li>
        </ul>
        
        <form method="POST">
            <input type="hidden" name="action" value="reset_db">
            <button type="submit" class="btn btn-danger" data-confirm="Are you sure? This will reset all lab data!">
                🗑️ Reset Database
            </button>
        </form>
    </div>
</div>

<div class="hint-box" style="margin-top: var(--space-xl);">
    <div class="hint-title">💡 Difficulty Levels Explained</div>
    <div class="hint-content">
        <table class="table">
            <thead>
                <tr>
                    <th>Vuln</th>
                    <th>Easy</th>
                    <th>Medium</th>
                    <th>Hard</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>SQLi</td>
                    <td>No escaping</td>
                    <td>Basic quote escape</td>
                    <td>real_escape_string</td>
                </tr>
                <tr>
                    <td>XSS</td>
                    <td>No filter</td>
                    <td>&lt;script&gt; blocked</td>
                    <td>HTML encoded</td>
                </tr>
                <tr>
                    <td>IDOR</td>
                    <td>No auth</td>
                    <td>Auth required</td>
                    <td>Limited data</td>
                </tr>
                <tr>
                    <td>CSRF</td>
                    <td>No token</td>
                    <td>No token</td>
                    <td>No token (auth only)</td>
                </tr>
                <tr>
                    <td>Upload</td>
                    <td>No filter</td>
                    <td>Extension blacklist</td>
                    <td>MIME check</td>
                </tr>
                <tr>
                    <td>SSRF</td>
                    <td>No filter</td>
                    <td>IP blacklist</td>
                    <td>DNS + protocol check</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

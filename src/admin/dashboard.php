<?php
/**
 * ADMIN DASHBOARD - Payload Logs Viewer
 */
require_once __DIR__ . '/../config.php';

$pageTitle = 'Admin Dashboard';

// Get filter parameters
$filter_type = $_GET['type'] ?? '';
$limit = intval($_GET['limit'] ?? 50);

// Build query
$query = "SELECT * FROM payload_logs";
if ($filter_type) {
    $query .= " WHERE vulnerability_type = '" . $conn->real_escape_string($filter_type) . "'";
}
$query .= " ORDER BY created_at DESC LIMIT $limit";

$logs = $conn->query($query);

// Get vulnerability types for filter
$types = $conn->query("SELECT DISTINCT vulnerability_type FROM payload_logs")->fetch_all(MYSQLI_ASSOC);

// Handle clear logs
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'clear') {
        $conn->query("TRUNCATE TABLE payload_logs");
        redirect('/admin/dashboard.php', 'Logs cleared successfully!', 'success');
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1 class="page-title">📊 Payload Logs Dashboard</h1>
    <p class="page-subtitle">Monitor all exploitation attempts against the lab</p>
</div>

<div class="card" style="margin-bottom: var(--space-xl);">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-md);">
        <form method="GET" style="display: flex; gap: var(--space-md); align-items: center;">
            <select name="type" class="form-control" style="width: auto;">
                <option value="">All Types</option>
                <?php foreach ($types as $type): ?>
                    <option value="<?= htmlspecialchars($type['vulnerability_type']) ?>" <?= $filter_type === $type['vulnerability_type'] ? 'selected' : '' ?>>
                        <?= strtoupper(htmlspecialchars($type['vulnerability_type'])) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select name="limit" class="form-control" style="width: auto;">
                <option value="25" <?= $limit === 25 ? 'selected' : '' ?>>25 rows</option>
                <option value="50" <?= $limit === 50 ? 'selected' : '' ?>>50 rows</option>
                <option value="100" <?= $limit === 100 ? 'selected' : '' ?>>100 rows</option>
                <option value="500" <?= $limit === 500 ? 'selected' : '' ?>>500 rows</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
        </form>
        
        <form method="POST" style="display: inline;">
            <input type="hidden" name="action" value="clear">
            <button type="submit" class="btn btn-danger" data-confirm="Are you sure you want to clear all logs?">
                🗑️ Clear All Logs
            </button>
        </form>
    </div>
</div>

<div class="card">
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Type</th>
                    <th>Endpoint</th>
                    <th>Payload</th>
                    <th>IP</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($logs->num_rows > 0): ?>
                    <?php while ($log = $logs->fetch_assoc()): ?>
                        <tr>
                            <td><?= $log['id'] ?></td>
                            <td>
                                <span class="vuln-badge vuln-<?= strtolower($log['vulnerability_type']) ?>">
                                    <?= strtoupper(htmlspecialchars($log['vulnerability_type'])) ?>
                                </span>
                            </td>
                            <td><code><?= htmlspecialchars($log['endpoint']) ?></code></td>
                            <td>
                                <div class="payload-cell"><?= htmlspecialchars(substr($log['payload'], 0, 200)) ?><?= strlen($log['payload']) > 200 ? '...' : '' ?></div>
                            </td>
                            <td><?= htmlspecialchars($log['ip_address']) ?></td>
                            <td style="white-space: nowrap;"><?= $log['created_at'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted);">
                            No payloads logged yet. Start exploiting!
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="hint-box" style="margin-top: var(--space-xl);">
    <div class="hint-title">💡 About Payload Logging</div>
    <div class="hint-content">
        <p>This dashboard shows all payloads sent to vulnerable endpoints. Use it to:</p>
        <ul>
            <li>Verify your exploits are being received</li>
            <li>Debug failed attack attempts</li>
            <li>Track your progress across vulnerability types</li>
        </ul>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

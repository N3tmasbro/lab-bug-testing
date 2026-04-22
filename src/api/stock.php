<?php
/**
 * STOCK CHECK API
 * VULNERABILITY: Server-Side Request Forgery (SSRF)
 */
require_once __DIR__ . '/../config.php';

$difficulty = getDifficulty();
$error = '';
$result = '';
$responseHeaders = '';

// Get branches for dropdown
$branches = $conn->query("SELECT * FROM branches WHERE is_active = 1")->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['url'])) {
    $url = $_POST['branch_url'] ?? $_GET['url'] ?? '';
    $product_id = $_POST['product_id'] ?? $_GET['product_id'] ?? 1;
    
    // Log the payload
    logPayload('ssrf', '/api/stock.php', "url=$url");
    
    if (empty($url)) {
        $error = 'Please select a branch or enter a URL.';
    } else {
        if ($difficulty === 'easy') {
            // VULNERABLE: No validation - fetch any URL
            $context = stream_context_create([
                'http' => [
                    'timeout' => 5,
                    'ignore_errors' => true,
                    'follow_location' => true,
                    'max_redirects' => 5
                ],
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false
                ]
            ]);
            
            $response = @file_get_contents($url, false, $context);
            
            if ($response !== false) {
                $result = $response;
                // Capture response headers
                if (isset($http_response_header)) {
                    $responseHeaders = implode("\n", $http_response_header);
                }
            } else {
                $lastError = error_get_last();
                $error = 'Failed to fetch URL: ' . ($lastError['message'] ?? 'Unknown error');
            }
            
        } elseif ($difficulty === 'medium') {
            // VULNERABLE: Whitelist check but bypassable via DNS rebinding or redirects
            $allowedHosts = ['localhost', '127.0.0.1'];
            $parsedUrl = parse_url($url);
            $host = $parsedUrl['host'] ?? '';
            
            // Weak check - can be bypassed
            $isBlocked = false;
            foreach (['127.', '192.168.', '10.', '169.254.', 'localhost'] as $blocked) {
                if (stripos($host, $blocked) !== false) {
                    $isBlocked = true;
                    break;
                }
            }
            
            if ($isBlocked) {
                $error = "Access to internal IPs is blocked! (Host: $host)";
            } else {
                // Still vulnerable to DNS rebinding, 0.0.0.0, IPv6 localhost, etc.
                $context = stream_context_create([
                    'http' => ['timeout' => 5, 'ignore_errors' => true]
                ]);
                $response = @file_get_contents($url, false, $context);
                
                if ($response !== false) {
                    $result = $response;
                    if (isset($http_response_header)) {
                        $responseHeaders = implode("\n", $http_response_header);
                    }
                } else {
                    $error = 'Failed to fetch URL.';
                }
            }
            
        } else { // hard
            // VULNERABLE: Protocol restriction but still bypassable
            $parsedUrl = parse_url($url);
            $scheme = $parsedUrl['scheme'] ?? '';
            $host = $parsedUrl['host'] ?? '';
            
            // Only allow http/https
            if (!in_array($scheme, ['http', 'https'])) {
                $error = "Only HTTP/HTTPS protocols allowed! (Got: $scheme)";
            } else {
                // Resolve DNS to check for internal IPs
                $ip = gethostbyname($host);
                
                $blockedRanges = ['127.', '10.', '192.168.', '172.16.', '169.254.'];
                $isBlocked = false;
                foreach ($blockedRanges as $range) {
                    if (strpos($ip, $range) === 0) {
                        $isBlocked = true;
                        break;
                    }
                }
                
                if ($isBlocked) {
                    $error = "Internal IP detected and blocked! (IP: $ip)";
                } else {
                    // Still vulnerable to DNS rebinding and TOCTOU attacks
                    $context = stream_context_create([
                        'http' => ['timeout' => 5, 'ignore_errors' => true]
                    ]);
                    $response = @file_get_contents($url, false, $context);
                    
                    if ($response !== false) {
                        $result = $response;
                        if (isset($http_response_header)) {
                            $responseHeaders = implode("\n", $http_response_header);
                        }
                    } else {
                        $error = 'Failed to fetch URL.';
                    }
                }
            }
        }
    }
}

$pageTitle = 'Check Stock';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1 class="page-title">📦 Check Stock at Branches</h1>
    <p class="page-subtitle">Query our branch warehouses for real-time stock information</p>
</div>

<div class="grid grid-2">
    <div>
        <div class="stock-form">
            <h3 style="margin-bottom: var(--space-lg);">Query Branch Stock</h3>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Select Branch</label>
                    <select name="branch_url" class="form-control">
                        <option value="">-- Select a branch --</option>
                        <?php foreach ($branches as $branch): ?>
                            <option value="<?= htmlspecialchars($branch['api_url']) ?>">
                                <?= htmlspecialchars($branch['name']) ?> (<?= htmlspecialchars($branch['location']) ?>)
                            </option>
                        <?php endforeach; ?>
                        <option value="custom">Custom URL...</option>
                    </select>
                </div>
                
                <div class="form-group" id="customUrlGroup" style="display: none;">
                    <label class="form-label">Custom URL</label>
                    <input type="text" name="custom_url" id="customUrl" class="form-control" placeholder="http://...">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Product ID</label>
                    <input type="number" name="product_id" class="form-control" value="1" min="1">
                </div>
                
                <button type="submit" class="btn btn-primary">Check Stock</button>
            </form>
        </div>
        
        <?php if ($result): ?>
            <div class="card" style="margin-top: var(--space-lg);">
                <h3 style="margin-bottom: var(--space-md);">Response</h3>
                <?php if ($responseHeaders): ?>
                    <details style="margin-bottom: var(--space-md);">
                        <summary style="cursor: pointer; color: var(--text-secondary);">Response Headers</summary>
                        <pre style="background: var(--bg-primary); padding: var(--space-md); border-radius: var(--radius-sm); margin-top: var(--space-sm); font-size: 0.8rem; overflow-x: auto;"><?= htmlspecialchars($responseHeaders) ?></pre>
                    </details>
                <?php endif; ?>
                <div class="stock-result"><?= htmlspecialchars($result) ?></div>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">🎯 SSRF Attack Lab</h2>
        </div>
        
        <div class="hint-box" style="margin: 0;">
            <div class="hint-title">Vulnerability: Server-Side Request Forgery</div>
            <div class="hint-content">
                <p><strong>Difficulty:</strong> <?= strtoupper($difficulty) ?></p>
                <p><strong>Goal:</strong> Access internal services or cloud metadata!</p>
                <hr style="margin: 10px 0; border-color: var(--border-color);">
                
                <?php if ($difficulty === 'easy'): ?>
                    <p>✅ No URL validation</p>
                    <p><strong>Try these payloads:</strong></p>
                    <ul>
                        <li><code>http://127.0.0.1:3306</code> (MySQL)</li>
                        <li><code>http://localhost:80</code> (Web server)</li>
                        <li><code>http://169.254.169.254/latest/meta-data/</code> (AWS)</li>
                        <li><code>file:///etc/passwd</code> (Local file)</li>
                        <li><code>dict://127.0.0.1:6379/info</code> (Redis)</li>
                    </ul>
                    
                <?php elseif ($difficulty === 'medium'): ?>
                    <p>⚠️ Internal IPs blocked (weak check)</p>
                    <p><strong>Bypasses to try:</strong></p>
                    <ul>
                        <li><code>http://0.0.0.0:80</code></li>
                        <li><code>http://[::1]:80</code> (IPv6)</li>
                        <li><code>http://127.0.0.1.nip.io</code></li>
                        <li><code>http://localhost.localdomain</code></li>
                        <li>DNS rebinding attack</li>
                    </ul>
                    
                <?php else: ?>
                    <p>⚠️ Protocol limited + DNS resolution check</p>
                    <p><strong>Bypasses to try:</strong></p>
                    <ul>
                        <li>DNS rebinding (TOCTOU)</li>
                        <li>HTTP redirects to internal IP</li>
                        <li><code>http://2130706433</code> (decimal IP)</li>
                        <li><code>http://0x7f000001</code> (hex IP)</li>
                    </ul>
                <?php endif; ?>
                
                <hr style="margin: 10px 0; border-color: var(--border-color);">
                <p><strong>Port Scan Example:</strong></p>
                <p>Use Burp Intruder to scan ports 1-1000 on 127.0.0.1</p>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelector('select[name="branch_url"]').addEventListener('change', function() {
    const customGroup = document.getElementById('customUrlGroup');
    const customInput = document.getElementById('customUrl');
    
    if (this.value === 'custom') {
        customGroup.style.display = 'block';
        this.name = '';
        customInput.name = 'branch_url';
    } else {
        customGroup.style.display = 'none';
        this.name = 'branch_url';
        customInput.name = 'custom_url';
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
/**
 * PRODUCTS LIST PAGE
 */
require_once __DIR__ . '/../config.php';

$result = $conn->query("SELECT * FROM products ORDER BY id");
$products = $result->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Products';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1 class="page-title">🛍️ Our Products</h1>
    <p class="page-subtitle">Browse our amazing collection of tech products</p>
</div>

<div class="grid grid-4">
    <?php foreach ($products as $product): ?>
    <div class="product-card">
        <div class="product-image">
            <?php
            $icons = ['💻', '🖱️', '⌨️', '🖥️', '🔌', '📱', '🎧', '📲'];
            echo $icons[$product['id'] % count($icons)];
            ?>
        </div>
        <div class="product-info">
            <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
            <p class="product-price">$<?= number_format($product['price'], 2) ?></p>
            <p class="product-stock">Stock: <?= $product['stock'] ?> units</p>
            <div style="margin-top: var(--space-md);">
                <a href="/products/reviews.php?id=<?= $product['id'] ?>" class="btn btn-primary" style="padding: var(--space-sm) var(--space-md); font-size: 0.9rem;">
                    View Reviews
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="hint-box" style="margin-top: var(--space-2xl);">
    <div class="hint-title">💡 XSS Target</div>
    <div class="hint-content">
        <p>Click on any product to view and submit reviews. The review form is vulnerable to <strong>Stored XSS</strong>!</p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php ob_start(); ?>

<div class="products-page">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="my-3">
            <ol class="breadcrumb">
                <?php foreach ($breadcrumb as $item): ?>
                    <?php if (empty($item['url'])): ?>
                        <li class="breadcrumb-item active"><?= htmlspecialchars($item['name']) ?></li>
                    <?php else: ?>
                        <li class="breadcrumb-item">
                            <a href="<?= BASE_URL . $item['url'] ?>"><?= htmlspecialchars($item['name']) ?></a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ol>
        </nav>

        <!-- Search Header -->
        <div class="page-header mb-4">
            <h1 class="page-title">
                <i class="fas fa-search me-2"></i>Search Results for "<?= htmlspecialchars($keyword) ?>"
            </h1>
            <p class="page-subtitle"><?= count($products) ?> products found</p>
        </div>

        <!-- Products Grid -->
        <?php if (!empty($products)): ?>
        <div class="products-grid">
            <?php 
            require_once __DIR__ . '/../components/product-card.php';
            foreach ($products as $product): 
                renderProductCard($product);
            endforeach; 
            ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-search fa-4x text-muted mb-3"></i>
            <h3>No products found</h3>
            <p class="text-muted">Try searching with different keywords</p>
            <a href="<?= BASE_URL ?>/products" class="btn btn-primary mt-3">Browse All Products</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>

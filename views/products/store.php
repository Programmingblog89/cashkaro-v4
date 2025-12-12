<?php ob_start(); ?>

<div class="products-page store-products-page">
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

        <!-- Store Header -->
        <div class="store-header mb-4">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <?php if (!empty($store['logo'])): ?>
                        <img src="<?= BASE_URL ?>/public/uploads/stores/<?= $store['logo'] ?>" 
                             alt="<?= htmlspecialchars($store['name']) ?>" 
                             class="store-header-logo">
                        <?php endif; ?>
                        <div>
                            <h1 class="store-title"><?= htmlspecialchars($store['name']) ?> Products</h1>
                            <?php if (!empty($store['cashback_text'])): ?>
                            <div class="store-cashback-badge">
                                <i class="fas fa-gift me-2"></i>
                                <?= htmlspecialchars($store['cashback_text']) ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if (!empty($store['description'])): ?>
                    <p class="store-description"><?= htmlspecialchars($store['description']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="col-lg-4 text-end">
                    <a href="<?= BASE_URL ?>/store/<?= $store['slug'] ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-store me-2"></i>View Store Details
                    </a>
                </div>
            </div>
        </div>

        <!-- Products Count -->
        <div class="results-info mb-4">
            <p class="text-muted">
                <strong><?= count($products) ?></strong> products available at <?= htmlspecialchars($store['name']) ?>
            </p>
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

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <nav aria-label="Product pagination" class="mt-5">
            <ul class="pagination justify-content-center">
                <?php if ($currentPage > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="<?= BASE_URL ?>/store/<?= $store['slug'] ?>/products?page=<?= $currentPage - 1 ?>">Previous</a>
                </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i == $currentPage): ?>
                        <li class="page-item active"><span class="page-link"><?= $i ?></span></li>
                    <?php elseif ($i == 1 || $i == $totalPages || abs($i - $currentPage) <= 2): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= BASE_URL ?>/store/<?= $store['slug'] ?>/products?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php elseif (abs($i - $currentPage) == 3): ?>
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($currentPage < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="<?= BASE_URL ?>/store/<?= $store['slug'] ?>/products?page=<?= $currentPage + 1 ?>">Next</a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>

        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
            <h3>No products found</h3>
            <p class="text-muted">No products are currently available at this store. Check back later!</p>
            <a href="<?= BASE_URL ?>/products" class="btn btn-primary mt-3">Browse All Products</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.store-products-page {
    background: #f8f9fa;
    min-height: 100vh;
    padding: 30px 0;
}

.store-header {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.store-header-logo {
    max-width: 120px;
    max-height: 80px;
    object-fit: contain;
}

.store-title {
    font-size: 32px;
    font-weight: 800;
    color: #1a1a1a;
    margin: 0;
}

.store-cashback-badge {
    display: inline-block;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
    margin-top: 8px;
}

.store-description {
    font-size: 15px;
    color: #666;
    line-height: 1.6;
    margin: 0;
}

.results-info {
    background: white;
    padding: 16px 24px;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

@media (max-width: 768px) {
    .store-title {
        font-size: 24px;
    }
    
    .store-header {
        padding: 20px;
    }
    
    .store-header .col-lg-4 {
        margin-top: 20px;
        text-align: left !important;
    }
}
</style>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>
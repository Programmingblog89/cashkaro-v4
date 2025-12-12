<?php ob_start(); ?>

<div class="products-page category-products-page">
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

        <!-- Category Header -->
        <div class="category-header mb-4">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <?php if (!empty($category['icon'])): ?>
                    <i class="<?= $category['icon'] ?> category-header-icon"></i>
                    <?php endif; ?>
                    <h1 class="category-title"><?= htmlspecialchars($category['name']) ?></h1>
                    <?php if (!empty($category['description'])): ?>
                    <p class="category-description"><?= htmlspecialchars($category['description']) ?></p>
                    <?php endif; ?>
                </div>
                <?php if (!empty($category['image'])): ?>
                <div class="col-lg-4 text-end">
                    <img src="<?= BASE_URL ?>/public/uploads/categories/<?= $category['image'] ?>" 
                         alt="<?= htmlspecialchars($category['name']) ?>" 
                         class="category-header-image">
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Products Count -->
        <div class="results-info mb-4">
            <p class="text-muted">
                <strong><?= count($products) ?></strong> products found in <?= htmlspecialchars($category['name']) ?>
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
                    <a class="page-link" href="<?= BASE_URL ?>/products/category/<?= $category['slug'] ?>?page=<?= $currentPage - 1 ?>">Previous</a>
                </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i == $currentPage): ?>
                        <li class="page-item active"><span class="page-link"><?= $i ?></span></li>
                    <?php elseif ($i == 1 || $i == $totalPages || abs($i - $currentPage) <= 2): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= BASE_URL ?>/products/category/<?= $category['slug'] ?>?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php elseif (abs($i - $currentPage) == 3): ?>
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($currentPage < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="<?= BASE_URL ?>/products/category/<?= $category['slug'] ?>?page=<?= $currentPage + 1 ?>">Next</a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>

        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
            <h3>No products found</h3>
            <p class="text-muted">No products are available in this category yet. Check back later!</p>
            <a href="<?= BASE_URL ?>/products" class="btn btn-primary mt-3">Browse All Products</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.category-products-page {
    background: #f8f9fa;
    min-height: 100vh;
    padding: 30px 0;
}

.category-header {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.category-header-icon {
    font-size: 48px;
    color: #2196f3;
    margin-bottom: 16px;
    display: inline-block;
}

.category-title {
    font-size: 36px;
    font-weight: 800;
    color: #1a1a1a;
    margin-bottom: 12px;
}

.category-description {
    font-size: 16px;
    color: #666;
    line-height: 1.6;
    margin: 0;
}

.category-header-image {
    max-width: 100%;
    height: auto;
    max-height: 200px;
    object-fit: contain;
}

.results-info {
    background: white;
    padding: 16px 24px;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

@media (max-width: 768px) {
    .category-title {
        font-size: 28px;
    }
    
    .category-header-icon {
        font-size: 36px;
    }
    
    .category-header {
        padding: 20px;
    }
}
</style>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>
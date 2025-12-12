<?php ob_start(); ?>

<div class="products-page-with-sidebar">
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

        <div class="row">
            <!-- Sidebar with Categories -->
            <div class="col-lg-3 mb-4">
                <div class="category-sidebar">
                    <h5 class="sidebar-title">
                        <i class="fas fa-filter me-2"></i>Shop by Category
                    </h5>
                    
                    <div class="category-list">
                        <!-- All Products -->
                        <a href="<?= BASE_URL ?>/products" 
                           class="category-item <?= !$selectedCategory ? 'active' : '' ?>">
                            <i class="fas fa-th-large me-2"></i>
                            <span>All Products</span>
                            <span class="product-count"><?= $totalProducts ?></span>
                        </a>

                        <!-- Individual Categories -->
                        <?php foreach ($categories as $cat): ?>
                        <a href="<?= BASE_URL ?>/products/category/<?= $cat['slug'] ?>" 
                           class="category-item <?= ($selectedCategory && $selectedCategory['id'] == $cat['id']) ? 'active' : '' ?>">
                            <?php if (!empty($cat['icon'])): ?>
                            <i class="<?= $cat['icon'] ?> me-2"></i>
                            <?php else: ?>
                            <i class="fas fa-box me-2"></i>
                            <?php endif; ?>
                            <span><?= htmlspecialchars($cat['name']) ?></span>
                            <span class="product-count"><?= isset($cat['product_count']) ? $cat['product_count'] : 0 ?></span>
                        </a>
                        <?php endforeach; ?>
                    </div>

                    <!-- Filters Card -->
                    <div class="filters-card mt-4">
                        <h6 class="filter-title">Quick Links</h6>
                        <div class="quick-links">
                            <a href="<?= BASE_URL ?>/products/featured" class="quick-link">
                                <i class="fas fa-star text-warning"></i> Featured Products
                            </a>
                            <a href="<?= BASE_URL ?>/products/trending" class="quick-link">
                                <i class="fas fa-fire text-danger"></i> Trending Products
                            </a>
                            <a href="<?= BASE_URL ?>/products/bestsellers" class="quick-link">
                                <i class="fas fa-trophy text-success"></i> Bestsellers
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <!-- Page Header -->
                <div class="products-header mb-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <h1 class="products-title mb-1">
                                <?= $selectedCategory ? htmlspecialchars($selectedCategory['name']) : 'All Products' ?>
                            </h1>
                            <p class="text-muted mb-0">
                                <?= $totalProducts ?> products found
                            </p>
                        </div>
                        
                        <!-- Sort Options (Optional) -->
                        <div class="sort-options">
                            <select class="form-select form-select-sm" onchange="location = this.value;">
                                <option value="">Sort by</option>
                                <option value="?sort=price_low">Price: Low to High</option>
                                <option value="?sort=price_high">Price: High to Low</option>
                                <option value="?sort=newest">Newest First</option>
                                <option value="?sort=popular">Most Popular</option>
                            </select>
                        </div>
                    </div>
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
                            <?php 
                            $prevUrl = $selectedCategory 
                                ? BASE_URL . '/category/' . $selectedCategory['slug'] . '?page=' . ($currentPage - 1)
                                : BASE_URL . '/products?page=' . ($currentPage - 1);
                            ?>
                            <a class="page-link" href="<?= $prevUrl ?>">Previous</a>
                        </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php if ($i == $currentPage): ?>
                                <li class="page-item active"><span class="page-link"><?= $i ?></span></li>
                            <?php elseif ($i == 1 || $i == $totalPages || abs($i - $currentPage) <= 2): ?>
                                <li class="page-item">
                                    <?php 
                                    $pageUrl = $selectedCategory 
                                        ? BASE_URL . '/category/' . $selectedCategory['slug'] . '?page=' . $i
                                        : BASE_URL . '/products?page=' . $i;
                                    ?>
                                    <a class="page-link" href="<?= $pageUrl ?>"><?= $i ?></a>
                                </li>
                            <?php elseif (abs($i - $currentPage) == 3): ?>
                                <li class="page-item disabled"><span class="page-link">...</span></li>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php if ($currentPage < $totalPages): ?>
                        <li class="page-item">
                            <?php 
                            $nextUrl = $selectedCategory 
                                ? BASE_URL . '/category/' . $selectedCategory['slug'] . '?page=' . ($currentPage + 1)
                                : BASE_URL . '/products?page=' . ($currentPage + 1);
                            ?>
                            <a class="page-link" href="<?= $nextUrl ?>">Next</a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <?php endif; ?>

                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                    <h3>No products found</h3>
                    <p class="text-muted">
                        <?= $selectedCategory 
                            ? 'No products available in this category yet.' 
                            : 'No products available. Check back later!' 
                        ?>
                    </p>
                    <?php if ($selectedCategory): ?>
                    <a href="<?= BASE_URL ?>/products" class="btn btn-primary mt-3">View All Products</a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.products-page-with-sidebar {
    background: #f8f9fa;
    min-height: 100vh;
    padding: 30px 0;
}

/* Category Sidebar Styles */
.category-sidebar {
    background: white;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    position: sticky;
    top: 100px;
}

.sidebar-title {
    font-size: 18px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid #e0e0e0;
}

.category-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.category-item {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    border-radius: 8px;
    color: #555;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 14px;
    font-weight: 500;
    position: relative;
}

.category-item:hover {
    background: #f0f7ff;
    color: #2196f3;
    transform: translateX(4px);
}

.category-item.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: 600;
}

.category-item i {
    font-size: 16px;
    width: 20px;
}

.category-item span:nth-child(2) {
    flex: 1;
}

.product-count {
    background: rgba(0, 0, 0, 0.1);
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

.category-item.active .product-count {
    background: rgba(255, 255, 255, 0.2);
}

/* Filters Card */
.filters-card {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 16px;
}

.filter-title {
    font-size: 14px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 12px;
}

.quick-links {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.quick-link {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    border-radius: 6px;
    color: #555;
    text-decoration: none;
    font-size: 13px;
    transition: all 0.3s ease;
}

.quick-link:hover {
    background: white;
    color: #2196f3;
}

.quick-link i {
    font-size: 14px;
}

/* Products Header */
.products-header {
    background: white;
    padding: 20px 24px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.products-title {
    font-size: 28px;
    font-weight: 800;
    color: #1a1a1a;
}

.sort-options .form-select {
    min-width: 180px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 14px;
}

/* Responsive */
@media (max-width: 991px) {
    .category-sidebar {
        position: static;
    }
    
    .products-title {
        font-size: 24px;
    }
}

@media (max-width: 768px) {
    .category-sidebar {
        padding: 16px;
    }
    
    .category-item {
        padding: 10px 12px;
        font-size: 13px;
    }
    
    .products-header {
        padding: 16px;
    }
}
</style>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>
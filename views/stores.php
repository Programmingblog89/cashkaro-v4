<?php ob_start(); ?>

<section class="stores-page py-5">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header mb-4">
            <h1 class="fw-bold">All Stores</h1>
            <p class="text-muted">Browse cashback stores and save on every purchase</p>
        </div>

        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Filter by Category</h5>
                        
                        <div class="list-group list-group-flush">
                            <a href="/stores" class="list-group-item list-group-item-action <?php echo !$selectedCategory ? 'active' : ''; ?>">
                                All Categories
                            </a>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $category): ?>
                                <a href="/stores?category=<?php echo $category['id']; ?>" 
                                   class="list-group-item list-group-item-action <?php echo $selectedCategory == $category['id'] ? 'active' : ''; ?>">
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </a>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Featured Categories -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Popular Categories</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-primary">Electronics</span>
                            <span class="badge bg-success">Fashion</span>
                            <span class="badge bg-warning text-dark">Beauty</span>
                            <span class="badge bg-info">Travel</span>
                            <span class="badge bg-danger">Food</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stores Grid -->
            <div class="col-md-9">
                <!-- Search Results Info -->
                <?php if ($searchKeyword): ?>
                <div class="alert alert-info mb-4">
                    <i class="fas fa-search"></i> Showing results for: <strong><?php echo htmlspecialchars($searchKeyword); ?></strong>
                </div>
                <?php endif; ?>

                <?php if (!empty($stores)): ?>
                <div class="row g-4">
                    <?php foreach ($stores as $store): ?>
                    <div class="col-md-4">
                        <div class="card store-card h-100 border-0 shadow-sm">
                            <div class="card-body text-center">
                                <?php if ($store['sale_label']): ?>
                                <div class="position-absolute top-0 start-0 m-2">
                                    <span class="badge bg-danger"><?php echo htmlspecialchars($store['sale_label']); ?></span>
                                </div>
                                <?php endif; ?>

                                <?php if ($store['is_featured']): ?>
                                <div class="position-absolute top-0 end-0 m-2">
                                    <span class="badge bg-warning text-dark">Featured</span>
                                </div>
                                <?php endif; ?>

                                <div class="store-logo mb-3 mt-3">
                                    <?php if ($store['logo']): ?>
                                        <img src="/public/uploads/stores/<?php echo $store['logo']; ?>" 
                                             alt="<?php echo htmlspecialchars($store['name']); ?>"
                                             class="img-fluid" style="max-height: 80px;">
                                    <?php else: ?>
                                        <h5 class="mb-0"><?php echo htmlspecialchars($store['name']); ?></h5>
                                    <?php endif; ?>
                                </div>

                                <h6 class="card-title mb-3"><?php echo htmlspecialchars($store['name']); ?></h6>

                                <div class="cashback-badge mb-3">
                                    <span class="badge bg-primary fs-6"><?php echo htmlspecialchars($store['cashback_text']); ?></span>
                                </div>

                                <?php if ($store['description']): ?>
                                <p class="text-muted small mb-3">
                                    <?php echo htmlspecialchars(substr($store['description'], 0, 100)); ?>...
                                </p>
                                <?php endif; ?>

                                <div class="d-grid gap-2">
                                    <a href="/store/<?php echo $store['slug']; ?>" class="btn btn-outline-primary">
                                        View Offers
                                    </a>
                                    <a href="/redirect?type=store&id=<?php echo $store['id']; ?>" class="btn btn-primary">
                                        Shop Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> No stores found. Please try different filters.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php 
$content = ob_get_clean();
include __DIR__ . '/layouts/app.php';
?>
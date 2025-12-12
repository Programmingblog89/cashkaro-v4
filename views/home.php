<?php ob_start(); ?>

<!-- Top Banner Stores Carousel -->
<section class="banner-stores py-4 bg-light">
    <div class="container-fluid">
        <div class="scroll-wrapper">
            <button class="scroll-btn scroll-left"><i class="fas fa-chevron-left"></i></button>
            <div class="scroll-container">
                <div class="scroll-content">
                    <?php if (!empty($topStores)): ?>
                        <?php foreach (array_slice($topStores, 0, 12) as $topstore): ?>
                            <div class="scroll-item">
                                <a href="<?= BASE_URL ?>/store/<?php echo $topstore['slug']; ?>" class="text-decoration-none">
                                    <div class="card promo-card">
                                        <div class="card-content">
                                            <img src="<?= BASE_URL ?>/public/uploads/stores/<?php echo $topstore['card_image']; ?>" alt="<?php echo $topstore['name']; ?>" class="img-fluid img-background">
                                        </div>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <button class="scroll-btn scroll-right"><i class="fas fa-chevron-right"></i></button>
        </div>
    </div>
</section>

<?php if (!empty($flashDeals)): ?>
<section class="banner-stores-flashdeals">
    <div class="container-fluid">
        <div class="container">
                <h2 class="fw-bold text-center">
                    <i class="fas fa-bolt text-warning"></i> Flash Deals
                </h2>
        </div>
        <div class="scroll-wrapper">
            <button class="scroll-btn scroll-left-flashdeals"><i class="fas fa-chevron-left"></i></button>
            <div class="scroll-container-flashdeals">
                <div class="scroll-content-flashdeals">
                   
                    <?php foreach ($flashDeals as $deal): ?>
                        <div class="scroll-item">
                            <a href="<?= BASE_URL ?>/offer/<?= $deal['id'] ?>" class="text-decoration-none">
                                <div class="card promo-card">
                                    <div class="card-content card-deals-content">
                                        <img src="<?= BASE_URL ?>/public/uploads/offers/<?php echo $deal['offer_image']; ?>" alt="<?php echo $topstore['name']; ?>" class="img-fluid img-background">
                                        <a href="<?= BASE_URL ?>/offer/<?= $deal['id'] ?>" class="btn btn-deals">
                                        Grab Deal</a>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                    
                </div>
            </div>
            <button class="scroll-btn scroll-right-flashdeals"><i class="fas fa-chevron-right"></i></button>
        </div>
        <div class="text-center mt-4">
            <a href="<?= BASE_URL ?>/offers?type=flash" class="btn btn-outline-border">View All</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Top Categories -->
<section class="top-categories py-5 bg-light">
    <div class="container-fluid">
        <h2 class="text-center fw-bold mb-5">Top Categories</h2>
        
        <div class="category-scroll-wrapper">
            <button class="category-scroll-btn category-scroll-left"><i class="fas fa-chevron-left"></i></button>
            <div class="category-scroll-container">
                <div class="category-scroll-content">
                    <?php if (!empty($categories)): ?>
                        <?php $displayCategories = array_slice($categories, 0, 8); ?>
                        <?php foreach ($displayCategories as $category): ?>
                        <div class="category-scroll-item">
                            <a href="<?= BASE_URL ?>/products/category/<?php echo $category['slug']; ?>" class="text-decoration-none">
                                <div class="category-card text-center rounded h-100">
                                    <div class="category-icon mb-3">
                                        <?php if ($category['image']): ?>
                                            <img src="<?= BASE_URL ?>/public/uploads/categories/<?php echo $category['image']; ?>" class="img-fluid" alt="">
                                        <?php else: ?>
                                            
                                        <?php endif; ?>
                                    </div>
                                    <h6 class="category-name mb-0"><?php echo htmlspecialchars($category['name']); ?></h6>
                                </div>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <button class="category-scroll-btn category-scroll-right"><i class="fas fa-chevron-right"></i></button>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?= BASE_URL ?>/categories" class="btn btn-outline-border">View All Categories</a>
        </div>
    </div>
</section>

<!-- Most Popular Brands -->
<section class="popular-brands py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Most Popular Brands</h2>
            <a href="<?= BASE_URL ?>/stores" class="btn btn-outline-primary">View All</a>
        </div>
        
        <div class="row g-4">
            <?php if (!empty($popularStores)): ?>
                <?php foreach (array_slice($popularStores, 0, 12) as $store): ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="<?= BASE_URL ?>/store/<?php echo $store['slug']; ?>" class="text-decoration-none">
                        <div class="brand-card text-center p-3 bg-white rounded shadow-sm h-100">
                            <?php if ($store['sale_label']): ?>
                            <div class="sale-badge mb-2">
                                <span class="badge bg-danger"><?php echo htmlspecialchars($store['sale_label']); ?></span>
                            </div>
                            <?php endif; ?>
                            
                            <div class="brand-logo mb-3">
                                <?php if ($store['logo']): ?>
                                    <img src="<?= BASE_URL ?>/public/uploads/stores/<?php echo $store['logo']; ?>" 
                                         alt="<?php echo htmlspecialchars($store['name']); ?>"
                                         class="img-fluid" style="max-height: 50px;">
                                <?php else: ?>
                                    <h6 class="mb-0"><?php echo htmlspecialchars($store['name']); ?></h6>
                                <?php endif; ?>
                            </div>
                            
                            <div class="cashback-info">
                                <span class="badge bg-primary"><?php echo htmlspecialchars($store['cashback_text']); ?></span>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Products Listing -->

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="hero-title">Get Cashback on Every Purchase</h1>
                <p class="hero-subtitle">Shop from your favorite stores and earn cashback on every purchase. Save more with exclusive deals and coupons!</p>
                <a href="<?= BASE_URL ?>/products" class="btn btn-primary btn-lg">Browse Products</a>
            </div>
            <div class="col-lg-6">
                <img src="<?= BASE_URL ?>/public/assets/images/hero-image.png" alt="Cashback Shopping" class="img-fluid">
            </div>
        </div>
    </div>
</section>

<!-- Featured Stores -->
<?php if (!empty($featuredStores)): ?>
<section class="featured-stores-section py-5 bg-light">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Featured Stores</h2>
            <a href="<?= BASE_URL ?>/stores" class="view-all-link">View All <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
        
        <div class="stores-carousel">
            <div class="row g-4">
                <?php foreach (array_slice($featuredStores, 0, 8) as $store): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <a href="<?= BASE_URL ?>/store/<?= $store['slug'] ?>" class="store-card-link">
                        <div class="store-card">
                            <?php if ($store['logo']): ?>
                            <img src="<?= BASE_URL ?>/public/uploads/stores/<?= $store['logo'] ?>" 
                                    alt="<?= htmlspecialchars($store['name']) ?>" 
                                    class="store-logo">
                            <?php endif; ?>
                            <?php if ($store['cashback_text']): ?>
                            <p class="cashback-text"><?= htmlspecialchars($store['cashback_text']) ?></p>
                            <?php endif; ?>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>


<!-- Featured Products -->
<?php if (!empty($featuredProducts)): ?>
<section class="featured-products-section py-5">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Featured Products</h2>
            <a href="<?= BASE_URL ?>/products/featured" class="view-all-link">View All <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
        
        <div class="products-grid">
            <?php foreach ($featuredProducts as $product): ?>
                <?php include __DIR__ . '/components/product-card.php'; renderProductCard($product); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Trending Products -->
<?php if (!empty($trendingProducts)): ?>
<section class="trending-products-section py-5 bg-light">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Trending Products</h2>
            <a href="<?= BASE_URL ?>/products/trending" class="view-all-link">View All <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
        
        <div class="products-grid">
            <?php foreach ($trendingProducts as $product): ?>
                <?php include __DIR__ . '/components/product-card.php'; renderProductCard($product); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Bestseller Products -->
<?php if (!empty($bestsellerProducts)): ?>
<section class="bestseller-products-section py-5">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Bestseller Products</h2>
            <a href="<?= BASE_URL ?>/products/bestsellers" class="view-all-link">View All <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
        
        <div class="products-grid">
            <?php foreach ($bestsellerProducts as $product): ?>
                <?php include __DIR__ . '/components/product-card.php'; renderProductCard($product); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- How It Works Section -->
<section class="how-it-works py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">How It Works</h2>
        
        <div class="row g-4">
            <div class="col-md-3">
                <div class="text-center">
                    <div class="step-icon mb-3">
                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-search fa-2x"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold">1. Find Store</h5>
                    <p class="text-muted">Browse and select your favorite store</p>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="text-center">
                    <div class="step-icon mb-3">
                        <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-shopping-cart fa-2x"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold">2. Shop Online</h5>
                    <p class="text-muted">Click and shop on the store website</p>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="text-center">
                    <div class="step-icon mb-3">
                        <div class="rounded-circle bg-warning text-white d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold">3. Get Confirmed</h5>
                    <p class="text-muted">Your cashback gets confirmed within 45 days</p>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="text-center">
                    <div class="step-icon mb-3">
                        <div class="rounded-circle bg-danger text-white d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-wallet fa-2x"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold">4. Withdraw Cash</h5>
                    <p class="text-muted">Transfer your earnings to your bank</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center text-white">
                <h3 class="fw-bold mb-3">Get Best Deals in Your Inbox</h3>
                <p class="mb-4">Subscribe to our newsletter and never miss amazing offers</p>
                
                <form class="row g-2 justify-content-center">
                    <div class="col-md-6">
                        <input type="email" class="form-control form-control-lg" placeholder="Enter your email">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-light btn-lg">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
function copyCoupon(button, code) {
    navigator.clipboard.writeText(code);
    const originalHTML = button.innerHTML;
    button.innerHTML = '<i class="fas fa-check"></i> Copied!';
    button.classList.remove('btn-outline-primary');
    button.classList.add('btn-success');
    
    setTimeout(() => {
        button.innerHTML = originalHTML;
        button.classList.remove('btn-success');
        button.classList.add('btn-outline-primary');
    }, 2000);
}
</script>

<?php 
$content = ob_get_clean();
include __DIR__ . '/layouts/app.php';
?>
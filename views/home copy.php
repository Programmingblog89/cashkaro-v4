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

<!-- Flash Deals Section -->
<?php if (!empty($flashDeals)): ?>
<section class="flash-deals py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">
                <i class="fas fa-bolt text-warning"></i> Flash Deals
            </h2>
            <a href="<?= BASE_URL ?>/offers" class="btn btn-outline-primary">View All</a>
        </div>
        
        <div class="row g-4">
            <?php foreach ($flashDeals as $deal): ?>
            <div class="col-md-3">
                <div class="card offer-card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge bg-danger">Limited Stock</span>
                            <?php if ($deal['end_date']): ?>
                            <small class="text-muted">
                                <i class="far fa-clock"></i> 
                                <?php echo date('M d, h:i A', strtotime($deal['end_date'])); ?>
                            </small>
                            <?php endif; ?>
                        </div>
                        
                        <h6 class="card-title"><?php echo htmlspecialchars($deal['title']); ?></h6>
                        
                        <div class="store-info mb-3">
                            <small class="text-muted"><?php echo htmlspecialchars($deal['store_name']); ?></small>
                        </div>
                        
                        <?php if ($deal['discount_text']): ?>
                        <div class="discount-badge mb-3">
                            <span class="badge bg-success"><?php echo htmlspecialchars($deal['discount_text']); ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <a href="<?= BASE_URL ?>/redirect?type=offer&id=<?php echo $deal['id']; ?>" class="btn btn-primary w-100">
                            Grab Deal
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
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
                            <a href="<?= BASE_URL ?>/category/<?php echo $category['slug']; ?>" class="text-decoration-none">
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

<!-- Featured Offers -->
<?php if (!empty($topOffers)): ?>
<section class="featured-offers py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Top Offers & Coupons</h2>
            <a href="<?= BASE_URL ?>/offers" class="btn btn-outline-primary">View All Offers</a>
        </div>
        
        <div class="row g-4">
            <?php foreach (array_slice($topOffers, 0, 8) as $offer): ?>
            <div class="col-md-6 col-lg-3">
                <div class="card offer-card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-primary"><?php echo ucfirst($offer['offer_type']); ?></span>
                            <?php if ($offer['is_exclusive']): ?>
                            <span class="badge bg-warning text-dark">Exclusive</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="store-logo mb-3">
                            <small class="text-muted"><?php echo htmlspecialchars($offer['store_name']); ?></small>
                        </div>
                        
                        <h6 class="card-title mb-3"><?php echo htmlspecialchars($offer['title']); ?></h6>
                        
                        <?php if ($offer['coupon_code']): ?>
                        <div class="coupon-code mb-3">
                            <div class="input-group">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($offer['coupon_code']); ?>" readonly>
                                <button class="btn btn-outline-primary copy-btn" type="button" onclick="copyCoupon(this, '<?php echo htmlspecialchars($offer['coupon_code']); ?>')">
                                    <i class="fas fa-copy"></i> Copy
                                </button>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($offer['discount_text']): ?>
                        <p class="text-success fw-bold mb-3">
                            <i class="fas fa-tag"></i> <?php echo htmlspecialchars($offer['discount_text']); ?>
                        </p>
                        <?php endif; ?>
                        
                        <a href="<?= BASE_URL ?>/redirect?type=offer&id=<?php echo $offer['id']; ?>" class="btn btn-primary w-100">
                            Get Deal
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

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

<!-- Amazon & Flipkart Top Deals -->
<section class="marketplace-deals py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-4">Amazon - Top Deals</h2>
        
        <div class="row g-3 mb-5">
            <div class="col-md-3">
                <div class="card deal-card border-0 rounded-4" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
                    <div class="card-body text-center">
                        <img src="/public/images/beauty-icon.png" alt="Beauty" class="mb-3" style="height: 80px;" onerror="this.style.display='none'">
                        <h6 class="fw-bold">Beauty Products</h6>
                        <p class="mb-2">Min. 50% Off</p>
                        <span class="badge bg-primary">Flat 2.5% Rewards</span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card deal-card border-0 rounded-4" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);">
                    <div class="card-body text-center">
                        <img src="/public/images/jewellery-icon.png" alt="Jewellery" class="mb-3" style="height: 80px;" onerror="this.style.display='none'">
                        <h6 class="fw-bold">Jewellery</h6>
                        <p class="mb-2">Up to 70% Off</p>
                        <span class="badge bg-primary">Flat 2.5% Rewards</span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card deal-card border-0 rounded-4" style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);">
                    <div class="card-body text-center">
                        <img src="/public/images/home-icon.png" alt="Home" class="mb-3" style="height: 80px;" onerror="this.style.display='none'">
                        <h6 class="fw-bold">Home Improvements</h6>
                        <p class="mb-2">Up to 60% Off</p>
                        <span class="badge bg-primary">Flat 2.5% Rewards</span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card deal-card border-0 rounded-4" style="background: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%);">
                    <div class="card-body text-center">
                        <img src="/public/images/watches-icon.png" alt="Watches" class="mb-3" style="height: 80px;" onerror="this.style.display='none'">
                        <h6 class="fw-bold">Watches</h6>
                        <p class="mb-2">Min. 35% Off</p>
                        <span class="badge bg-primary">Flat 2.5% Rewards</span>
                    </div>
                </div>
            </div>
        </div>
        
        <h2 class="text-center fw-bold mb-4">Flipkart - Top Deals</h2>
        
        <div class="row g-3">
            <div class="col-md-3">
                <div class="card deal-card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-mobile-alt fa-3x text-primary mb-3"></i>
                        <h6 class="fw-bold">Mobiles & Tablets</h6>
                        <p class="mb-2">Up to 80% Off</p>
                        <span class="badge bg-warning text-dark">Upto 7% Cashback</span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card deal-card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-tv fa-3x text-primary mb-3"></i>
                        <h6 class="fw-bold">Electronics</h6>
                        <p class="mb-2">Up to 80% Off</p>
                        <span class="badge bg-warning text-dark">Upto 7% Cashback</span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card deal-card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-tshirt fa-3x text-primary mb-3"></i>
                        <h6 class="fw-bold">Fashion</h6>
                        <p class="mb-2">Up to 80% Off</p>
                        <span class="badge bg-warning text-dark">Upto 7% Cashback</span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card deal-card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-home fa-3x text-primary mb-3"></i>
                        <h6 class="fw-bold">Home & Kitchen</h6>
                        <p class="mb-2">Up to 80% Off</p>
                        <span class="badge bg-warning text-dark">Upto 7% Cashback</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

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
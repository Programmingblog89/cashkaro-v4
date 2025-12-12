<?php ob_start(); ?>

<div class="product-detail-page">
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
            <!-- Product Images -->
            <div class="col-lg-5 mb-4">
                <div class="product-images-section">
                    <?php if ($product['discount_percentage'] > 0): ?>
                    <div class="discount-badge-large"><?= number_format($product['discount_percentage'], 0) ?>% OFF</div>
                    <?php endif; ?>
                    
                    <!-- Main Image -->
                    <div class="main-product-image">
                        <img src="<?= BASE_URL ?>/public/uploads/products/<?= $product['main_image'] ?? 'placeholder.jpg' ?>" 
                             alt="<?= htmlspecialchars($product['name']) ?>" 
                             id="mainProductImage">
                    </div>

                    <!-- Thumbnail Images -->
                    <?php if (!empty($productImages)): ?>
                    <div class="product-thumbnails">
                        <img src="<?= BASE_URL ?>/public/uploads/products/<?= $product['main_image'] ?>" 
                             alt="Main" 
                             class="thumbnail active"
                             onclick="changeMainImage(this)">
                        <?php foreach ($productImages as $image): ?>
                        <img src="<?= BASE_URL ?>/public/uploads/products/<?= $image['image_url'] ?>" 
                             alt="Product Image" 
                             class="thumbnail"
                             onclick="changeMainImage(this)">
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-lg-7">
                <div class="product-detail-info">
                    <h1 class="product-title"><?= htmlspecialchars($product['name']) ?></h1>

                    <?php if ($product['brand']): ?>
                    <div class="product-brand-detail mb-3">
                        <strong>Brand:</strong> <?= htmlspecialchars($product['brand']) ?>
                    </div>
                    <?php endif; ?>

                    <?php if ($product['rating'] > 0): ?>
                    <div class="product-rating mb-3">
                        <div class="stars">
                            <?php 
                            $fullStars = floor($product['rating']);
                            $halfStar = ($product['rating'] - $fullStars) >= 0.5;
                            for ($i = 0; $i < $fullStars; $i++): ?>
                                <i class="fas fa-star text-warning"></i>
                            <?php endfor; ?>
                            <?php if ($halfStar): ?>
                                <i class="fas fa-star-half-alt text-warning"></i>
                            <?php endif; ?>
                            <?php for ($i = 0; $i < (5 - $fullStars - ($halfStar ? 1 : 0)); $i++): ?>
                                <i class="far fa-star text-warning"></i>
                            <?php endfor; ?>
                        </div>
                        <span class="rating-value"><?= $product['rating'] ?></span>
                        <span class="reviews-count">(<?= $product['reviews_count'] ?> reviews)</span>
                    </div>
                    <?php endif; ?>

                    <?php if ($product['short_description']): ?>
                    <div class="short-description mb-4">
                        <?= nl2br(htmlspecialchars($product['short_description'])) ?>
                    </div>
                    <?php endif; ?>

                    <!-- Stores Section -->
                    <h5 class="section-title">Choose the best price and retailer</h5>
                    
                    <div class="stores-list">
                        <?php foreach ($productStores as $store): ?>
                        <div class="store-card">
                            <div class="store-header">
                                <div class="store-logo">
                                    <?php if ($store['logo']): ?>
                                    <img src="<?= BASE_URL ?>/public/uploads/stores/<?= $store['logo'] ?>" 
                                         alt="<?= htmlspecialchars($store['name']) ?>">
                                    <?php else: ?>
                                    <div class="store-name-text"><?= htmlspecialchars($store['name']) ?></div>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if ($store['is_primary']): ?>
                                <span class="badge bg-primary">Recommended</span>
                                <?php endif; ?>
                            </div>

                            <div class="store-pricing">
                                <div class="price-row">
                                    <span class="label">Seller Price</span>
                                    <span class="price">
                                        <?php if ($store['store_original_price'] > $store['store_price']): ?>
                                        <del class="original-price">₹<?= number_format($store['store_original_price'], 2) ?></del>
                                        <?php endif; ?>
                                        <strong class="current-price">₹<?= number_format($store['store_price'], 2) ?></strong>
                                    </span>
                                </div>

                                <?php if ($store['store_cashback'] > 0): ?>
                                <div class="cashback-row">
                                    <span class="label">CashKaro Cashback</span>
                                    <span class="cashback-amount">₹<?= number_format($store['store_cashback'], 2) ?></span>
                                </div>
                                <?php elseif ($store['store_cashback_percentage'] > 0): ?>
                                <div class="cashback-row">
                                    <span class="label">CashKaro Cashback</span>
                                    <span class="cashback-amount"><?= $store['store_cashback_percentage'] ?>%</span>
                                </div>
                                <?php endif; ?>

                                <div class="best-price-row">
                                    <span class="label">Best Price</span>
                                    <span class="best-price">₹<?= number_format($store['store_price'] - $store['store_cashback'], 2) ?></span>
                                </div>
                            </div>

                            <?php if ($store['store_coupon_code']): ?>
                            <div class="coupon-code-section">
                                <span class="coupon-label">Coupon Code:</span>
                                <code class="coupon-code"><?= htmlspecialchars($store['store_coupon_code']) ?></code>
                                <button class="btn-copy-coupon" onclick="copyCouponCode('<?= htmlspecialchars($store['store_coupon_code']) ?>')">
                                    <i class="fas fa-copy"></i> Copy
                                </button>
                            </div>
                            <?php endif; ?>

                            <a href="<?= $store['store_url'] ?>" 
                               target="_blank" 
                               class="btn btn-grab-deal"
                               onclick="trackProductClick(<?= $product['id'] ?>)">
                                Grab Deal <i class="fas fa-external-link-alt ms-2"></i>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Details Tabs -->
        <div class="product-tabs mt-5">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#description" type="button">
                        Description
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#specifications" type="button">
                        Specifications
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#key-features" type="button">
                        Key Features
                    </button>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="description">
                    <div class="tab-content-inner">
                        <?php if ($product['description']): ?>
                            <?= $product['description'] ?>
                        <?php else: ?>
                            <p class="text-muted">No description available.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="tab-pane fade" id="specifications">
                    <div class="tab-content-inner">
                        <h6>Technical Details</h6>
                        <?php if ($product['specifications']): ?>
                            <?= $product['specifications'] ?>
                        <?php else: ?>
                            <p class="text-muted">No specifications available.</p>
                        <?php endif; ?>
                        
                        <?php if ($product['manufacturer'] || $product['asin'] || $product['model_number']): ?>
                        <table class="table table-striped mt-3">
                            <tbody>
                                <?php if ($product['manufacturer']): ?>
                                <tr>
                                    <td><strong>Manufacturer</strong></td>
                                    <td><?= htmlspecialchars($product['manufacturer']) ?></td>
                                </tr>
                                <?php endif; ?>
                                
                                <?php if ($product['model_number']): ?>
                                <tr>
                                    <td><strong>Item model number</strong></td>
                                    <td><?= htmlspecialchars($product['model_number']) ?></td>
                                </tr>
                                <?php endif; ?>
                                
                                <?php if ($product['asin']): ?>
                                <tr>
                                    <td><strong>ASIN</strong></td>
                                    <td><?= htmlspecialchars($product['asin']) ?></td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="tab-pane fade" id="key-features">
                    <div class="tab-content-inner">
                        <h6>Key Features</h6>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Seller:</strong> <?= htmlspecialchars($productStores[0]['name'] ?? 'Multiple Sellers') ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Brand:</strong> <?= htmlspecialchars($product['brand'] ?? 'N/A') ?></p>
                            </div>
                        </div>

                        <!-- Refer & Earn Banner -->
                        <div class="refer-earn-banner mt-4">
                            <img src="<?= BASE_URL ?>/public/assets/images/refer-earn.png" 
                                 alt="Refer & Earn" 
                                 class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Similar Products -->
        <?php if (!empty($similarProducts)): ?>
        <div class="similar-products-section mt-5">
            <h3 class="section-title">Products Similar To <?= htmlspecialchars($product['name']) ?></h3>
            
            <div class="products-grid">
                <?php foreach ($similarProducts as $similar): ?>
                    <?php include __DIR__ . '/../components/product-card.php'; renderProductCard($similar); ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function changeMainImage(thumbnail) {
    // Update main image
    document.getElementById('mainProductImage').src = thumbnail.src;
    
    // Update active thumbnail
    document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
    thumbnail.classList.add('active');
}

function copyCouponCode(code) {
    navigator.clipboard.writeText(code).then(() => {
        alert('Coupon code copied: ' + code);
    });
}

function trackProductClick(productId) {
    // Track click via AJAX
    fetch('<?= BASE_URL ?>/api/track-click', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({product_id: productId})
    });
}
</script>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>
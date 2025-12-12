<?php ob_start(); ?>

<section class="store-detail-page">
    <div class="container py-4">
        <!-- Store Header -->
        <div class="store-header-card mb-4">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center mb-3">
                        <?php if ($store['logo']): ?>
                        <img src="<?= BASE_URL ?>/public/uploads/stores/<?= $store['logo'] ?>" 
                             alt="<?= htmlspecialchars($store['name']) ?>" 
                             class="store-logo-header">
                        <?php endif; ?>
                        <div class="ms-3">
                            <h1 class="store-name"><?= htmlspecialchars($store['name']) ?></h1>
                            <?php if ($store['cashback_text']): ?>
                            <div class="cashback-highlight">
                                <i class="fas fa-gift"></i> <?= htmlspecialchars($store['cashback_text']) ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if ($store['description']): ?>
                    <p class="store-description"><?= htmlspecialchars($store['description']) ?></p>
                    <?php endif; ?>
                    
                    <div class="store-badges">
                        <?php if ($store['sale_label']): ?>
                        <span class="badge badge-sale"><?= htmlspecialchars($store['sale_label']) ?></span>
                        <?php endif; ?>
                        <?php if ($store['is_featured']): ?>
                        <span class="badge badge-featured">Featured Store</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="col-lg-4 text-lg-end">
                    <a href="<?= BASE_URL ?>/redirect?type=store&id=<?= $store['id'] ?>" 
                       target="_blank"
                       class="btn btn-shop-now">
                        <i class="fas fa-shopping-cart me-2"></i>Shop Now
                    </a>
                    <small class="d-block mt-2 text-muted">Get up to <?= $store['cashback_percentage'] ?>% Cashback</small>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Active Offers -->
                <?php if (!empty($offers)): ?>
                <div class="offers-section mb-4">
                    <div class="section-header">
                        <h4><i class="fas fa-tags text-primary me-2"></i>Active Offers</h4>
                        <span class="offers-count"><?= count($offers) ?> Offers</span>
                    </div>
                    
                    <div class="offers-list">
                        <?php foreach ($offers as $offer): ?>
                        <div class="offer-list-item">
                            <div class="offer-list-content">
                                <div class="offer-list-header">
                                    <h5 class="offer-list-title"><?= htmlspecialchars($offer['title']) ?></h5>
                                    
                                    <div class="offer-badges">
                                        <?php if ($offer['is_featured']): ?>
                                        <span class="badge badge-featured">Featured</span>
                                        <?php endif; ?>
                                        
                                        <?php if ($offer['is_exclusive']): ?>
                                        <span class="badge badge-exclusive">Exclusive</span>
                                        <?php endif; ?>
                                        
                                        <?php if ($offer['offer_type'] === 'flash'): ?>
                                        <span class="badge badge-flash">
                                            <i class="fas fa-bolt"></i> Flash
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <?php if ($offer['description']): ?>
                                <div class="offer-list-description">
                                    <?= strip_tags(substr($offer['description'], 0, 150)) ?>
                                    <?= strlen($offer['description']) > 150 ? '...' : '' ?>
                                </div>
                                <?php endif; ?>
                                
                                <div class="offer-list-details">
                                    <?php if ($offer['discount_text']): ?>
                                    <div class="offer-discount">
                                        <i class="fas fa-percent text-success"></i>
                                        <strong><?= htmlspecialchars($offer['discount_text']) ?></strong>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($offer['cashback_amount'] > 0): ?>
                                    <div class="offer-cashback">
                                        <i class="fas fa-gift text-warning"></i>
                                        ₹<?= number_format($offer['cashback_amount'], 0) ?> Cashback
                                    </div>
                                    <?php elseif ($offer['cashback_percentage'] > 0): ?>
                                    <div class="offer-cashback">
                                        <i class="fas fa-gift text-warning"></i>
                                        <?= $offer['cashback_percentage'] ?>% Cashback
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($offer['end_date']): ?>
                                    <div class="offer-expiry">
                                        <i class="far fa-clock text-danger"></i>
                                        Expires: <?= date('M d, Y', strtotime($offer['end_date'])) ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if ($offer['coupon_code']): ?>
                                <div class="offer-coupon-inline">
                                    <div class="coupon-code-display">
                                        <code><?= htmlspecialchars($offer['coupon_code']) ?></code>
                                        <button class="btn-copy-inline" 
                                                onclick="copyCoupon(this, '<?= htmlspecialchars($offer['coupon_code']) ?>')">
                                            <i class="far fa-copy"></i> Copy
                                        </button>
                                    </div>
                                </div>
                                <?php endif; ?>
                                
                                <?php if ($offer['terms_conditions']): ?>
                                <div class="offer-terms">
                                    <small><i class="fas fa-info-circle"></i> <?= strip_tags(substr($offer['terms_conditions'], 0, 100)) ?></small>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="offer-list-actions">
                                <a href="<?= BASE_URL ?>/offer/<?= $offer['id'] ?>" 
                                   class="btn btn-view-details">
                                    View Details
                                </a>
                                <a href="<?= BASE_URL ?>/redirect?type=offer&id=<?= $offer['id'] ?>" 
                                   target="_blank"
                                   class="btn btn-get-offer">
                                    Get Offer <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Coupon Codes -->
                <?php if (!empty($coupons)): ?>
                <div class="coupons-section mb-4">
                    <div class="section-header">
                        <h4><i class="fas fa-ticket-alt text-warning me-2"></i>Coupon Codes</h4>
                        <span class="offers-count"><?= count($coupons) ?> Coupons</span>
                    </div>
                    
                    <div class="coupons-grid">
                        <?php foreach ($coupons as $coupon): ?>
                        <div class="coupon-card-item">
                            <div class="coupon-card-header">
                                <h6><?= htmlspecialchars($coupon['title']) ?></h6>
                            </div>
                            
                            <?php if ($coupon['discount_text']): ?>
                            <div class="coupon-discount-badge">
                                <?= htmlspecialchars($coupon['discount_text']) ?>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($coupon['coupon_code']): ?>
                            <div class="coupon-code-box">
                                <div class="coupon-code-text">
                                    <?= htmlspecialchars($coupon['coupon_code']) ?>
                                </div>
                            </div>
                            
                            <div class="coupon-actions">
                                <button class="btn btn-copy-coupon" 
                                        onclick="copyCoupon(this, '<?= htmlspecialchars($coupon['coupon_code']) ?>')">
                                    <i class="far fa-copy me-1"></i>Copy Code
                                </button>
                                <a href="<?= BASE_URL ?>/redirect?type=offer&id=<?= $coupon['id'] ?>" 
                                   target="_blank"
                                   class="btn btn-use-coupon">
                                    Use Code
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- How to Get Cashback -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="fw-bold mb-0">
                            <i class="fas fa-question-circle text-info"></i> How to Get Cashback from <?php echo htmlspecialchars($store['name']); ?>?
                        </h5>
                    </div>
                    <div class="card-body">
                        <ol class="mb-0">
                            <li class="mb-2">Click on "Shop Now" button above to visit <?php echo htmlspecialchars($store['name']); ?></li>
                            <li class="mb-2">Shop normally on their website and complete your purchase</li>
                            <li class="mb-2">Your cashback will be tracked automatically</li>
                            <li class="mb-2">Cashback gets confirmed in 45-90 days</li>
                            <li class="mb-0">Withdraw your earnings to bank account anytime</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Quick Stats -->
                <div class="store-info-sidebar mb-4">
                    <h5>Quick Info</h5>
                    
                    <div class="info-item">
                        <span class="info-label">Cashback Rate:</span>
                        <span class="info-value"><?= $store['cashback_percentage'] ?>%</span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Active Offers:</span>
                        <span class="info-value"><?= count($offers) ?></span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Status:</span>
                        <span class="badge bg-success"><?= ucfirst($store['status']) ?></span>
                    </div>
                    
                    <?php if ($store['website_url']): ?>
                    <div class="info-item">
                        <i class="fas fa-globe"></i>
                        <a href="<?= htmlspecialchars($store['website_url']) ?>" target="_blank">
                            Visit Website
                        </a>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Important Notes -->
                <div class="important-notes mb-4">
                    <h5><i class="fas fa-exclamation-triangle text-warning me-2"></i>Important Note</h5>
                    <ul>
                        <li>Use ad blockers? Disable them to track cashback</li>
                        <li>Complete purchase in same session</li>
                        <li>Don't use external coupon codes</li>
                        <li>Cashback confirmation: 45-90 days</li>
                    </ul>
                </div>

                <!-- Products from this store -->
                <?php if (!empty($products)): ?>
                <div class="related-products-sidebar">
                    <h5>Featured Products</h5>
                    <div class="products-sidebar-list">
                        <?php foreach (array_slice($products, 0, 5) as $product): ?>
                        <a href="<?= BASE_URL ?>/product/<?= $product['slug'] ?? $product['id'] ?>" 
                           class="product-sidebar-item">
                            <?php if (!empty($product['image'])): ?>
                            <img src="<?= BASE_URL ?>/public/uploads/products/<?= $product['image'] ?>" 
                                 alt="<?= htmlspecialchars($product['name']) ?>">
                            <?php endif; ?>
                            <div class="product-sidebar-info">
                                <h6><?= htmlspecialchars($product['name']) ?></h6>
                                <?php if (isset($product['price'])): ?>
                                <span class="price">₹<?= number_format($product['price'], 0) ?></span>
                                <?php endif; ?>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
function copyCoupon(button, code) {
    // Create temporary input
    const textarea = document.createElement('textarea');
    textarea.value = code;
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();
    
    try {
        document.execCommand('copy');
        
        // Update button
        const originalHTML = button.innerHTML;
        button.innerHTML = '<i class="fas fa-check me-1"></i>Copied!';
        button.classList.add('copied');
        
        // Show notification
        showCopyNotification('Coupon copied: ' + code);
        
        // Reset button after 2 seconds
        setTimeout(() => {
            button.innerHTML = originalHTML;
            button.classList.remove('copied');
        }, 2000);
    } catch (err) {
        alert('Failed to copy. Code: ' + code);
    }
    
    document.body.removeChild(textarea);
}

function showCopyNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'copy-notification show';
    notification.innerHTML = '<i class="fas fa-check-circle me-2"></i>' + message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}
</script>

<style>
.store-detail-page {
    background: #f8f9fa;
    min-height: 100vh;
    padding-bottom: 40px;
}

/* Store Header */
.store-header-card {
    background: white;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.store-logo-header {
    max-height: 80px;
    max-width: 150px;
    object-fit: contain;
    background: white;
    padding: 8px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.store-name {
    font-size: 32px;
    font-weight: 800;
    color: #1a1a1a;
    margin-bottom: 8px;
}

.cashback-highlight {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
    display: inline-block;
}

.store-description {
    color: #666;
    font-size: 16px;
    line-height: 1.6;
    margin-bottom: 16px;
}

.store-badges {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.badge {
    padding: 6px 12px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

.badge-sale {
    background: #ff4444;
    color: white;
}

.badge-featured {
    background: #ffc107;
    color: #000;
}

.badge-exclusive {
    background: #00bcd4;
    color: white;
}

.badge-flash {
    background: #ff4444;
    color: white;
}

.btn-shop-now {
    background: linear-gradient(135deg, #ff6b6b 0%, #ff4444 100%);
    color: white;
    padding: 14px 32px;
    border-radius: 25px;
    font-size: 18px;
    font-weight: 700;
    border: none;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
}

.btn-shop-now:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 68, 68, 0.4);
    color: white;
}

/* Section Headers */
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 2px solid #e0e0e0;
}

.section-header h4 {
    font-size: 22px;
    font-weight: 700;
    color: #1a1a1a;
    margin: 0;
}

.offers-count {
    background: #f0f7ff;
    color: #2196f3;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
}

/* Sections */
.offers-section, .coupons-section, .how-to-section {
    background: white;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

/* Offers List */
.offers-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.offer-list-item {
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    padding: 24px;
    transition: all 0.3s ease;
    display: flex;
    justify-content: space-between;
    gap: 20px;
}

.offer-list-item:hover {
    border-color: #2196f3;
    box-shadow: 0 4px 12px rgba(33, 150, 243, 0.15);
}

.offer-list-content {
    flex: 1;
}

.offer-list-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 12px;
}

.offer-list-title {
    font-size: 18px;
    font-weight: 700;
    color: #1a1a1a;
    margin: 0;
    flex: 1;
}

.offer-badges {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.offer-list-description {
    color: #666;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 16px;
}

.offer-list-details {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 16px;
}

.offer-discount, .offer-cashback, .offer-expiry {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 14px;
}

.offer-coupon-inline {
    margin-top: 16px;
}

.coupon-code-display {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: #fff3cd;
    border: 2px dashed #ffc107;
    padding: 12px 16px;
    border-radius: 8px;
}

.coupon-code-display code {
    font-size: 18px;
    font-weight: 700;
    color: #856404;
    letter-spacing: 1px;
}

.btn-copy-inline {
    background: #2196f3;
    color: white;
    border: none;
    padding: 6px 16px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-copy-inline:hover {
    background: #1976d2;
}

.btn-copy-inline.copied {
    background: #27ae60;
}

.offer-terms {
    margin-top: 12px;
    color: #999;
}

.offer-list-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
    min-width: 140px;
}

.btn-view-details {
    background: white;
    border: 2px solid #2196f3;
    color: #2196f3;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    text-align: center;
    transition: all 0.3s ease;
}

.btn-view-details:hover {
    background: #2196f3;
    color: white;
}

.btn-get-offer {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    text-align: center;
    border: none;
    transition: all 0.3s ease;
}

.btn-get-offer:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    color: white;
}

/* Coupons Grid */
.coupons-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
}

.coupon-card-item {
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    padding: 20px;
    transition: all 0.3s ease;
}

.coupon-card-item:hover {
    border-color: #ffc107;
    box-shadow: 0 4px 12px rgba(255, 193, 7, 0.2);
}

.coupon-card-header h6 {
    font-size: 16px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 12px;
}

.coupon-discount-badge {
    background: #e8f5e9;
    color: #2e7d32;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 16px;
    text-align: center;
}

.coupon-code-box {
    background: #fff3cd;
    border: 2px dashed #ffc107;
    padding: 16px;
    border-radius: 8px;
    margin-bottom: 16px;
    text-align: center;
}

.coupon-code-text {
    font-size: 24px;
    font-weight: 800;
    color: #856404;
    letter-spacing: 2px;
    font-family: 'Courier New', monospace;
}

.coupon-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

.btn-copy-coupon, .btn-use-coupon {
    padding: 10px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    text-align: center;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-copy-coupon {
    background: #2196f3;
    color: white;
}

.btn-copy-coupon:hover {
    background: #1976d2;
}

.btn-copy-coupon.copied {
    background: #27ae60;
}

.btn-use-coupon {
    background: #27ae60;
    color: white;
}

.btn-use-coupon:hover {
    background: #229954;
    color: white;
}

/* How To Section */
.how-to-steps {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.how-to-step {
    display: flex;
    gap: 20px;
}

.step-number {
    flex-shrink: 0;
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: 700;
}

.step-content h6 {
    font-size: 16px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 8px;
}

.step-content p {
    color: #666;
    font-size: 14px;
    line-height: 1.6;
    margin: 0;
}

/* Sidebar */
.store-info-sidebar, .important-notes, .related-products-sidebar {
    background: white;
    padding: 24px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.store-info-sidebar h5, .important-notes h5, .related-products-sidebar h5 {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid #e0e0e0;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
    font-size: 14px;
}

.info-label {
    color: #666;
}

.info-value {
    color: #1a1a1a;
    font-weight: 700;
}

.info-item a {
    color: #2196f3;
    text-decoration: none;
}

.important-notes ul {
    padding-left: 20px;
    margin: 0;
}

.important-notes li {
    color: #666;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 8px;
}

/* Products Sidebar */
.products-sidebar-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.product-sidebar-item {
    display: flex;
    gap: 12px;
    padding: 12px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    text-decoration: none;
    color: inherit;
    transition: all 0.3s ease;
}

.product-sidebar-item:hover {
    border-color: #2196f3;
    box-shadow: 0 2px 8px rgba(33, 150, 243, 0.15);
}

.product-sidebar-item img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
}

.product-sidebar-info h6 {
    font-size: 14px;
    font-weight: 600;
    color: #1a1a1a;
    margin-bottom: 4px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.product-sidebar-info .price {
    color: #27ae60;
    font-weight: 700;
    font-size: 14px;
}

/* Copy Notification */
.copy-notification {
    position: fixed;
    top: 100px;
    right: -400px;
    background: #27ae60;
    color: white;
    padding: 16px 24px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    font-weight: 600;
    font-size: 16px;
    z-index: 9999;
    transition: right 0.3s ease;
}

.copy-notification.show {
    right: 20px;
}

/* Responsive */
@media (max-width: 991px) {
    .offer-list-item {
        flex-direction: column;
    }
    
    .offer-list-actions {
        flex-direction: row;
        min-width: auto;
    }
    
    .coupons-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .store-header-card {
        padding: 20px;
    }
    
    .store-name {
        font-size: 24px;
    }
    
    .offers-section, .coupons-section, .how-to-section {
        padding: 20px;
    }
    
    .section-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
}
</style>

<?php 
$content = ob_get_clean();
include __DIR__ . '/layouts/app.php';
?>
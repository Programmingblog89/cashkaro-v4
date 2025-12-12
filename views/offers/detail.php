<?php
// views/offers/detail.php - Update the Coupon/Deal Section
ob_start();
?>

<div class="offer-detail-page">
    <!-- Hero Section with Offer -->
    <section class="offer-hero">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-3">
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

            <?php if ($offer['offer_type'] === 'flash'): ?>
            <div class="flash-badge-large">
                <i class="fas fa-bolt"></i> FLASH DEAL
            </div>
            <?php endif; ?>

            <?php if (!empty($offer['end_date'])): ?>
            <div class="countdown-timer">
                <i class="far fa-clock"></i>
                <span>Ends in <strong id="countdown"></strong></span>
            </div>
            <?php endif; ?>

            <div class="offer-hero-content">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <?php if ($offer['store_logo']): ?>
                        <div class="store-info mb-3">
                            <img src="<?= BASE_URL ?>/public/uploads/stores/<?= $offer['store_logo'] ?>" 
                                 alt="<?= htmlspecialchars($offer['store_name']) ?>" 
                                 class="store-logo-large">
                            <span class="store-name"><?= htmlspecialchars($offer['store_name']) ?></span>
                        </div>
                        <?php endif; ?>

                        <h1 class="offer-title"><?= htmlspecialchars($offer['title']) ?></h1>
                        
                        <div class="offer-badges">
                            <?php if ($offer['discount_text']): ?>
                            <div class="discount-badge-hero">
                                <?= htmlspecialchars($offer['discount_text']) ?>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($offer['is_featured']): ?>
                            <span class="badge bg-warning text-dark fs-6">Featured</span>
                            <?php endif; ?>
                            
                            <?php if ($offer['is_exclusive']): ?>
                            <span class="badge bg-info fs-6">Exclusive</span>
                            <?php endif; ?>
                        </div>

                        <?php if ($offer['cashback_amount'] > 0): ?>
                        <div class="cashback-hero">
                            <i class="fas fa-gift"></i>
                            Flat ₹<?= number_format($offer['cashback_amount'], 0) ?> CashKaro Cashback
                        </div>
                        <?php elseif ($offer['cashback_percentage'] > 0): ?>
                        <div class="cashback-hero">
                            <i class="fas fa-gift"></i>
                            Flat <?= $offer['cashback_percentage'] ?>% CashKaro Cashback
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-lg-6">
                        <?php if ($offer['offer_image']): ?>
                        <img src="<?= BASE_URL ?>/public/uploads/offers/<?= $offer['offer_image'] ?>" 
                             alt="<?= htmlspecialchars($offer['title']) ?>" 
                             class="offer-image-large">
                        <?php else: ?>
                        <div class="offer-image-placeholder">
                            <i class="fas fa-gift fa-5x"></i>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Coupon/Deal Section - UPDATED -->
    <section class="coupon-section">
        <div class="container">
            <div class="coupon-card">
                <?php if (!empty($offer['coupon_code'])): ?>
                <!-- Coupon Code Display -->
                <div class="coupon-code-box">
                    <label class="coupon-label">
                        <i class="fas fa-ticket-alt me-2"></i>Use Code
                    </label>
                    <div class="code-display">
                        <div class="code-wrapper">
                            <code id="couponCode" class="coupon-code-text"><?= htmlspecialchars($offer['coupon_code']) ?></code>
                        </div>
                        <button class="btn-copy" onclick="copyCouponCode('<?= htmlspecialchars($offer['coupon_code']) ?>')">
                            <i class="far fa-copy me-2"></i>Copy Code
                        </button>
                    </div>
                    <p class="copy-instruction">Click to copy the code and apply at checkout</p>
                </div>
                <?php else: ?>
                <!-- No Code Required -->
                <div class="no-code-box">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h3>No Code Required</h3>
                    <p>Discount will be automatically applied when you shop through our link</p>
                </div>
                <?php endif; ?>

                <a href="<?= BASE_URL ?>/redirect?type=offer&id=<?= $offer['id'] ?>" 
                   target="_blank"
                   class="btn btn-grab-deal-large">
                    <?php if (!empty($offer['coupon_code'])): ?>
                        Copy Code & Grab Deal <i class="fas fa-external-link-alt ms-2"></i>
                    <?php else: ?>
                        Grab Deal <i class="fas fa-arrow-right ms-2"></i>
                    <?php endif; ?>
                </a>

                <?php if (!empty($offer['coupon_code'])): ?>
                <div class="copy-steps mt-4">
                    <div class="step-item">
                        <div class="step-number">1</div>
                        <span>Copy the code</span>
                    </div>
                    <div class="step-arrow">→</div>
                    <div class="step-item">
                        <div class="step-number">2</div>
                        <span>Visit store</span>
                    </div>
                    <div class="step-arrow">→</div>
                    <div class="step-item">
                        <div class="step-number">3</div>
                        <span>Apply & Save</span>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Rest of the page content remains the same... -->
    <!-- Offer Details Section -->
    <section class="offer-details-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="details-card">
                        <h2><?= htmlspecialchars($offer['title']) ?></h2>
                        
                        <?php if ($offer['description']): ?>
                        <div class="offer-description">
                            <h4><i class="fas fa-info-circle me-2"></i>About This Offer</h4>
                            <?= $offer['description']; ?>
                        </div>
                        <?php endif; ?>

                        <!-- Offer Details Box -->
                        <div class="offer-details-box">
                            <h4><i class="fas fa-list me-2"></i>Offer Details</h4>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Store:</strong></td>
                                    <td><?= htmlspecialchars($offer['store_name']) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Offer Type:</strong></td>
                                    <td>
                                        <span class="badge bg-primary"><?= ucfirst($offer['offer_type']) ?></span>
                                    </td>
                                </tr>
                                <?php if ($offer['coupon_code']): ?>
                                <tr>
                                    <td><strong>Coupon Code:</strong></td>
                                    <td>
                                        <code class="code-small"><?= htmlspecialchars($offer['coupon_code']) ?></code>
                                        <button class="btn btn-sm btn-outline-primary ms-2" onclick="copyCouponCode('<?= htmlspecialchars($offer['coupon_code']) ?>')">
                                            <i class="far fa-copy"></i> Copy
                                        </button>
                                    </td>
                                </tr>
                                <?php endif; ?>
                                <?php if ($offer['discount_text']): ?>
                                <tr>
                                    <td><strong>Discount:</strong></td>
                                    <td><?= htmlspecialchars($offer['discount_text']) ?></td>
                                </tr>
                                <?php endif; ?>
                                <?php if ($offer['cashback_amount'] > 0): ?>
                                <tr>
                                    <td><strong>Cashback:</strong></td>
                                    <td>₹<?= number_format($offer['cashback_amount'], 0) ?></td>
                                </tr>
                                <?php elseif ($offer['cashback_percentage'] > 0): ?>
                                <tr>
                                    <td><strong>Cashback:</strong></td>
                                    <td><?= $offer['cashback_percentage'] ?>%</td>
                                </tr>
                                <?php endif; ?>
                                <?php if ($offer['start_date']): ?>
                                <tr>
                                    <td><strong>Valid From:</strong></td>
                                    <td><?= date('M d, Y', strtotime($offer['start_date'])) ?></td>
                                </tr>
                                <?php endif; ?>
                                <?php if ($offer['end_date']): ?>
                                <tr>
                                    <td><strong>Valid Until:</strong></td>
                                    <td><?= date('M d, Y', strtotime($offer['end_date'])) ?></td>
                                </tr>
                                <?php endif; ?>
                            </table>
                        </div>

                        <?php if ($offer['terms_conditions']): ?>
                        <div class="terms-conditions">
                            <h4><i class="fas fa-file-contract me-2"></i>Terms & Conditions</h4>
                            <div class="terms-content">
                                <?= nl2br(htmlspecialchars($offer['terms_conditions'])) ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- How to Use -->
                        <div class="how-to-use">
                            <h4><i class="fas fa-question-circle me-2"></i>How to Use This Offer</h4>
                            <ol>
                                <?php if ($offer['coupon_code']): ?>
                                <li>Copy the coupon code: <code class="code-inline"><?= htmlspecialchars($offer['coupon_code']) ?></code></li>
                                <li>Click on "Copy Code & Grab Deal" button above</li>
                                <?php else: ?>
                                <li>Click on "Grab Deal" button above</li>
                                <?php endif; ?>
                                <li>You'll be redirected to <?= htmlspecialchars($offer['store_name']) ?></li>
                                <?php if ($offer['coupon_code']): ?>
                                <li>Paste the code at checkout</li>
                                <?php else: ?>
                                <li>The discount will be automatically applied</li>
                                <?php endif; ?>
                                <li>Complete your purchase</li>
                                <?php if ($offer['cashback_amount'] > 0 || $offer['cashback_percentage'] > 0): ?>
                                <li>Get cashback credited to your CashKaro account</li>
                                <?php endif; ?>
                            </ol>
                        </div>
                    </div>

                    <!-- More Offers from Same Store -->
                    <?php if (!empty($storeOffers) && count($storeOffers) > 1): ?>
                    <div class="related-offers mt-4">
                        <h3>More Offers from <?= htmlspecialchars($offer['store_name']) ?></h3>
                        <div class="offers-grid-small">
                            <?php 
                            require_once __DIR__ . '/../components/offer-card.php';
                            foreach ($storeOffers as $relatedOffer): 
                                if ($relatedOffer['id'] != $offer['id']):
                                    renderOfferCard($relatedOffer);
                                endif;
                            endforeach; 
                            ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="col-lg-4">
                    <!-- Store Info Card -->
                    <div class="store-info-card">
                        <?php if ($offer['store_logo']): ?>
                        <img src="<?= BASE_URL ?>/public/uploads/stores/<?= $offer['store_logo'] ?>" 
                             alt="<?= htmlspecialchars($offer['store_name']) ?>" 
                             class="store-logo-sidebar">
                        <?php endif; ?>
                        
                        <h4><?= htmlspecialchars($offer['store_name']) ?></h4>
                        
                        <?php if ($offer['cashback_text']): ?>
                        <div class="cashback-info-sidebar">
                            <i class="fas fa-gift"></i>
                            <?= htmlspecialchars($offer['cashback_text']) ?>
                        </div>
                        <?php endif; ?>

                        <a href="<?= BASE_URL ?>/store/<?= $offer['store_slug'] ?>" class="btn btn-outline-primary w-100 mt-3">
                            <i class="fas fa-store me-2"></i>View Store
                        </a>
                    </div>

                    <!-- Stats Card -->
                    <div class="stats-card mt-4">
                        <h5>Offer Stats</h5>
                        <div class="stat-item">
                            <i class="fas fa-eye text-primary"></i>
                            <span><?= number_format($offer['click_count']) ?> views</span>
                        </div>
                        <div class="stat-item">
                            <i class="fas fa-shopping-cart text-success"></i>
                            <span><?= number_format($offer['conversion_count']) ?> used</span>
                        </div>
                    </div>

                    <!-- Flash Deals Sidebar -->
                    <?php if (!empty($flashDeals)): ?>
                    <div class="flash-deals-sidebar mt-4">
                        <h4><i class="fas fa-bolt text-warning"></i> More Flash Deals</h4>
                        <div class="flash-list">
                            <?php foreach (array_slice($flashDeals, 0, 5) as $flash): ?>
                            <?php if ($flash['id'] != $offer['id']): ?>
                            <a href="<?= BASE_URL ?>/offer/<?= $flash['id'] ?>" class="flash-item">
                                <div class="flash-item-content">
                                    <span class="flash-title"><?= htmlspecialchars($flash['title']) ?></span>
                                    <?php if ($flash['discount_text']): ?>
                                    <span class="flash-discount"><?= htmlspecialchars($flash['discount_text']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <i class="fas fa-chevron-right"></i>
                            </a>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                        <a href="<?= BASE_URL ?>/flash-deals" class="btn btn-link w-100 mt-2">View All Flash Deals</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php if (!empty($offer['end_date'])): ?>
<script>
// Countdown Timer
function startCountdown(endDate) {
    const countdownElement = document.getElementById('countdown');
    if (!countdownElement) return;
    
    function updateCountdown() {
        const now = new Date().getTime();
        const end = new Date(endDate).getTime();
        const distance = end - now;
        
        if (distance < 0) {
            countdownElement.innerHTML = "EXPIRED";
            return;
        }
        
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        let countdown = '';
        if (days > 0) countdown += days + 'd ';
        countdown += hours.toString().padStart(2, '0') + ':' + 
                    minutes.toString().padStart(2, '0') + ':' + 
                    seconds.toString().padStart(2, '0');
        
        countdownElement.innerHTML = countdown;
    }
    
    updateCountdown();
    setInterval(updateCountdown, 1000);
}

startCountdown('<?= $offer['end_date'] ?>');
</script>
<?php endif; ?>

<script>
function copyCouponCode(code) {
    // Create a temporary input element
    const tempInput = document.createElement('input');
    tempInput.style.position = 'absolute';
    tempInput.style.left = '-9999px';
    tempInput.value = code;
    document.body.appendChild(tempInput);
    
    // Select the text
    tempInput.select();
    tempInput.setSelectionRange(0, 99999); // For mobile devices
    
    // Copy the text
    let success = false;
    try {
        success = document.execCommand('copy');
    } catch (err) {
        console.error('Copy failed:', err);
    }
    
    // Remove the temporary input
    document.body.removeChild(tempInput);
    
    if (success) {
        // Update button
        const btn = event.target.closest('.btn-copy') || event.target.closest('button');
        if (btn) {
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check me-2"></i>Copied!';
            btn.classList.add('copied');
            btn.disabled = true;
            
            setTimeout(() => {
                btn.innerHTML = originalHTML;
                btn.classList.remove('copied');
                btn.disabled = false;
            }, 2000);
        }
        
        // Show notification
        showCopyNotification('Code copied: ' + code);
    } else {
        // Show prompt as fallback
        prompt('Copy this code:', code);
    }
}

function showCopyNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'copy-notification';
    notification.innerHTML = '<i class="fas fa-check-circle me-2"></i>' + message;
    document.body.appendChild(notification);
    
    setTimeout(() => notification.classList.add('show'), 10);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}
</script>

<style>
/* Previous styles remain the same... */
.offer-detail-page {
    background: #f8f9fa;
    min-height: 100vh;
}

.offer-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 40px 0 60px;
    position: relative;
}

.breadcrumb {
    background: rgba(255, 255, 255, 0.1);
    padding: 12px 20px;
    border-radius: 8px;
}

.breadcrumb-item a {
    color: white;
    text-decoration: none;
}

.breadcrumb-item.active {
    color: rgba(255, 255, 255, 0.8);
}

.flash-badge-large {
    background: #ff4444;
    color: white;
    padding: 12px 24px;
    border-radius: 25px;
    display: inline-block;
    font-weight: 700;
    font-size: 14px;
    margin-bottom: 20px;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.countdown-timer {
    background: rgba(255, 255, 255, 0.2);
    padding: 12px 20px;
    border-radius: 25px;
    display: inline-block;
    margin-bottom: 20px;
    font-size: 14px;
}

.store-info {
    display: flex;
    align-items: center;
    gap: 16px;
}

.store-logo-large {
    max-height: 60px;
    max-width: 150px;
    object-fit: contain;
    background: white;
    padding: 8px;
    border-radius: 8px;
}

.store-name {
    font-size: 18px;
    font-weight: 600;
}

.offer-title {
    font-size: 42px;
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 24px;
}

.offer-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 20px;
    align-items: center;
}

.discount-badge-hero {
    background: #ffc107;
    color: #000;
    padding: 12px 24px;
    border-radius: 8px;
    display: inline-block;
    font-size: 24px;
    font-weight: 700;
}

.cashback-hero {
    background: rgba(255, 255, 255, 0.2);
    padding: 16px 24px;
    border-radius: 12px;
    font-size: 18px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.offer-image-large {
    max-width: 100%;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
}

.offer-image-placeholder {
    width: 100%;
    aspect-ratio: 1;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* UPDATED COUPON SECTION STYLES */
.coupon-section {
    margin-top: -40px;
    padding-bottom: 40px;
}

.coupon-card {
    background: white;
    border-radius: 16px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    text-align: center;
}

.coupon-code-box {
    margin-bottom: 30px;
}

.coupon-label {
    font-size: 20px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 20px;
    display: block;
}

.code-display {
    display: flex;
    align-items: stretch;
    justify-content: center;
    gap: 16px;
    margin-bottom: 12px;
    flex-wrap: wrap;
}

.code-wrapper {
    flex: 0 0 auto;
    min-width: 200px;
}

.coupon-code-text {
    background: #fff3cd;
    border: 3px dashed #ffc107;
    padding: 20px 40px;
    border-radius: 12px;
    font-size: 32px;
    font-weight: 800;
    color: #856404;
    letter-spacing: 3px;
    display: block;
    text-transform: uppercase;
}

.btn-copy {
    background: #2196f3;
    color: white;
    border: none;
    padding: 20px 32px;
    border-radius: 12px;
    font-size: 18px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.btn-copy:hover {
    background: #1976d2;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(33, 150, 243, 0.4);
}

.btn-copy.copied {
    background: #27ae60 !important;
}

.btn-copy:disabled {
    cursor: not-allowed;
}

.copy-instruction {
    color: #666;
    font-size: 14px;
    margin: 0;
    font-style: italic;
}

.no-code-box {
    padding: 40px;
    text-align: center;
}

.no-code-box h3 {
    font-size: 28px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 12px;
}

.no-code-box p {
    color: #666;
    font-size: 16px;
}

.btn-grab-deal-large {
    background: linear-gradient(135deg, #ff6b6b 0%, #ff4444 100%);
    color: white;
    border: none;
    padding: 20px 50px;
    border-radius: 12px;
    font-size: 22px;
    font-weight: 700;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(255, 68, 68, 0.3);
}

.btn-grab-deal-large:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(255, 68, 68, 0.5);
    color: white;
}

.copy-steps {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.step-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}

.step-number {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 18px;
}

.step-arrow {
    color: #2196f3;
    font-size: 24px;
    font-weight: 700;
}

/* Copy Notification */
.copy-notification {
    position: fixed;
    top: 100px;
    right: -300px;
    background: #27ae60;
    color: white;
    padding: 16px 24px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    font-weight: 600;
    font-size: 16px;
    z-index: 9999;
    transition: right 0.3s ease;
    display: flex;
    align-items: center;
}

.copy-notification.show {
    right: 20px;
}

/* Code inline in text */
.code-inline {
    background: #fff3cd;
    border: 1px dashed #ffc107;
    padding: 4px 12px;
    border-radius: 6px;
    font-weight: 700;
    color: #856404;
    letter-spacing: 1px;
}

.code-small {
    background: #fff3cd;
    border: 1px dashed #ffc107;
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: 700;
    color: #856404;
    letter-spacing: 1px;
    font-size: 16px;
}

/* Rest of the existing styles... */
.offer-details-section {
    padding: 40px 0;
}

.details-card {
    background: white;
    border-radius: 16px;
    padding: 40px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    margin-bottom: 24px;
}

.details-card h2 {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 24px;
    color: #1a1a1a;
}

.details-card h4 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 16px;
    margin-top: 32px;
    color: #1a1a1a;
}

.offer-description {
    font-size: 16px;
    line-height: 1.8;
    color: #555;
    margin-bottom: 32px;
}

.offer-details-box {
    background: #f8f9fa;
    padding: 24px;
    border-radius: 12px;
    margin-bottom: 32px;
}

.terms-conditions {
    background: #f8f9fa;
    padding: 24px;
    border-radius: 12px;
    margin-bottom: 32px;
}

.terms-content {
    font-size: 14px;
    line-height: 1.6;
    color: #666;
}

.how-to-use {
    background: #e3f2fd;
    padding: 24px;
    border-radius: 12px;
}

.how-to-use ol {
    margin: 16px 0 0 0;
    padding-left: 20px;
}

.how-to-use li {
    margin-bottom: 8px;
    color: #555;
}

.store-info-card, .stats-card, .flash-deals-sidebar {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.store-logo-sidebar {
    max-height: 80px;
    max-width: 150px;
    object-fit: contain;
    margin-bottom: 16px;
}

.cashback-info-sidebar {
    background: #e8f5e9;
    padding: 12px;
    border-radius: 8px;
    color: #2e7d32;
    font-weight: 600;
    margin-top: 12px;
}

.stats-card h5 {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 16px;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    background: #f8f9fa;
    border-radius: 8px;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: 600;
}

.stat-item i {
    font-size: 20px;
}

.flash-deals-sidebar h4 {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 16px;
}

.flash-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.flash-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    text-decoration: none;
    color: inherit;
    transition: all 0.3s ease;
}

.flash-item:hover {
    border-color: #2196f3;
    background: #f0f7ff;
}

.flash-item-content {
    flex: 1;
}

.flash-title {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #1a1a1a;
    margin-bottom: 4px;
}

.flash-discount {
    display: block;
    font-size: 12px;
    color: #27ae60;
    font-weight: 600;
}

.related-offers h3 {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 24px;
}

.offers-grid-small {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
}

@media (max-width: 768px) {
    .offer-title {
        font-size: 28px;
    }
    
    .code-display {
        flex-direction: column;
    }
    
    .coupon-code-text {
        font-size: 24px;
        padding: 16px 24px;
    }
    
    .btn-copy {
        width: 100%;
    }
    
    .details-card {
        padding: 24px;
    }
    
    .offers-grid-small {
        grid-template-columns: 1fr;
    }
    
    .copy-steps {
        flex-direction: column;
        gap: 12px;
    }
    
    .step-arrow {
        transform: rotate(90deg);
    }
}
</style>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>
<?php
// views/components/offer-card.php

if (!function_exists('renderOfferCard')) {
    function renderOfferCard($offer) {
        if (!defined('BASE_URL')) {
            define('BASE_URL', '');
        }
?>
<div class="offer-card">
    <a href="<?= BASE_URL ?>/offer/<?= $offer['id'] ?>" class="offer-card-link">
        <?php if ($offer['offer_type'] === 'flash'): ?>
        <div class="flash-badge">
            <i class="fas fa-bolt"></i> Flash
        </div>
        <?php endif; ?>
        
        <?php if ($offer['is_featured']): ?>
        <div class="featured-badge">Featured</div>
        <?php endif; ?>
        
        <?php if ($offer['is_exclusive']): ?>
        <div class="exclusive-badge">Exclusive</div>
        <?php endif; ?>
        
        <div class="offer-image-wrapper">
            <?php if (!empty($offer['offer_image'])): ?>
            <img src="<?= BASE_URL ?>/public/uploads/offers/<?= $offer['offer_image'] ?>" 
                 alt="<?= htmlspecialchars($offer['title']) ?>" 
                 class="offer-image"
                 loading="lazy">
            <?php else: ?>
            <div class="offer-placeholder">
                <i class="fas fa-gift fa-3x"></i>
            </div>
            <?php endif; ?>
            
            <?php if ($offer['discount_text']): ?>
            <div class="discount-overlay">
                <?= htmlspecialchars($offer['discount_text']) ?>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="offer-info">
            <?php if (!empty($offer['store_logo'])): ?>
            <div class="offer-store-logo">
                <img src="<?= BASE_URL ?>/public/uploads/stores/<?= $offer['store_logo'] ?>" 
                     alt="<?= htmlspecialchars($offer['store_name'] ?? '') ?>">
            </div>
            <?php else: ?>
            <div class="offer-store-name"><?= htmlspecialchars($offer['store_name'] ?? 'Store') ?></div>
            <?php endif; ?>
            
            <h3 class="offer-title"><?= htmlspecialchars($offer['title']) ?></h3>
            
            <?php if ($offer['offer_type'] === 'coupon' && $offer['coupon_code']): ?>
            <div class="coupon-code-preview">
                <code><?= htmlspecialchars($offer['coupon_code']) ?></code>
            </div>
            <?php endif; ?>
            
            <?php if ($offer['cashback_amount'] > 0): ?>
            <div class="cashback-badge">
                Flat ₹<?= number_format($offer['cashback_amount'], 0) ?> Cashback
            </div>
            <?php elseif ($offer['cashback_percentage'] > 0): ?>
            <div class="cashback-badge">
                Flat <?= $offer['cashback_percentage'] ?>% Cashback
            </div>
            <?php endif; ?>
            
            <?php if (!empty($offer['end_date'])): ?>
            <div class="offer-expiry">
                <i class="far fa-clock"></i>
                <span>Ends <?= date('M d, Y', strtotime($offer['end_date'])) ?></span>
            </div>
            <?php endif; ?>
        </div>
    </a>
</div>

<style>
.offer-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    position: relative;
}

.offer-card:hover {
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    transform: translateY(-4px);
}

.offer-card-link {
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.flash-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #ff4444;
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 4px;
    animation: flashPulse 2s infinite;
}

@keyframes flashPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.featured-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: #ffc107;
    color: #000;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    z-index: 2;
}

.exclusive-badge {
    position: absolute;
    top: 48px;
    right: 12px;
    background: #00bcd4;
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    z-index: 2;
}

.offer-image-wrapper {
    position: relative;
    padding-top: 60%;
    background: #f8f9fa;
    overflow: hidden;
}

.offer-image {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.offer-card:hover .offer-image {
    transform: scale(1.05);
}

.offer-placeholder {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.discount-overlay {
    position: absolute;
    bottom: 12px;
    right: 12px;
    background: #ff4444;
    color: white;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 700;
}

.offer-info {
    padding: 16px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.offer-store-logo {
    height: 30px;
    margin-bottom: 12px;
}

.offer-store-logo img {
    max-height: 30px;
    max-width: 100px;
    object-fit: contain;
}

.offer-store-name {
    font-size: 13px;
    color: #666;
    font-weight: 600;
    margin-bottom: 8px;
}

.offer-title {
    font-size: 16px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 12px;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.coupon-code-preview {
    background: #fff3cd;
    border: 1px dashed #ffc107;
    padding: 8px 12px;
    border-radius: 6px;
    margin-bottom: 12px;
    text-align: center;
}

.coupon-code-preview code {
    font-size: 16px;
    font-weight: 700;
    color: #856404;
    letter-spacing: 1px;
}

.cashback-badge {
    background: #e8f5e9;
    color: #2e7d32;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 12px;
    text-align: center;
}

.offer-expiry {
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px solid #e0e0e0;
    font-size: 13px;
    color: #666;
    display: flex;
    align-items: center;
    gap: 6px;
}

@media (max-width: 768px) {
    .offer-title {
        font-size: 14px;
    }
}
</style>
<?php
    }
}
?>
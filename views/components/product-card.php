<?php
if (!function_exists('renderProductCard')) {
    function renderProductCard($product) {
        $stores = $product['stores'] ?? [];
        $primaryStore = !empty($stores) ? $stores[0] : null;
        
        $price = $primaryStore ? $primaryStore['store_price'] : $product['price'];
        $originalPrice = $primaryStore ? $primaryStore['store_original_price'] : $product['original_price'];
        $discount = $primaryStore ? $primaryStore['store_discount_percentage'] : $product['discount_percentage'];
        $cashback = $primaryStore ? $primaryStore['store_cashback'] : 0;
        $bestPrice = $price - $cashback;
?>
<div class="product-card">
    <a href="<?= BASE_URL ?>/product/<?= $product['slug'] ?>" class="product-link">
        <div class="product-image-wrapper">
            <?php if ($discount > 0): ?>
            <div class="discount-badge"><?= number_format($discount, 0) ?>% OFF</div>
            <?php endif; ?>
            
            <?php if (!empty($product['is_featured'])): ?>
            <div class="featured-badge">Featured</div>
            <?php endif; ?>
            
            <?php
            $imageSrc = !empty($product['main_image']) 
                ? BASE_URL . '/public/uploads/products/' . $product['main_image']
                : BASE_URL . '/public/assets/images/placeholder-product.jpg';
            ?>
            <img src="<?= $imageSrc ?>" 
                 alt="<?= htmlspecialchars($product['name']) ?>" 
                 class="product-image"
                 loading="lazy">
        </div>
        
        <div class="product-info">
            <?php if (!empty($product['brand'])): ?>
            <div class="product-brand"><?= htmlspecialchars($product['brand']) ?></div>
            <?php endif; ?>
            
            <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
            
            <div class="product-pricing">
                <div class="current-price">₹<?= number_format($price, 0) ?></div>
                <?php if ($originalPrice > $price): ?>
                <div class="original-price">₹<?= number_format($originalPrice, 0) ?></div>
                <div class="discount-text">(<?= number_format($discount, 0) ?>% off)</div>
                <?php endif; ?>
            </div>
            
            <?php if ($cashback > 0): ?>
            <div class="cashback-info">
                <span class="cashback-label">After Cashback of</span>
                <span class="cashback-amount">₹<?= number_format($cashback, 0) ?></span>
            </div>
            <?php elseif ($primaryStore && !empty($primaryStore['cashback_text'])): ?>
            <div class="cashback-info">
                <span class="cashback-text"><?= htmlspecialchars($primaryStore['cashback_text']) ?></span>
            </div>
            <?php endif; ?>
            
            <div class="best-price-section">
                <span class="best-price-label">Best price</span>
                <span class="best-price-amount">₹<?= number_format($bestPrice, 0) ?></span>
            </div>
        </div>
    </a>
</div>
<?php
    }
}
?>
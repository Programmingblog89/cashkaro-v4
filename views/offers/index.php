<?php
// views/offers/index.php
ob_start();
?>

<div class="all-offers-page">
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

        <!-- Page Header -->
        <div class="page-header mb-4">
            <div class="header-content">
                <?php if ($selectedType === 'flash'): ?>
                <i class="fas fa-bolt fa-3x text-warning mb-3"></i>
                <?php elseif ($selectedType === 'coupon'): ?>
                <i class="fas fa-ticket-alt fa-3x text-primary mb-3"></i>
                <?php elseif ($selectedType === 'cashback'): ?>
                <i class="fas fa-gift fa-3x text-success mb-3"></i>
                <?php else: ?>
                <i class="fas fa-tags fa-3x text-info mb-3"></i>
                <?php endif; ?>
                
                <h1 class="page-title"><?= htmlspecialchars($title) ?></h1>
                <p class="page-subtitle">
                    <?php if ($selectedType === 'flash'): ?>
                        Limited time offers - Grab them before they expire!
                    <?php elseif ($selectedType === 'coupon'): ?>
                        Get exclusive coupon codes and save more on your purchases
                    <?php elseif ($selectedType === 'cashback'): ?>
                        Earn cashback on every purchase from top brands
                    <?php else: ?>
                        Discover the best deals, coupons, and cashback offers from top brands
                    <?php endif; ?>
                </p>
            </div>
        </div>

        <!-- Quick Filter -->
        <div class="quick-filter mb-4">
            <a href="<?= BASE_URL ?>/offers" 
               class="filter-btn <?= !$selectedType ? 'active' : '' ?>">
                <i class="fas fa-th-large me-2"></i>
                <span>All Offers</span>
                <span class="count-badge"><?= $allCount ?></span>
            </a>
            
            <a href="<?= BASE_URL ?>/offers?type=flash" 
               class="filter-btn <?= $selectedType === 'flash' ? 'active' : '' ?>">
                <i class="fas fa-bolt me-2"></i>
                <span>Flash Deals</span>
                <span class="count-badge"><?= $flashCount ?></span>
            </a>
            
            <a href="<?= BASE_URL ?>/offers?type=coupon" 
               class="filter-btn <?= $selectedType === 'coupon' ? 'active' : '' ?>">
                <i class="fas fa-ticket-alt me-2"></i>
                <span>Coupons</span>
                <span class="count-badge"><?= $couponCount ?></span>
            </a>
            
            <a href="<?= BASE_URL ?>/offers?type=cashback" 
               class="filter-btn <?= $selectedType === 'cashback' ? 'active' : '' ?>">
                <i class="fas fa-gift me-2"></i>
                <span>Cashback</span>
                <span class="count-badge"><?= $cashbackCount ?></span>
            </a>
            
            <a href="<?= BASE_URL ?>/offers?type=deal" 
               class="filter-btn <?= $selectedType === 'deal' ? 'active' : '' ?>">
                <i class="fas fa-tag me-2"></i>
                <span>Deals</span>
                <span class="count-badge"><?= $dealCount ?></span>
            </a>
        </div>

        <!-- Results Count -->
        <div class="results-info mb-3">
            <p class="text-muted mb-0">
                Showing <strong><?= count($offers) ?></strong> of <strong><?= $totalOffers ?></strong> offers
            </p>
        </div>

        <!-- Offers Grid -->
        <?php if (!empty($offers)): ?>
        <div class="offers-grid">
            <?php 
            require_once __DIR__ . '/../components/offer-card.php';
            foreach ($offers as $offer): 
                renderOfferCard($offer);
            endforeach; 
            ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <nav aria-label="Offers pagination" class="mt-5">
            <ul class="pagination justify-content-center">
                <?php if ($currentPage > 1): ?>
                <li class="page-item">
                    <?php 
                    $prevUrl = BASE_URL . '/offers?page=' . ($currentPage - 1);
                    if ($selectedType) $prevUrl .= '&type=' . $selectedType;
                    ?>
                    <a class="page-link" href="<?= $prevUrl ?>">
                        <i class="fas fa-chevron-left me-1"></i>Previous
                    </a>
                </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i == $currentPage): ?>
                        <li class="page-item active"><span class="page-link"><?= $i ?></span></li>
                    <?php elseif ($i == 1 || $i == $totalPages || abs($i - $currentPage) <= 2): ?>
                        <li class="page-item">
                            <?php 
                            $pageUrl = BASE_URL . '/offers?page=' . $i;
                            if ($selectedType) $pageUrl .= '&type=' . $selectedType;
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
                    $nextUrl = BASE_URL . '/offers?page=' . ($currentPage + 1);
                    if ($selectedType) $nextUrl .= '&type=' . $selectedType;
                    ?>
                    <a class="page-link" href="<?= $nextUrl ?>">
                        Next<i class="fas fa-chevron-right ms-1"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>

        <?php else: ?>
        <div class="empty-state">
            <?php if ($selectedType === 'flash'): ?>
            <i class="fas fa-bolt fa-4x text-muted mb-3"></i>
            <h3>No Flash Deals Available</h3>
            <p class="text-muted">Check back later for amazing flash deals!</p>
            <?php elseif ($selectedType === 'coupon'): ?>
            <i class="fas fa-ticket-alt fa-4x text-muted mb-3"></i>
            <h3>No Coupons Available</h3>
            <p class="text-muted">Check back later for exclusive coupon codes!</p>
            <?php else: ?>
            <i class="fas fa-tags fa-4x text-muted mb-3"></i>
            <h3>No Offers Available</h3>
            <p class="text-muted">Check back later for amazing offers and deals!</p>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>/offers" class="btn btn-primary mt-3">View All Offers</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.all-offers-page {
    background: #f8f9fa;
    min-height: 100vh;
    padding: 30px 0;
}

.page-header {
    background: white;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    text-align: center;
    margin-bottom: 30px;
}

.header-content i {
    display: block;
}

.page-title {
    font-size: 36px;
    font-weight: 800;
    color: #1a1a1a;
    margin-bottom: 12px;
}

.page-subtitle {
    font-size: 16px;
    color: #666;
    max-width: 600px;
    margin: 0 auto;
}

.quick-filter {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.filter-btn {
    padding: 12px 20px;
    border-radius: 25px;
    border: 2px solid #e0e0e0;
    color: #666;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    position: relative;
}

.filter-btn:hover {
    border-color: #2196f3;
    color: #2196f3;
    background: #f0f7ff;
    transform: translateY(-2px);
}

.filter-btn.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-color: transparent;
}

.count-badge {
    background: rgba(0, 0, 0, 0.1);
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 700;
}

.filter-btn.active .count-badge {
    background: rgba(255, 255, 255, 0.2);
}

.results-info {
    background: white;
    padding: 16px 20px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.offers-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 24px;
    margin-bottom: 40px;
}

.empty-state {
    text-align: center;
    padding: 80px 20px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.empty-state h3 {
    font-size: 24px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 12px;
}

.pagination {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.page-link {
    color: #667eea;
    border: 1px solid #e0e0e0;
    padding: 10px 16px;
    margin: 0 4px;
    border-radius: 8px;
    font-weight: 600;
}

.page-link:hover {
    background: #667eea;
    color: white;
    border-color: #667eea;
}

.page-item.active .page-link {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: transparent;
}

@media (max-width: 768px) {
    .offers-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 16px;
    }
    
    .page-title {
        font-size: 28px;
    }
    
    .quick-filter {
        padding: 16px;
        gap: 8px;
    }
    
    .filter-btn {
        padding: 10px 16px;
        font-size: 13px;
    }
}
</style>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>
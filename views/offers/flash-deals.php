<?php
// views/offers/flash-deals.php
ob_start();
?>

<div class="flash-deals-page">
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
            <div class="flash-header">
                <i class="fas fa-bolt fa-3x text-warning mb-3"></i>
                <h1 class="page-title">Flash Deals</h1>
                <p class="page-subtitle">Limited time offers - Grab them before they expire!</p>
            </div>
        </div>

        <!-- Flash Deals Grid -->
        <?php if (!empty($flashDeals)): ?>
        <div class="offers-grid">
            <?php 
            require_once __DIR__ . '/../components/offer-card.php';
            foreach ($flashDeals as $offer): 
                renderOfferCard($offer);
            endforeach; 
            ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <nav aria-label="Flash deals pagination" class="mt-5">
            <ul class="pagination justify-content-center">
                <?php if ($currentPage > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="<?= BASE_URL ?>/flash-deals?page=<?= $currentPage - 1 ?>">Previous</a>
                </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i == $currentPage): ?>
                        <li class="page-item active"><span class="page-link"><?= $i ?></span></li>
                    <?php elseif ($i == 1 || $i == $totalPages || abs($i - $currentPage) <= 2): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= BASE_URL ?>/flash-deals?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php elseif (abs($i - $currentPage) == 3): ?>
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($currentPage < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="<?= BASE_URL ?>/flash-deals?page=<?= $currentPage + 1 ?>">Next</a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>

        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-bolt fa-4x text-muted mb-3"></i>
            <h3>No Flash Deals Available</h3>
            <p class="text-muted">Check back later for amazing flash deals!</p>
            <a href="<?= BASE_URL ?>/offers" class="btn btn-primary mt-3">View All Offers</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.flash-deals-page {
    background: #f8f9fa;
    min-height: 100vh;
    padding: 30px 0;
}

.flash-header {
    background: white;
    padding: 40px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.page-title {
    font-size: 42px;
    font-weight: 800;
    color: #1a1a1a;
    margin-bottom: 12px;
}

.page-subtitle {
    font-size: 18px;
    color: #666;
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
}

@media (max-width: 768px) {
    .offers-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 16px;
    }
    
    .page-title {
        font-size: 32px;
    }
}
</style>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>
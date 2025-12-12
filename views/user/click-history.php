<?php ob_start(); ?>

<div class="user-dashboard-page">
    <div class="container py-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">My Account</h6>
                        <div class="list-group list-group-flush">
                            <a href="<?= BASE_URL ?>/user/dashboard" class="list-group-item list-group-item-action">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                            <a href="<?= BASE_URL ?>/user/transactions" class="list-group-item list-group-item-action">
                                <i class="fas fa-exchange-alt"></i> Transactions
                            </a>
                            <a href="<?= BASE_URL ?>/user/withdrawal" class="list-group-item list-group-item-action">
                                <i class="fas fa-money-bill"></i> Withdrawals
                            </a>
                            <a href="<?= BASE_URL ?>/user/referral" class="list-group-item list-group-item-action">
                                <i class="fas fa-users"></i> Refer & Earn
                            </a>
                            <a href="<?= BASE_URL ?>/user/profile" class="list-group-item list-group-item-action">
                                <i class="fas fa-user"></i> My Profile
                            </a>
                            <a href="<?= BASE_URL ?>/user/click-history" class="list-group-item list-group-item-action active">
                                <i class="fas fa-history"></i> Click History
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="dashboard-content">
                    <!-- Page Header -->
                    <div class="page-header mb-4">
                        <h2><i class="fas fa-history text-primary me-2"></i>Click History</h2>
                        <p class="text-muted">Track all your store, offer, and product clicks</p>
                    </div>

                    <!-- Stats Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon bg-primary">
                                    <i class="fas fa-mouse-pointer"></i>
                                </div>
                                <div class="stat-info">
                                    <h3><?= number_format($totalClicks) ?></h3>
                                    <p>Total Clicks</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon bg-success">
                                    <i class="fas fa-store"></i>
                                </div>
                                <div class="stat-info">
                                    <h3><?= number_format($storeClicks) ?></h3>
                                    <p>Store Clicks</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon bg-warning">
                                    <i class="fas fa-tags"></i>
                                </div>
                                <div class="stat-info">
                                    <h3><?= number_format($offerClicks) ?></h3>
                                    <p>Offer Clicks</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon bg-info">
                                    <i class="fas fa-box"></i>
                                </div>
                                <div class="stat-info">
                                    <h3><?= number_format($productClicks) ?></h3>
                                    <p>Product Clicks</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filters -->
                    <div class="filter-section mb-4">
                        <form method="GET" action="" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Filter by Type</label>
                                <select name="type" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Types</option>
                                    <option value="store" <?= (isset($_GET['type']) && $_GET['type'] === 'store') ? 'selected' : '' ?>>
                                        Stores Only
                                    </option>
                                    <option value="offer" <?= (isset($_GET['type']) && $_GET['type'] === 'offer') ? 'selected' : '' ?>>
                                        Offers Only
                                    </option>
                                    <option value="product" <?= (isset($_GET['type']) && $_GET['type'] === 'product') ? 'selected' : '' ?>>
                                        Products Only
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Date Range</label>
                                <select name="range" class="form-select" onchange="this.form.submit()">
                                    <option value="all">All Time</option>
                                    <option value="today" <?= (isset($_GET['range']) && $_GET['range'] === 'today') ? 'selected' : '' ?>>
                                        Today
                                    </option>
                                    <option value="week" <?= (isset($_GET['range']) && $_GET['range'] === 'week') ? 'selected' : '' ?>>
                                        Last 7 Days
                                    </option>
                                    <option value="month" <?= (isset($_GET['range']) && $_GET['range'] === 'month') ? 'selected' : '' ?>>
                                        Last 30 Days
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">&nbsp;</label>
                                <a href="<?= BASE_URL ?>/user/click-history" class="btn btn-outline-secondary w-100">
                                    <i class="fas fa-redo me-2"></i>Reset Filters
                                </a>
                            </div>
                        </form>
                    </div>

                    <!-- Click History Table -->
                    <?php if (!empty($clicks)): ?>
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Your Click History</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Type</th>
                                            <th>Details</th>
                                            <th>Date & Time</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($clicks as $click): ?>
                                        <tr>
                                            <td>
                                                <?php if ($click['click_type'] === 'store'): ?>
                                                <span class="badge bg-success">
                                                    <i class="fas fa-store me-1"></i>Store
                                                </span>
                                                <?php elseif ($click['click_type'] === 'offer'): ?>
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-tags me-1"></i>Offer
                                                </span>
                                                <?php else: ?>
                                                <span class="badge bg-info">
                                                    <i class="fas fa-box me-1"></i>Product
                                                </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php if (!empty($click['store_logo'])): ?>
                                                    <img src="<?= BASE_URL ?>/public/uploads/stores/<?= $click['store_logo'] ?>" 
                                                         alt="<?= htmlspecialchars($click['store_name']) ?>"
                                                         class="store-icon me-2">
                                                    <?php endif; ?>
                                                    <div>
                                                        <strong><?= htmlspecialchars($click['store_name'] ?? 'Unknown') ?></strong>
                                                        <?php if (!empty($click['offer_title'])): ?>
                                                        <br><small class="text-muted"><?= htmlspecialchars($click['offer_title']) ?></small>
                                                        <?php elseif (!empty($click['product_name'])): ?>
                                                        <br><small class="text-muted"><?= htmlspecialchars($click['product_name']) ?></small>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <small>
                                                    <i class="far fa-calendar me-1"></i>
                                                    <?= date('M d, Y', strtotime($click['created_at'])) ?>
                                                    <br>
                                                    <i class="far fa-clock me-1"></i>
                                                    <?= date('h:i A', strtotime($click['created_at'])) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">Clicked</span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                    <nav aria-label="Click history pagination" class="mt-4">
                        <ul class="pagination justify-content-center">
                            <?php if ($currentPage > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $currentPage - 1 ?><?= isset($_GET['type']) ? '&type=' . $_GET['type'] : '' ?><?= isset($_GET['range']) ? '&range=' . $_GET['range'] : '' ?>">
                                    <i class="fas fa-chevron-left"></i> Previous
                                </a>
                            </li>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <?php if ($i == $currentPage): ?>
                                    <li class="page-item active"><span class="page-link"><?= $i ?></span></li>
                                <?php elseif ($i == 1 || $i == $totalPages || abs($i - $currentPage) <= 2): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?= $i ?><?= isset($_GET['type']) ? '&type=' . $_GET['type'] : '' ?><?= isset($_GET['range']) ? '&range=' . $_GET['range'] : '' ?>">
                                            <?= $i ?>
                                        </a>
                                    </li>
                                <?php elseif (abs($i - $currentPage) == 3): ?>
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($currentPage < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $currentPage + 1 ?><?= isset($_GET['type']) ? '&type=' . $_GET['type'] : '' ?><?= isset($_GET['range']) ? '&range=' . $_GET['range'] : '' ?>">
                                    Next <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                    <?php endif; ?>

                    <?php else: ?>
                    <!-- Empty State -->
                    <div class="empty-state">
                        <i class="fas fa-history fa-4x text-muted mb-3"></i>
                        <h4>No Click History Yet</h4>
                        <p class="text-muted">Start shopping through our stores to track your clicks here</p>
                        <a href="<?= BASE_URL ?>/stores" class="btn btn-primary mt-3">
                            <i class="fas fa-store me-2"></i>Browse Stores
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.user-dashboard-page {
    background: #f8f9fa;
    min-height: 100vh;
}

.dashboard-content {
    background: white;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.page-header h2 {
    font-size: 28px;
    font-weight: 700;
    color: #1a1a1a;
}

/* Stats Cards */
.stat-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    display: flex;
    align-items: center;
    gap: 16px;
    height: 100%;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
}

.stat-icon.bg-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.stat-icon.bg-success {
    background: linear-gradient(135deg, #56ccf2 0%, #2f80ed 100%);
}

.stat-icon.bg-warning {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.stat-icon.bg-info {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.stat-info h3 {
    font-size: 32px;
    font-weight: 800;
    color: #1a1a1a;
    margin-bottom: 4px;
}

.stat-info p {
    color: #666;
    font-size: 14px;
    margin: 0;
}

/* Filter Section */
.filter-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 12px;
}

.filter-section .form-label {
    font-weight: 600;
    color: #1a1a1a;
    font-size: 14px;
}

/* Table Styles */
.table-responsive {
    border-radius: 12px;
    overflow: hidden;
}

.table thead th {
    border-bottom: 2px solid #dee2e6;
    font-weight: 700;
    color: #1a1a1a;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table tbody td {
    vertical-align: middle;
    padding: 16px;
}

.store-icon {
    width: 40px;
    height: 40px;
    object-fit: contain;
    border-radius: 6px;
    border: 1px solid #e0e0e0;
    padding: 4px;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state h4 {
    font-size: 24px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 12px;
}

/* Pagination */
.pagination {
    margin-top: 30px;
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

/* Responsive */
@media (max-width: 768px) {
    .dashboard-content {
        padding: 20px;
    }
    
    .stat-card {
        margin-bottom: 16px;
    }
    
    .page-header h2 {
        font-size: 24px;
    }
}
</style>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>
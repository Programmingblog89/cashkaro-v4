<?php ob_start(); ?>

<section class="user-dashboard py-5 bg-light">
    <div class="container">
        <!-- Welcome Banner -->
        <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body text-white p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h3 class="fw-bold mb-2">Welcome back, <?php echo htmlspecialchars($user['name']); ?>! 👋</h3>
                        <p class="mb-0">Track your earnings and explore amazing cashback offers</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="wallet-balance">
                            <p class="mb-1 small">Available Balance</p>
                            <h2 class="fw-bold mb-0">₹<?php echo number_format($user['wallet_balance'], 2); ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-wallet fa-3x text-primary"></i>
                        </div>
                        <h6 class="text-muted mb-2">Wallet Balance</h6>
                        <h3 class="fw-bold text-primary mb-0">₹<?php echo number_format($user['wallet_balance'], 2); ?></h3>
                        <a href="<?= BASE_URL ?>/user/withdrawal" class="btn btn-sm btn-outline-primary mt-3">Withdraw</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-clock fa-3x text-warning"></i>
                        </div>
                        <h6 class="text-muted mb-2">Pending Cashback</h6>
                        <h3 class="fw-bold text-warning mb-0">₹<?php echo number_format($earnings['pending'] ?? 0, 2); ?></h3>
                        <small class="text-muted">Will be confirmed soon</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-check-circle fa-3x text-success"></i>
                        </div>
                        <h6 class="text-muted mb-2">Confirmed Cashback</h6>
                        <h3 class="fw-bold text-success mb-0">₹<?php echo number_format($earnings['confirmed'] ?? 0, 2); ?></h3>
                        <small class="text-muted">Ready to withdraw</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-shopping-cart fa-3x text-info"></i>
                        </div>
                        <h6 class="text-muted mb-2">Total Transactions</h6>
                        <h3 class="fw-bold text-info mb-0"><?php echo $stats['total_transactions'] ?? 0; ?></h3>
                        <a href="<?= BASE_URL ?>/user/transactions" class="btn btn-sm btn-outline-info mt-3">View All</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Recent Transactions -->
            <div class="col-md-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0">Recent Transactions</h5>
                            <a href="<?= BASE_URL ?>/user/transactions" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <?php if (!empty($recentTransactions)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Store</th>
                                        <th>Order Amount</th>
                                        <th>Cashback</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentTransactions as $transaction): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <?php if ($transaction['store_logo']): ?>
                                                <img src="<?= BASE_URL ?>/public/uploads/stores/<?php echo $transaction['store_logo']; ?>" 
                                                     alt="<?php echo htmlspecialchars($transaction['store_name']); ?>"
                                                     class="me-2" style="height: 30px;">
                                                <?php endif; ?>
                                                <span><?php echo htmlspecialchars($transaction['store_name']); ?></span>
                                            </div>
                                        </td>
                                        <td>₹<?php echo number_format($transaction['order_amount'], 2); ?></td>
                                        <td class="fw-bold text-success">₹<?php echo number_format($transaction['cashback_amount'], 2); ?></td>
                                        <td>
                                            <?php
                                            $statusClass = [
                                                'pending' => 'warning',
                                                'confirmed' => 'success',
                                                'cancelled' => 'danger',
                                                'paid' => 'info'
                                            ];
                                            $class = $statusClass[$transaction['cashback_status']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?php echo $class; ?>">
                                                <?php echo ucfirst($transaction['cashback_status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($transaction['created_at'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No transactions yet. Start shopping to earn cashback!</p>
                            <a href="<?= BASE_URL ?>/stores" class="btn btn-primary">Browse Stores</a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Earnings Overview Chart -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="fw-bold mb-0">Earnings Overview</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="earningsChart" height="100"></canvas>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-md-4">
                <!-- Quick Actions -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0">
                        <h6 class="fw-bold mb-0">Quick Actions</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="<?= BASE_URL ?>/stores" class="btn btn-outline-primary">
                                <i class="fas fa-shopping-bag"></i> Browse Stores
                            </a>
                            <a href="<?= BASE_URL ?>/offers" class="btn btn-outline-success">
                                <i class="fas fa-tags"></i> View Offers
                            </a>
                            <a href="<?= BASE_URL ?>/user/referral" class="btn btn-outline-warning">
                                <i class="fas fa-users"></i> Refer & Earn
                            </a>
                            <a href="<?= BASE_URL ?>/user/withdrawal" class="btn btn-outline-danger">
                                <i class="fas fa-money-bill"></i> Withdraw Money
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Referral Card -->
                <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="card-body text-white">
                        <h6 class="fw-bold mb-3">Refer Friends & Earn</h6>
                        <p class="small mb-3">Share your referral code and earn ₹100 for each friend who signs up!</p>
                        <div class="referral-code bg-white text-dark p-2 rounded text-center mb-3">
                            <code class="fw-bold fs-5"><?php echo htmlspecialchars($user['referral_code']); ?></code>
                        </div>
                        <a href="<?= BASE_URL ?>/user/referral" class="btn btn-light w-100">
                            <i class="fas fa-share-alt"></i> Share Now
                        </a>
                    </div>
                </div>

                <!-- Profile Completion -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Profile Completion</h6>
                        <div class="progress mb-3" style="height: 25px;">
                            <?php 
                            $completion = 60;
                            if ($user['phone']) $completion += 20;
                            if ($user['email_verified']) $completion += 20;
                            ?>
                            <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $completion; ?>%">
                                <?php echo $completion; ?>%
                            </div>
                        </div>
                        <ul class="list-unstyled small mb-0">
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success"></i> Basic Info Added
                            </li>
                            <?php if ($user['phone']): ?>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success"></i> Phone Verified
                            </li>
                            <?php else: ?>
                            <li class="mb-2">
                                <i class="fas fa-times-circle text-danger"></i> Phone Not Added
                            </li>
                            <?php endif; ?>
                            <?php if ($user['email_verified']): ?>
                            <li class="mb-0">
                                <i class="fas fa-check-circle text-success"></i> Email Verified
                            </li>
                            <?php else: ?>
                            <li class="mb-0">
                                <i class="fas fa-times-circle text-danger"></i> Email Not Verified
                            </li>
                            <?php endif; ?>
                        </ul>
                        <a href="<?= BASE_URL ?>/user/profile" class="btn btn-sm btn-outline-primary w-100 mt-3">Complete Profile</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Earnings Chart
const ctx = document.getElementById('earningsChart').getContext('2d');
const earningsChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
            label: 'Cashback Earned',
            data: [120, 190, 300, 500, 420, 650],
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₹' + value;
                    }
                }
            }
        }
    }
});
</script>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>
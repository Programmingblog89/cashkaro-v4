<?php ob_start(); ?>

<section class="user-transactions py-5 bg-light">
    <div class="container">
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
                            <a href="<?= BASE_URL ?>/user/transactions" class="list-group-item list-group-item-action active">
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
                            <a href="<?= BASE_URL ?>/user/click-history" class="list-group-item list-group-item-action">
                                <i class="fas fa-history"></i> Click History
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="fw-bold mb-0">My Transactions</h4>
                            
                            <!-- Filter Buttons -->
                            <div class="btn-group" role="group">
                                <a href="<?= BASE_URL ?>/user/transactions" class="btn btn-sm <?php echo $selectedStatus === 'all' ? 'btn-primary' : 'btn-outline-primary'; ?>">
                                    All
                                </a>
                                <a href="<?= BASE_URL ?>/user/transactions?status=pending" class="btn btn-sm <?php echo $selectedStatus === 'pending' ? 'btn-warning' : 'btn-outline-warning'; ?>">
                                    Pending
                                </a>
                                <a href="<?= BASE_URL ?>/user/transactions?status=confirmed" class="btn btn-sm <?php echo $selectedStatus === 'confirmed' ? 'btn-success' : 'btn-outline-success'; ?>">
                                    Confirmed
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <?php if (!empty($transactions)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Transaction ID</th>
                                        <th>Store</th>
                                        <th>Order Amount</th>
                                        <th>Cashback</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($transactions as $transaction): ?>
                                    <tr>
                                        <td><code>#<?php echo str_pad($transaction['id'], 6, '0', STR_PAD_LEFT); ?></code></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <?php if ($transaction['store_logo']): ?>
                                                <img src="<?= BASE_URL ?>/public/uploads/stores/<?php echo $transaction['store_logo']; ?>" 
                                                     alt="<?php echo htmlspecialchars($transaction['store_name']); ?>"
                                                     class="me-2" style="height: 30px;">
                                                <?php endif; ?>
                                                <span class="fw-bold"><?php echo htmlspecialchars($transaction['store_name']); ?></span>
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
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#transactionModal<?php echo $transaction['id']; ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Transaction Detail Modal -->
                                    <div class="modal fade" id="transactionModal<?php echo $transaction['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Transaction Details</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <dl class="row">
                                                        <dt class="col-sm-4">Transaction ID:</dt>
                                                        <dd class="col-sm-8"><code>#<?php echo str_pad($transaction['id'], 6, '0', STR_PAD_LEFT); ?></code></dd>
                                                        
                                                        <dt class="col-sm-4">Store:</dt>
                                                        <dd class="col-sm-8"><?php echo htmlspecialchars($transaction['store_name']); ?></dd>
                                                        
                                                        <dt class="col-sm-4">Order Amount:</dt>
                                                        <dd class="col-sm-8">₹<?php echo number_format($transaction['order_amount'], 2); ?></dd>
                                                        
                                                        <dt class="col-sm-4">Cashback Amount:</dt>
                                                        <dd class="col-sm-8 text-success fw-bold">₹<?php echo number_format($transaction['cashback_amount'], 2); ?></dd>
                                                        
                                                        <dt class="col-sm-4">Status:</dt>
                                                        <dd class="col-sm-8">
                                                            <span class="badge bg-<?php echo $class; ?>">
                                                                <?php echo ucfirst($transaction['cashback_status']); ?>
                                                            </span>
                                                        </dd>
                                                        
                                                        <dt class="col-sm-4">Transaction Date:</dt>
                                                        <dd class="col-sm-8"><?php echo date('M d, Y h:i A', strtotime($transaction['created_at'])); ?></dd>
                                                        
                                                        <?php if ($transaction['confirmation_date']): ?>
                                                        <dt class="col-sm-4">Confirmed Date:</dt>
                                                        <dd class="col-sm-8"><?php echo date('M d, Y', strtotime($transaction['confirmation_date'])); ?></dd>
                                                        <?php endif; ?>
                                                    </dl>
                                                    
                                                    <?php if ($transaction['notes']): ?>
                                                    <div class="alert alert-info">
                                                        <strong>Note:</strong> <?php echo htmlspecialchars($transaction['notes']); ?>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-receipt fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">No Transactions Found</h5>
                            <p class="text-muted">Start shopping through our stores to earn cashback!</p>
                            <a href="<?= BASE_URL ?>/stores" class="btn btn-primary">Browse Stores</a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Info Cards -->
                <div class="row g-3 mt-3">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm text-center">
                            <div class="card-body">
                                <i class="fas fa-info-circle fa-2x text-primary mb-2"></i>
                                <h6 class="fw-bold">Pending Cashback</h6>
                                <p class="small text-muted mb-0">Cashback confirmation takes 45-90 days depending on the store policy</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm text-center">
                            <div class="card-body">
                                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                <h6 class="fw-bold">Confirmed Cashback</h6>
                                <p class="small text-muted mb-0">Your cashback is confirmed and added to your wallet balance</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm text-center">
                            <div class="card-body">
                                <i class="fas fa-times-circle fa-2x text-danger mb-2"></i>
                                <h6 class="fw-bold">Cancelled</h6>
                                <p class="small text-muted mb-0">Cashback was cancelled due to order return or cancellation</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>
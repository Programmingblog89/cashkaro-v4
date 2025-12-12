<?php ob_start(); ?>

<div class="admin-transactions">
    <?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">All Transactions</h5>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" id="filterStatus" onchange="filterTransactions()">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="paid">Paid</option>
                    </select>
                    <button class="btn btn-sm btn-outline-primary" onclick="exportTransactions()">
                        <i class="fas fa-download"></i> Export
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 data-table">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Store</th>
                            <th>Order ID</th>
                            <th>Order Amount</th>
                            <th>Cashback</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($transactions)): ?>
                            <?php foreach ($transactions as $transaction): ?>
                            <tr>
                                <td>#<?php echo str_pad($transaction['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($transaction['user_name']); ?></strong>
                                    <br><small class="text-muted"><?php echo htmlspecialchars($transaction['user_email']); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($transaction['store_name']); ?></td>
                                <td>
                                    <?php if ($transaction['order_id']): ?>
                                    <code><?php echo htmlspecialchars($transaction['order_id']); ?></code>
                                    <?php else: ?>
                                    <span class="text-muted">-</span>
                                    <?php endif; ?>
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
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-info" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#transactionModal<?php echo $transaction['id']; ?>"
                                                title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-primary" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#statusModal<?php echo $transaction['id']; ?>"
                                                title="Update Status">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form method="POST" action="/admin/transaction/delete/<?php echo $transaction['id']; ?>" 
                                              style="display: inline;" 
                                              onsubmit="return confirm('Are you sure you want to delete this transaction?');">
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Transaction Detail Modal -->
                            <div class="modal fade" id="transactionModal<?php echo $transaction['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Transaction Details #<?php echo str_pad($transaction['id'], 6, '0', STR_PAD_LEFT); ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">User Information</label>
                                                    <p class="mb-1">Name: <?php echo htmlspecialchars($transaction['user_name']); ?></p>
                                                    <p class="mb-0">Email: <?php echo htmlspecialchars($transaction['user_email']); ?></p>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">Store Information</label>
                                                    <p class="mb-0"><?php echo htmlspecialchars($transaction['store_name']); ?></p>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">Order Amount</label>
                                                    <p class="mb-0">₹<?php echo number_format($transaction['order_amount'], 2); ?></p>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">Cashback Amount</label>
                                                    <p class="mb-0 text-success fw-bold">₹<?php echo number_format($transaction['cashback_amount'], 2); ?></p>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">Transaction Date</label>
                                                    <p class="mb-0"><?php echo date('M d, Y h:i A', strtotime($transaction['created_at'])); ?></p>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">Status</label>
                                                    <p class="mb-0">
                                                        <span class="badge bg-<?php echo $class; ?>">
                                                            <?php echo ucfirst($transaction['cashback_status']); ?>
                                                        </span>
                                                    </p>
                                                </div>
                                                <?php if ($transaction['confirmation_date']): ?>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">Confirmation Date</label>
                                                    <p class="mb-0"><?php echo date('M d, Y', strtotime($transaction['confirmation_date'])); ?></p>
                                                </div>
                                                <?php endif; ?>
                                                <?php if ($transaction['notes']): ?>
                                                <div class="col-12 mb-3">
                                                    <label class="form-label fw-bold">Notes</label>
                                                    <p class="mb-0"><?php echo htmlspecialchars($transaction['notes']); ?></p>
                                                </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Status Update Modal -->
                            <div class="modal fade" id="statusModal<?php echo $transaction['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" action="/admin/transaction/status/<?php echo $transaction['id']; ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Update Transaction Status</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="status<?php echo $transaction['id']; ?>" class="form-label">Status</label>
                                                    <select class="form-select" id="status<?php echo $transaction['id']; ?>" name="status" required>
                                                        <option value="pending" <?php echo $transaction['cashback_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                        <option value="confirmed" <?php echo $transaction['cashback_status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                                        <option value="cancelled" <?php echo $transaction['cashback_status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                        <option value="paid" <?php echo $transaction['cashback_status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="notes<?php echo $transaction['id']; ?>" class="form-label">Notes (Optional)</label>
                                                    <textarea class="form-control" id="notes<?php echo $transaction['id']; ?>" name="notes" rows="3"><?php echo htmlspecialchars($transaction['notes'] ?? ''); ?></textarea>
                                                </div>
                                                <div class="alert alert-info">
                                                    <small>
                                                        <strong>Note:</strong> Changing status to "Confirmed" will add the cashback amount to user's wallet.
                                                    </small>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Update Status</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">No transactions found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function filterTransactions() {
    const status = document.getElementById('filterStatus').value;
    const table = document.querySelector('.data-table');
    const rows = table.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        if (!status) {
            row.style.display = '';
            return;
        }
        
        const statusBadge = row.querySelector('.badge');
        if (statusBadge && statusBadge.textContent.toLowerCase().includes(status.toLowerCase())) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function exportTransactions() {
    alert('Export functionality - Implement CSV export here');
}
</script>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/admin.php';
?>
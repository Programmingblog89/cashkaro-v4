<?php ob_start(); ?>

<div class="admin-withdrawals">
    <?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Withdrawal Requests</h5>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" id="filterStatus" onchange="filterWithdrawals()">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="completed">Completed</option>
                        <option value="rejected">Rejected</option>
                    </select>
                    <button class="btn btn-sm btn-outline-primary" onclick="exportWithdrawals()">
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
                            <th>Amount</th>
                            <th>Payment Method</th>
                            <th>Status</th>
                            <th>Request Date</th>
                            <th>Processed Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($withdrawals)): ?>
                            <?php foreach ($withdrawals as $withdrawal): ?>
                            <tr>
                                <td>#<?php echo str_pad($withdrawal['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($withdrawal['user_name']); ?></strong>
                                    <br><small class="text-muted"><?php echo htmlspecialchars($withdrawal['user_email']); ?></small>
                                </td>
                                <td class="fw-bold text-success">₹<?php echo number_format($withdrawal['amount'], 2); ?></td>
                                <td>
                                    <?php
                                    $methodIcons = [
                                        'bank_transfer' => 'fa-university',
                                        'paytm' => 'fa-mobile-alt',
                                        'upi' => 'fa-qrcode',
                                        'paypal' => 'fa-paypal'
                                    ];
                                    $icon = $methodIcons[$withdrawal['payment_method']] ?? 'fa-money-bill';
                                    ?>
                                    <i class="fas <?php echo $icon; ?>"></i>
                                    <?php echo ucwords(str_replace('_', ' ', $withdrawal['payment_method'])); ?>
                                </td>
                                <td>
                                    <?php
                                    $statusClass = [
                                        'pending' => 'warning',
                                        'processing' => 'info',
                                        'completed' => 'success',
                                        'rejected' => 'danger'
                                    ];
                                    $class = $statusClass[$withdrawal['status']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?php echo $class; ?>">
                                        <?php echo ucfirst($withdrawal['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($withdrawal['created_at'])); ?></td>
                                <td>
                                    <?php if ($withdrawal['processed_at']): ?>
                                    <?php echo date('M d, Y', strtotime($withdrawal['processed_at'])); ?>
                                    <?php else: ?>
                                    <span class="text-muted">Not processed</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-info" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#withdrawalModal<?php echo $withdrawal['id']; ?>"
                                                title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <?php if ($withdrawal['status'] == 'pending' || $withdrawal['status'] == 'processing'): ?>
                                        <button class="btn btn-sm btn-primary" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#statusModal<?php echo $withdrawal['id']; ?>"
                                                title="Update Status">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <?php endif; ?>
                                        <form method="POST" action="/admin/withdrawal/delete/<?php echo $withdrawal['id']; ?>" 
                                              style="display: inline;" 
                                              onsubmit="return confirm('Are you sure you want to delete this withdrawal request?');">
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Withdrawal Detail Modal -->
                            <div class="modal fade" id="withdrawalModal<?php echo $withdrawal['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Withdrawal Details #<?php echo str_pad($withdrawal['id'], 6, '0', STR_PAD_LEFT); ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">User Information</label>
                                                    <p class="mb-1">Name: <?php echo htmlspecialchars($withdrawal['user_name']); ?></p>
                                                    <p class="mb-0">Email: <?php echo htmlspecialchars($withdrawal['user_email']); ?></p>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">Withdrawal Amount</label>
                                                    <p class="mb-0 text-success fw-bold fs-4">₹<?php echo number_format($withdrawal['amount'], 2); ?></p>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">Payment Method</label>
                                                    <p class="mb-0"><?php echo ucwords(str_replace('_', ' ', $withdrawal['payment_method'])); ?></p>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">Status</label>
                                                    <p class="mb-0">
                                                        <span class="badge bg-<?php echo $class; ?>">
                                                            <?php echo ucfirst($withdrawal['status']); ?>
                                                        </span>
                                                    </p>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <label class="form-label fw-bold">Payment Details</label>
                                                    <div class="alert alert-secondary">
                                                        <pre class="mb-0"><?php echo htmlspecialchars($withdrawal['payment_details']); ?></pre>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">Request Date</label>
                                                    <p class="mb-0"><?php echo date('M d, Y h:i A', strtotime($withdrawal['created_at'])); ?></p>
                                                </div>
                                                <?php if ($withdrawal['processed_at']): ?>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">Processed Date</label>
                                                    <p class="mb-0"><?php echo date('M d, Y h:i A', strtotime($withdrawal['processed_at'])); ?></p>
                                                </div>
                                                <?php endif; ?>
                                                <?php if ($withdrawal['remarks']): ?>
                                                <div class="col-12 mb-3">
                                                    <label class="form-label fw-bold">Remarks</label>
                                                    <div class="alert alert-info">
                                                        <?php echo htmlspecialchars($withdrawal['remarks']); ?>
                                                    </div>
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
                            <div class="modal fade" id="statusModal<?php echo $withdrawal['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" action="/admin/withdrawal/status/<?php echo $withdrawal['id']; ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Update Withdrawal Status</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="alert alert-warning">
                                                    <strong>Withdrawal Amount:</strong> ₹<?php echo number_format($withdrawal['amount'], 2); ?>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="status<?php echo $withdrawal['id']; ?>" class="form-label">Status *</label>
                                                    <select class="form-select" id="status<?php echo $withdrawal['id']; ?>" name="status" required>
                                                        <option value="pending" <?php echo $withdrawal['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                        <option value="processing" <?php echo $withdrawal['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                                        <option value="completed" <?php echo $withdrawal['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                        <option value="rejected" <?php echo $withdrawal['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="remarks<?php echo $withdrawal['id']; ?>" class="form-label">Remarks</label>
                                                    <textarea class="form-control" id="remarks<?php echo $withdrawal['id']; ?>" name="remarks" rows="3"><?php echo htmlspecialchars($withdrawal['remarks'] ?? ''); ?></textarea>
                                                </div>

                                                <div class="alert alert-info">
                                                    <small>
                                                        <strong>Important:</strong><br>
                                                        - "Completed" status will deduct the amount from user's wallet.<br>
                                                        - "Rejected" status will keep the amount in user's wallet.<br>
                                                        - Make sure to process the payment before marking as completed.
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
                                <td colspan="8" class="text-center py-4 text-muted">No withdrawal requests found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                    <h5 class="fw-bold">
                        <?php
                        $pendingCount = 0;
                        $pendingAmount = 0;
                        foreach ($withdrawals as $w) {
                            if ($w['status'] == 'pending') {
                                $pendingCount++;
                                $pendingAmount += $w['amount'];
                            }
                        }
                        echo $pendingCount;
                        ?>
                    </h5>
                    <p class="mb-0 text-muted small">Pending Requests</p>
                    <p class="mb-0 fw-bold text-warning">₹<?php echo number_format($pendingAmount, 2); ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-spinner fa-2x text-info mb-2"></i>
                    <h5 class="fw-bold">
                        <?php
                        $processingCount = 0;
                        $processingAmount = 0;
                        foreach ($withdrawals as $w) {
                            if ($w['status'] == 'processing') {
                                $processingCount++;
                                $processingAmount += $w['amount'];
                            }
                        }
                        echo $processingCount;
                        ?>
                    </h5>
                    <p class="mb-0 text-muted small">Processing</p>
                    <p class="mb-0 fw-bold text-info">₹<?php echo number_format($processingAmount, 2); ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                    <h5 class="fw-bold">
                        <?php
                        $completedCount = 0;
                        $completedAmount = 0;
                        foreach ($withdrawals as $w) {
                            if ($w['status'] == 'completed') {
                                $completedCount++;
                                $completedAmount += $w['amount'];
                            }
                        }
                        echo $completedCount;
                        ?>
                    </h5>
                    <p class="mb-0 text-muted small">Completed</p>
                    <p class="mb-0 fw-bold text-success">₹<?php echo number_format($completedAmount, 2); ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-times-circle fa-2x text-danger mb-2"></i>
                    <h5 class="fw-bold">
                        <?php
                        $rejectedCount = 0;
                        $rejectedAmount = 0;
                        foreach ($withdrawals as $w) {
                            if ($w['status'] == 'rejected') {
                                $rejectedCount++;
                                $rejectedAmount += $w['amount'];
                            }
                        }
                        echo $rejectedCount;
                        ?>
                    </h5>
                    <p class="mb-0 text-muted small">Rejected</p>
                    <p class="mb-0 fw-bold text-danger">₹<?php echo number_format($rejectedAmount, 2); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function filterWithdrawals() {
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

function exportWithdrawals() {
    alert('Export functionality - Implement CSV export here');
}
</script>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/admin.php';
?>
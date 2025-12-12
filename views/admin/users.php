<?php ob_start(); ?>

<div class="admin-users">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">All Users</h5>
                <div class="d-flex gap-2">
                    <input type="text" class="form-control form-control-sm" placeholder="Search users..." id="searchUsers">
                    <button class="btn btn-sm btn-outline-primary" onclick="exportUsers()">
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
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Wallet Balance</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($users)): ?>
                            <?php foreach ($users as $singleUser): ?>
                            <tr>
                                <td><?php echo $singleUser['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($singleUser['name']); ?></strong>
                                    <?php if ($singleUser['email_verified']): ?>
                                    <i class="fas fa-check-circle text-success" data-bs-toggle="tooltip" title="Verified"></i>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($singleUser['email']); ?></td>
                                <td><?php echo htmlspecialchars($singleUser['phone'] ?? '-'); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $singleUser['role'] == 'admin' ? 'danger' : 'primary'; ?>">
                                        <?php echo ucfirst($singleUser['role']); ?>
                                    </span>
                                </td>
                                <td>₹<?php echo number_format($singleUser['wallet_balance'], 2); ?></td>
                                <td>
                                    <?php
                                    $statusClass = [
                                        'active' => 'success',
                                        'inactive' => 'warning',
                                        'blocked' => 'danger'
                                    ];
                                    $class = $statusClass[$singleUser['status']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?php echo $class; ?>">
                                        <?php echo ucfirst($singleUser['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($singleUser['created_at'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="/admin/user/edit/<?php echo $singleUser['id']; ?>" 
                                           class="btn btn-sm btn-primary" 
                                           data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <?php if ($singleUser['role'] != 'admin'): ?>
                                        <form method="POST" action="/admin/user/delete/<?php echo $singleUser['id']; ?>" 
                                              style="display: inline;" 
                                              onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            <button type="submit" class="btn btn-sm btn-danger" 
                                                    data-bs-toggle="tooltip" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">No users found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function exportUsers() {
    alert('Export functionality - Implement CSV export here');
}
</script>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/admin.php';
?>
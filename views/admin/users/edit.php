<?php ob_start(); ?>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit User: <?php echo htmlspecialchars($editUser['name']); ?></h5>
                    <a href="/admin/users" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Users
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="/admin/user/edit/<?php echo $editUser['id']; ?>" class="admin-form">
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo htmlspecialchars($editUser['name']); ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($editUser['email']); ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars($editUser['phone'] ?? ''); ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="password" name="password">
                            <small class="text-muted">Leave empty to keep current password</small>
                        </div>

                        <!-- Role & Status -->
                        <div class="col-md-6 mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="role" name="role">
                                <option value="user" <?php echo $editUser['role'] == 'user' ? 'selected' : ''; ?>>User</option>
                                <option value="admin" <?php echo $editUser['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                <option value="designer" <?php echo $editUser['role'] == 'designer' ? 'selected' : ''; ?>>Designer</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="active" <?php echo $editUser['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $editUser['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                <option value="blocked" <?php echo $editUser['status'] == 'blocked' ? 'selected' : ''; ?>>Blocked</option>
                            </select>
                        </div>

                        <!-- Financial Information -->
                        <div class="col-md-4 mb-3">
                            <label for="wallet_balance" class="form-label">Wallet Balance (₹)</label>
                            <input type="number" class="form-control" id="wallet_balance" name="wallet_balance" 
                                   step="0.01" value="<?php echo $editUser['wallet_balance']; ?>">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="total_cashback_earned" class="form-label">Total Earned (₹)</label>
                            <input type="number" class="form-control" id="total_cashback_earned" name="total_cashback_earned" 
                                   step="0.01" value="<?php echo $editUser['total_cashback_earned']; ?>">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="total_cashback_redeemed" class="form-label">Total Redeemed (₹)</label>
                            <input type="number" class="form-control" id="total_cashback_redeemed" name="total_cashback_redeemed" 
                                   step="0.01" value="<?php echo $editUser['total_cashback_redeemed']; ?>">
                        </div>

                        <!-- Read-only Information -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Referral Code</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($editUser['referral_code']); ?>" readonly>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Joined Date</label>
                            <input type="text" class="form-control" value="<?php echo date('M d, Y', strtotime($editUser['created_at'])); ?>" readonly>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <form method="POST" action="/admin/user/delete/<?php echo $editUser['id']; ?>" 
                              onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Delete User
                            </button>
                        </form>

                        <div class="d-flex gap-2">
                            <a href="/admin/users" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update User
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.php';
?>
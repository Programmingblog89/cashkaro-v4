<?php ob_start(); ?>

<section class="user-profile py-5 bg-light">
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
                            <a href="<?= BASE_URL ?>/user/transactions" class="list-group-item list-group-item-action">
                                <i class="fas fa-exchange-alt"></i> Transactions
                            </a>
                            <a href="<?= BASE_URL ?>/user/withdrawal" class="list-group-item list-group-item-action">
                                <i class="fas fa-money-bill"></i> Withdrawals
                            </a>
                            <a href="<?= BASE_URL ?>/user/referral" class="list-group-item list-group-item-action">
                                <i class="fas fa-users"></i> Refer & Earn
                            </a>
                            <a href="<?= BASE_URL ?>/user/profile" class="list-group-item list-group-item-action active">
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
                <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <!-- Profile Information -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0">
                        <h5 class="fw-bold mb-0">Profile Information</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="<?= BASE_URL ?>/user/profile" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="<?php echo htmlspecialchars($user['name']); ?>" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" 
                                           value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                                    <small class="text-muted">Email cannot be changed</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" 
                                           value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Referral Code</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" 
                                               value="<?php echo htmlspecialchars($user['referral_code']); ?>" readonly>
                                        <button class="btn btn-outline-secondary" type="button" 
                                                onclick="copyReferralCode('<?php echo htmlspecialchars($user['referral_code']); ?>')">
                                            <i class="fas fa-copy"></i> Copy
                                        </button>
                                    </div>
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="profile_image" class="form-label">Profile Picture</label>
                                    <input type="file" class="form-control" id="profile_image" name="profile_image" accept="image/*">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Profile
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Account Stats -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0">
                        <h5 class="fw-bold mb-0">Account Statistics</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="stat-box p-3">
                                    <h4 class="text-primary fw-bold">₹<?php echo number_format($user['total_cashback_earned'], 2); ?></h4>
                                    <p class="text-muted mb-0 small">Total Earned</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-box p-3">
                                    <h4 class="text-success fw-bold">₹<?php echo number_format($user['wallet_balance'], 2); ?></h4>
                                    <p class="text-muted mb-0 small">Wallet Balance</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-box p-3">
                                    <h4 class="text-warning fw-bold">₹<?php echo number_format($user['total_cashback_redeemed'], 2); ?></h4>
                                    <p class="text-muted mb-0 small">Total Withdrawn</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-box p-3">
                                    <h4 class="text-info fw-bold"><?php echo date('M Y', strtotime($user['created_at'])); ?></h4>
                                    <p class="text-muted mb-0 small">Member Since</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Change Password -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="fw-bold mb-0">Change Password</h5>
                    </div>
                    <div class="card-body">
                        <form id="changePasswordForm">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="current_password" class="form-label">Current Password</label>
                                    <input type="password" class="form-control" id="current_password" name="current_password" required>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="new_password" class="form-label">New Password</label>
                                    <input type="password" class="form-control" id="new_password" name="new_password" required minlength="6">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="confirm_new_password" class="form-label">Confirm New Password</label>
                                    <input type="password" class="form-control" id="confirm_new_password" name="confirm_new_password" required minlength="6">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-key"></i> Change Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function copyReferralCode(code) {
    navigator.clipboard.writeText(code);
    alert('Referral code copied to clipboard!');
}

document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('confirm_new_password').value;
    
    if (newPassword !== confirmPassword) {
        alert('New passwords do not match!');
        return;
    }
    
    // Submit form via AJAX or regular form submission
    alert('Password change functionality to be implemented');
});
</script>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>
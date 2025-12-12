<?php ob_start(); ?>

<div class="admin-settings">
    <?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="row">
        <!-- General Settings -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="fw-bold mb-0">General Settings</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="/admin/settings/update">
                        <div class="mb-3">
                            <label for="site_name" class="form-label">Site Name</label>
                            <input type="text" class="form-control" id="site_name" name="site_name" 
                                   value="<?php echo htmlspecialchars($settings['site_name'] ?? 'CashKaro Clone'); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="site_email" class="form-label">Site Email</label>
                            <input type="email" class="form-control" id="site_email" name="site_email" 
                                   value="<?php echo htmlspecialchars($settings['site_email'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="site_phone" class="form-label">Site Phone</label>
                            <input type="text" class="form-control" id="site_phone" name="site_phone" 
                                   value="<?php echo htmlspecialchars($settings['site_phone'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="site_description" class="form-label">Site Description</label>
                            <textarea class="form-control" id="site_description" name="site_description" rows="3"><?php echo htmlspecialchars($settings['site_description'] ?? ''); ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Cashback Settings -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="fw-bold mb-0">Cashback Settings</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="/admin/settings/update">
                        <div class="mb-3">
                            <label for="min_withdrawal" class="form-label">Minimum Withdrawal Amount (₹)</label>
                            <input type="number" class="form-control" id="min_withdrawal" name="min_withdrawal" 
                                   step="0.01" value="<?php echo htmlspecialchars($settings['min_withdrawal'] ?? '500'); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="max_withdrawal" class="form-label">Maximum Withdrawal Amount (₹)</label>
                            <input type="number" class="form-control" id="max_withdrawal" name="max_withdrawal" 
                                   step="0.01" value="<?php echo htmlspecialchars($settings['max_withdrawal'] ?? '50000'); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="referral_bonus" class="form-label">Referral Bonus (₹)</label>
                            <input type="number" class="form-control" id="referral_bonus" name="referral_bonus" 
                                   step="0.01" value="<?php echo htmlspecialchars($settings['referral_bonus'] ?? '100'); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="cashback_days" class="form-label">Cashback Confirmation Days</label>
                            <input type="number" class="form-control" id="cashback_days" name="cashback_days" 
                                   value="<?php echo htmlspecialchars($settings['cashback_days'] ?? '45'); ?>">
                            <small class="text-muted">Number of days for cashback to be confirmed</small>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Email Settings -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="fw-bold mb-0">Email Settings</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="/admin/settings/update">
                        <div class="mb-3">
                            <label for="smtp_host" class="form-label">SMTP Host</label>
                            <input type="text" class="form-control" id="smtp_host" name="smtp_host" 
                                   value="<?php echo htmlspecialchars($settings['smtp_host'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="smtp_port" class="form-label">SMTP Port</label>
                            <input type="text" class="form-control" id="smtp_port" name="smtp_port" 
                                   value="<?php echo htmlspecialchars($settings['smtp_port'] ?? '587'); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="smtp_username" class="form-label">SMTP Username</label>
                            <input type="text" class="form-control" id="smtp_username" name="smtp_username" 
                                   value="<?php echo htmlspecialchars($settings['smtp_username'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="smtp_password" class="form-label">SMTP Password</label>
                            <input type="password" class="form-control" id="smtp_password" name="smtp_password" 
                                   placeholder="Enter to change">
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Social Media Settings -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="fw-bold mb-0">Social Media Links</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="/admin/settings/update">
                        <div class="mb-3">
                            <label for="facebook_url" class="form-label">Facebook URL</label>
                            <input type="url" class="form-control" id="facebook_url" name="facebook_url" 
                                   value="<?php echo htmlspecialchars($settings['facebook_url'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="twitter_url" class="form-label">Twitter URL</label>
                            <input type="url" class="form-control" id="twitter_url" name="twitter_url" 
                                   value="<?php echo htmlspecialchars($settings['twitter_url'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="instagram_url" class="form-label">Instagram URL</label>
                            <input type="url" class="form-control" id="instagram_url" name="instagram_url" 
                                   value="<?php echo htmlspecialchars($settings['instagram_url'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="youtube_url" class="form-label">YouTube URL</label>
                            <input type="url" class="form-control" id="youtube_url" name="youtube_url" 
                                   value="<?php echo htmlspecialchars($settings['youtube_url'] ?? ''); ?>">
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/admin.php';
?>
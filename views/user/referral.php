<?php ob_start(); ?>

<section class="user-referral py-5 bg-light">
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
                            <a href="<?= BASE_URL ?>/user/referral" class="list-group-item list-group-item-action active">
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
                <!-- Referral Banner -->
                <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="card-body text-white p-5 text-center">
                        <i class="fas fa-gift fa-4x mb-3 opacity-75"></i>
                        <h2 class="fw-bold mb-3">Refer Friends & Earn ₹100 Each</h2>
                        <p class="lead mb-4">Share your referral code with friends and earn ₹100 bonus when they sign up and make their first purchase!</p>
                        
                        <div class="referral-code-box bg-white text-dark p-4 rounded d-inline-block">
                            <p class="mb-2 small text-muted">Your Referral Code</p>
                            <h3 class="fw-bold mb-3"><?php echo htmlspecialchars($user['referral_code']); ?></h3>
                            <button class="btn btn-primary" onclick="copyReferralCode('<?php echo htmlspecialchars($user['referral_code']); ?>')">
                                <i class="fas fa-copy"></i> Copy Code
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Referral Stats -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm text-center">
                            <div class="card-body">
                                <i class="fas fa-users fa-3x text-primary mb-3"></i>
                                <h3 class="fw-bold text-primary"><?php echo $referralStats['total_referrals'] ?? 0; ?></h3>
                                <p class="text-muted mb-0">Total Referrals</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm text-center">
                            <div class="card-body">
                                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                <h3 class="fw-bold text-success">0</h3>
                                <p class="text-muted mb-0">Successful Referrals</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm text-center">
                            <div class="card-body">
                                <i class="fas fa-wallet fa-3x text-warning mb-3"></i>
                                <h3 class="fw-bold text-warning">₹0</h3>
                                <p class="text-muted mb-0">Referral Earnings</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Share Options -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0">
                        <h5 class="fw-bold mb-0">Share Your Referral Link</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <label class="form-label">Your Referral Link</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="referralLink" 
                                       value="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . '/register?ref=' . $user['referral_code']; ?>" readonly>
                                <button class="btn btn-primary" onclick="copyReferralLink()">
                                    <i class="fas fa-copy"></i> Copy Link
                                </button>
                            </div>
                        </div>

                        <div class="share-buttons">
                            <p class="fw-bold mb-3">Share via Social Media:</p>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="#" class="btn btn-facebook" onclick="shareToFacebook()">
                                    <i class="fab fa-facebook-f"></i> Facebook
                                </a>
                                <a href="#" class="btn btn-twitter" onclick="shareToTwitter()">
                                    <i class="fab fa-twitter"></i> Twitter
                                </a>
                                <a href="#" class="btn btn-whatsapp" onclick="shareToWhatsApp()">
                                    <i class="fab fa-whatsapp"></i> WhatsApp
                                </a>
                                <a href="#" class="btn btn-telegram" onclick="shareToTelegram()">
                                    <i class="fab fa-telegram"></i> Telegram
                                </a>
                                <button class="btn btn-secondary" onclick="shareViaEmail()">
                                    <i class="fas fa-envelope"></i> Email
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- How It Works -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0">
                        <h5 class="fw-bold mb-0">How Referral Program Works</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center mb-3">
                                <div class="step-circle bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                     style="width: 80px; height: 80px;">
                                    <i class="fas fa-share-alt fa-2x"></i>
                                </div>
                                <h6 class="fw-bold">1. Share Code</h6>
                                <p class="small text-muted">Share your referral code with friends</p>
                            </div>
                            
                            <div class="col-md-3 text-center mb-3">
                                <div class="step-circle bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                     style="width: 80px; height: 80px;">
                                    <i class="fas fa-user-plus fa-2x"></i>
                                </div>
                                <h6 class="fw-bold">2. Friend Signs Up</h6>
                                <p class="small text-muted">Your friend registers using your code</p>
                            </div>
                            
                            <div class="col-md-3 text-center mb-3">
                                <div class="step-circle bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                     style="width: 80px; height: 80px;">
                                    <i class="fas fa-shopping-cart fa-2x"></i>
                                </div>
                                <h6 class="fw-bold">3. First Purchase</h6>
                                <p class="small text-muted">Friend makes their first purchase</p>
                            </div>
                            
                            <div class="col-md-3 text-center mb-3">
                                <div class="step-circle bg-danger text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                     style="width: 80px; height: 80px;">
                                    <i class="fas fa-gift fa-2x"></i>
                                </div>
                                <h6 class="fw-bold">4. Get Reward</h6>
                                <p class="small text-muted">Both of you get ₹100 bonus!</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Terms & Conditions -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h6 class="fw-bold mb-0">Terms & Conditions</h6>
                    </div>
                    <div class="card-body">
                        <ul class="small mb-0">
                            <li class="mb-2">Referral bonus will be credited after your friend's first successful cashback confirmation</li>
                            <li class="mb-2">Both you and your friend will receive ₹100 bonus each</li>
                            <li class="mb-2">Bonus will be added to your wallet balance</li>
                            <li class="mb-2">There is no limit on the number of friends you can refer</li>
                            <li class="mb-2">Referral bonus cannot be withdrawn immediately, must be combined with earned cashback</li>
                            <li class="mb-0">CashKaro reserves the right to modify or terminate the referral program at any time</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.btn-facebook { background: #3b5998; color: white; }
.btn-facebook:hover { background: #2d4373; color: white; }
.btn-twitter { background: #1da1f2; color: white; }
.btn-twitter:hover { background: #0c85d0; color: white; }
.btn-whatsapp { background: #25d366; color: white; }
.btn-whatsapp:hover { background: #1da851; color: white; }
.btn-telegram { background: #0088cc; color: white; }
.btn-telegram:hover { background: #006699; color: white; }
</style>

<script>
const referralCode = '<?php echo htmlspecialchars($user['referral_code']); ?>';
const referralLink = '<?php echo 'https://' . $_SERVER['HTTP_HOST'] . '/register?ref=' . $user['referral_code']; ?>';
const referralMessage = `Join CashKaro and get cashback on every purchase! Use my referral code: ${referralCode} and get ₹100 bonus. Sign up here: ${referralLink}`;

function copyReferralCode(code) {
    navigator.clipboard.writeText(code);
    alert('Referral code copied to clipboard!');
}

function copyReferralLink() {
    navigator.clipboard.writeText(referralLink);
    alert('Referral link copied to clipboard!');
}

function shareToFacebook() {
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(referralLink)}`, '_blank');
}

function shareToTwitter() {
    window.open(`https://twitter.com/intent/tweet?text=${encodeURIComponent(referralMessage)}`, '_blank');
}

function shareToWhatsApp() {
    window.open(`https://wa.me/?text=${encodeURIComponent(referralMessage)}`, '_blank');
}

function shareToTelegram() {
    window.open(`https://t.me/share/url?url=${encodeURIComponent(referralLink)}&text=${encodeURIComponent(referralMessage)}`, '_blank');
}

function shareViaEmail() {
    window.location.href = `mailto:?subject=Join CashKaro and Earn Cashback&body=${encodeURIComponent(referralMessage)}`;
}
</script>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>
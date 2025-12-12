<?php ob_start(); ?>

<section class="user-withdrawal py-5 bg-light">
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
                            <a href="<?= BASE_URL ?>/user/withdrawal" class="list-group-item list-group-item-action active">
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
                <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <?php if (isset($errors) && !empty($errors)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Errors:</strong>
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <!-- Wallet Balance Card -->
                <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body text-white p-4">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h6 class="mb-2 opacity-75">Available Balance</h6>
                                <h2 class="fw-bold mb-0">₹<?php echo number_format($user['wallet_balance'], 2); ?></h2>
                            </div>
                            <div class="col-md-6 text-end">
                                <i class="fas fa-wallet fa-4x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Withdrawal Form -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0">
                        <h5 class="fw-bold mb-0">Request Withdrawal</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="<?= BASE_URL ?>/user/withdrawal">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="amount" class="form-label">Withdrawal Amount *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="number" class="form-control" id="amount" name="amount" 
                                               min="500" max="<?php echo $user['wallet_balance']; ?>" 
                                               step="0.01" required placeholder="Enter amount">
                                    </div>
                                    <small class="text-muted">Minimum withdrawal: ₹500</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="payment_method" class="form-label">Payment Method *</label>
                                    <select class="form-select" id="payment_method" name="payment_method" required>
                                        <option value="">Select Payment Method</option>
                                        <option value="bank_transfer">Bank Transfer</option>
                                        <option value="paytm">Paytm</option>
                                        <option value="upi">UPI</option>
                                        <option value="paypal">PayPal</option>
                                    </select>
                                </div>

                                <div class="col-12 mb-3" id="paymentDetailsSection" style="display: none;">
                                    <label for="payment_details" class="form-label">Payment Details *</label>
                                    <textarea class="form-control" id="payment_details" name="payment_details" 
                                              rows="4" placeholder="Enter payment details"></textarea>
                                    <small class="text-muted" id="paymentHint"></small>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane"></i> Submit Withdrawal Request
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Withdrawal Info -->
                <div class="card border-0 shadow-sm mb-4 border-start border-info border-5">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-info-circle text-info"></i> Withdrawal Information
                        </h6>
                        <ul class="mb-0">
                            <li class="mb-2">Minimum withdrawal amount is ₹500</li>
                            <li class="mb-2">Withdrawals are processed within 3-5 working days</li>
                            <li class="mb-2">Bank transfer charges may apply (as per bank)</li>
                            <li class="mb-2">Ensure your payment details are correct before submitting</li>
                            <li class="mb-0">Contact support if withdrawal is delayed beyond 7 days</li>
                        </ul>
                    </div>
                </div>

                <!-- Withdrawal History -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="fw-bold mb-0">Withdrawal History</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Request ID</th>
                                        <th>Amount</th>
                                        <th>Payment Method</th>
                                        <th>Status</th>
                                        <th>Request Date</th>
                                        <th>Processed Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            No withdrawal requests yet
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.getElementById('payment_method').addEventListener('change', function() {
    const detailsSection = document.getElementById('paymentDetailsSection');
    const paymentHint = document.getElementById('paymentHint');
    const paymentDetails = document.getElementById('payment_details');
    
    if (this.value) {
        detailsSection.style.display = 'block';
        paymentDetails.required = true;
        
        switch(this.value) {
            case 'bank_transfer':
                paymentHint.textContent = 'Enter: Bank Name, Account Number, IFSC Code, Account Holder Name';
                paymentDetails.placeholder = 'Bank Name: \nAccount Number: \nIFSC Code: \nAccount Holder Name: ';
                break;
            case 'paytm':
                paymentHint.textContent = 'Enter your Paytm registered mobile number';
                paymentDetails.placeholder = 'Paytm Mobile Number: ';
                break;
            case 'upi':
                paymentHint.textContent = 'Enter your UPI ID (e.g., yourname@paytm)';
                paymentDetails.placeholder = 'UPI ID: ';
                break;
            case 'paypal':
                paymentHint.textContent = 'Enter your PayPal email address';
                paymentDetails.placeholder = 'PayPal Email: ';
                break;
        }
    } else {
        detailsSection.style.display = 'none';
        paymentDetails.required = false;
    }
});

// Amount validation
document.getElementById('amount').addEventListener('input', function() {
    const maxAmount = <?php echo $user['wallet_balance']; ?>;
    if (parseFloat(this.value) > maxAmount) {
        this.value = maxAmount;
        alert('Amount cannot exceed your wallet balance');
    }
    if (parseFloat(this.value) < 500) {
        this.setCustomValidity('Minimum withdrawal amount is ₹500');
    } else {
        this.setCustomValidity('');
    }
});
</script>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>
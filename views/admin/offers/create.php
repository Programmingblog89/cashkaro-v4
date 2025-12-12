<?php ob_start(); ?>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Create New Offer</h5>
                    <a href="<?= BASE_URL ?>/admin/offers" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Offers
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/admin/offer/create" enctype="multipart/form-data" class="admin-form">
                    <div class="row">
                        <!-- Store Selection -->
                        <div class="col-md-6 mb-3">
                            <label for="store_id" class="form-label">Store *</label>
                            <select class="form-select" id="store_id" name="store_id" required>
                                <option value="">Select Store</option>
                                <?php foreach ($stores as $store): ?>
                                <option value="<?php echo $store['id']; ?>">
                                    <?php echo htmlspecialchars($store['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="offer_type" class="form-label">Offer Type *</label>
                            <select class="form-select" id="offer_type" name="offer_type" required>
                                <option value="deal">Deal</option>
                                <option value="coupon">Coupon</option>
                                <option value="cashback">Cashback</option>
                                <option value="flash">Flash Deal</option>
                            </select>
                        </div>

                        <!-- Offer Details -->
                        <div class="col-12 mb-3">
                            <label for="title" class="form-label">Offer Title *</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>

                        <!-- Offer Image -->
                        <div class="col-md-6 mb-3">
                            <label for="offer_image" class="form-label">Offer Card Image</label>
                            <input type="file" class="form-control" id="offer_image" name="offer_image" accept="image/*">
                            <small class="text-muted">Recommended: 600x400px (For offer cards)</small>
                        </div>

                        <!-- Coupon & Discount -->
                        <div class="col-md-6 mb-3">
                            <label for="coupon_code" class="form-label">Coupon Code</label>
                            <input type="text" class="form-control" id="coupon_code" name="coupon_code" 
                                   placeholder="e.g., SAVE20">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="discount_text" class="form-label">Discount Text</label>
                            <input type="text" class="form-control" id="discount_text" name="discount_text" 
                                   placeholder="e.g., Flat 20% Off">
                        </div>

                        <!-- Cashback -->
                        <div class="col-md-6 mb-3">
                            <label for="cashback_amount" class="form-label">Cashback Amount (₹)</label>
                            <input type="number" class="form-control" id="cashback_amount" name="cashback_amount" 
                                   step="0.01" min="0" value="0">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="cashback_percentage" class="form-label">Cashback Percentage (%)</label>
                            <input type="number" class="form-control" id="cashback_percentage" name="cashback_percentage" 
                                   step="0.01" min="0" max="100" value="0">
                        </div>

                        <!-- Terms & Conditions -->
                        <div class="col-12 mb-3">
                            <label for="terms_conditions" class="form-label">Terms & Conditions</label>
                            <textarea class="form-control" id="terms_conditions" name="terms_conditions" rows="2"></textarea>
                        </div>

                        <!-- Dates -->
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="datetime-local" class="form-control" id="start_date" name="start_date">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="datetime-local" class="form-control" id="end_date" name="end_date">
                        </div>

                        <!-- Status -->
                        <div class="col-md-12 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="expired">Expired</option>
                            </select>
                        </div>

                        <!-- Checkboxes -->
                        <div class="col-12 mb-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1">
                                <label class="form-check-label" for="is_featured">Featured Offer</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="is_exclusive" name="is_exclusive" value="1">
                                <label class="form-check-label" for="is_exclusive">Exclusive Offer</label>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= BASE_URL ?>/admin/offers" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Offer
                        </button>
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

<script src="https://cdn.tiny.cloud/1/yr3mhgogqkepe09w7pl80savymlocybwvikmt03ypv9lyxai/tinymce/8/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    // Initialize TinyMCE for Description
    tinymce.init({
        selector: '#description',
        height: 300,
        menubar: false,
        plugins: ['lists', 'link', 'table', 'code'],
        toolbar: 'undo redo | formatselect | bold italic | bullist numlist | link | code',
        content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 14px; }',
        branding: false
    });
</script>
<?php ob_start(); ?>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit Offer</h5>
                    <a href="<?= BASE_URL ?>/admin/offers" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Offers
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/admin/offer/edit/<?php echo $offer['id']; ?>" enctype="multipart/form-data" class="admin-form">
                    <div class="row">
                        <!-- Store Selection -->
                        <div class="col-md-6 mb-3">
                            <label for="store_id" class="form-label">Store *</label>
                            <select class="form-select" id="store_id" name="store_id" required>
                                <option value="">Select Store</option>
                                <?php foreach ($stores as $store): ?>
                                <option value="<?php echo $store['id']; ?>" 
                                        <?php echo $offer['store_id'] == $store['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($store['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="offer_type" class="form-label">Offer Type *</label>
                            <select class="form-select" id="offer_type" name="offer_type" required>
                                <option value="deal" <?php echo $offer['offer_type'] == 'deal' ? 'selected' : ''; ?>>Deal</option>
                                <option value="coupon" <?php echo $offer['offer_type'] == 'coupon' ? 'selected' : ''; ?>>Coupon</option>
                                <option value="cashback" <?php echo $offer['offer_type'] == 'cashback' ? 'selected' : ''; ?>>Cashback</option>
                                <option value="flash" <?php echo $offer['offer_type'] == 'flash' ? 'selected' : ''; ?>>Flash Deal</option>
                            </select>
                        </div>

                        <!-- Offer Details -->
                        <div class="col-12 mb-3">
                            <label for="title" class="form-label">Offer Title *</label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?php echo htmlspecialchars($offer['title']); ?>" required>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($offer['description'] ?? ''); ?></textarea>
                        </div>

                        <!-- Current Offer Image -->
                        <?php if (!empty($offer['offer_image'])): ?>
                        <div class="col-12 mb-3">
                            <label class="form-label">Current Offer Image</label>
                            <div>
                                <img src="<?= BASE_URL ?>/public/uploads/offers/<?php echo $offer['offer_image']; ?>" 
                                     alt="Offer Image" class="img-thumbnail" style="max-height: 150px;">
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Offer Image Upload -->
                        <div class="col-md-6 mb-3">
                            <label for="offer_image" class="form-label">Offer Card Image <?php echo !empty($offer['offer_image']) ? '(Update)' : ''; ?></label>
                            <input type="file" class="form-control" id="offer_image" name="offer_image" accept="image/*">
                            <?php if (!empty($offer['offer_image'])): ?>
                            <small class="text-muted">Leave empty to keep current image</small>
                            <?php else: ?>
                            <small class="text-muted">Recommended: 600x400px (For offer cards)</small>
                            <?php endif; ?>
                        </div>

                        <!-- Coupon & Discount -->
                        <div class="col-md-6 mb-3">
                            <label for="coupon_code" class="form-label">Coupon Code</label>
                            <input type="text" class="form-control" id="coupon_code" name="coupon_code" 
                                   value="<?php echo htmlspecialchars($offer['coupon_code'] ?? ''); ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="discount_text" class="form-label">Discount Text</label>
                            <input type="text" class="form-control" id="discount_text" name="discount_text" 
                                   value="<?php echo htmlspecialchars($offer['discount_text'] ?? ''); ?>">
                        </div>

                        <!-- Cashback -->
                        <div class="col-md-6 mb-3">
                            <label for="cashback_amount" class="form-label">Cashback Amount (₹)</label>
                            <input type="number" class="form-control" id="cashback_amount" name="cashback_amount" 
                                   step="0.01" min="0" value="<?php echo $offer['cashback_amount']; ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="cashback_percentage" class="form-label">Cashback Percentage (%)</label>
                            <input type="number" class="form-control" id="cashback_percentage" name="cashback_percentage" 
                                   step="0.01" min="0" max="100" value="<?php echo $offer['cashback_percentage']; ?>">
                        </div>

                        <!-- Terms & Conditions -->
                        <div class="col-12 mb-3">
                            <label for="terms_conditions" class="form-label">Terms & Conditions</label>
                            <textarea class="form-control" id="terms_conditions" name="terms_conditions" rows="2"><?php echo htmlspecialchars($offer['terms_conditions'] ?? ''); ?></textarea>
                        </div>

                        <!-- Dates -->
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="datetime-local" class="form-control" id="start_date" name="start_date" 
                                   value="<?php echo $offer['start_date'] ? date('Y-m-d\TH:i', strtotime($offer['start_date'])) : ''; ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="datetime-local" class="form-control" id="end_date" name="end_date" 
                                   value="<?php echo $offer['end_date'] ? date('Y-m-d\TH:i', strtotime($offer['end_date'])) : ''; ?>">
                        </div>

                        <!-- Statistics (Read-only) -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Click Count</label>
                            <input type="text" class="form-control" value="<?php echo $offer['click_count']; ?>" readonly>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Conversion Count</label>
                            <input type="text" class="form-control" value="<?php echo $offer['conversion_count']; ?>" readonly>
                        </div>

                        <!-- Status -->
                        <div class="col-md-12 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="active" <?php echo $offer['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $offer['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                <option value="expired" <?php echo $offer['status'] == 'expired' ? 'selected' : ''; ?>>Expired</option>
                            </select>
                        </div>

                        <!-- Checkboxes -->
                        <div class="col-12 mb-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1"
                                       <?php echo $offer['is_featured'] ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_featured">Featured Offer</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="is_exclusive" name="is_exclusive" value="1"
                                       <?php echo $offer['is_exclusive'] ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_exclusive">Exclusive Offer</label>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <form method="POST" action="<?= BASE_URL ?>/admin/offer/delete/<?php echo $offer['id']; ?>" 
                              onsubmit="return confirm('Are you sure you want to delete this offer?');">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Delete Offer
                            </button>
                        </form>

                        <div class="d-flex gap-2">
                            <a href="<?= BASE_URL ?>/admin/offers" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Offer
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
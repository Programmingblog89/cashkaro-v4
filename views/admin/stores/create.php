<?php ob_start(); ?>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Create New Store</h5>
                    <a href="<?= BASE_URL ?>/admin/stores" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Stores
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/admin/store/create" enctype="multipart/form-data" class="admin-form">
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Store Name *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label">Category</label>
                            <select class="form-select" id="category_id" name="category_id">
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>">
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>

                        <!-- URLs -->
                        <div class="col-md-6 mb-3">
                            <label for="website_url" class="form-label">Website URL *</label>
                            <input type="url" class="form-control" id="website_url" name="website_url" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="affiliate_url" class="form-label">Affiliate URL</label>
                            <input type="url" class="form-control" id="affiliate_url" name="affiliate_url">
                        </div>

                        <!-- Cashback Information -->
                        <div class="col-md-6 mb-3">
                            <label for="cashback_text" class="form-label">Cashback Text</label>
                            <input type="text" class="form-control" id="cashback_text" name="cashback_text" 
                                   placeholder="e.g., Up to 5% Cashback">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="cashback_percentage" class="form-label">Cashback Percentage (%)</label>
                            <input type="number" class="form-control" id="cashback_percentage" name="cashback_percentage" 
                                   step="0.01" min="0" max="100" value="0">
                        </div>

                        <!-- Images -->
                        <div class="col-md-6 mb-3">
                            <label for="logo" class="form-label">Store Logo</label>
                            <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                            <small class="text-muted">Recommended: 200x200px (Square)</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="card_image" class="form-label">Card Preview Image</label>
                            <input type="file" class="form-control" id="card_image" name="card_image" accept="image/*">
                            <small class="text-muted">Recommended: 600x400px (For store cards)</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="banner_images" class="form-label">Banner Images</label>
                            <input type="file" class="form-control" id="banner_images" name="banner_images[]" accept="image/*" multiple>
                            <small class="text-muted">Multiple images allowed</small>
                        </div>

                        <!-- Additional Settings -->
                        <div class="col-md-4 mb-3">
                            <label for="sale_label" class="form-label">Sale Label</label>
                            <input type="text" class="form-control" id="sale_label" name="sale_label" 
                                   placeholder="e.g., SALE">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="display_order" class="form-label">Display Order</label>
                            <input type="number" class="form-control" id="display_order" name="display_order" value="0">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>

                        <!-- Checkboxes -->
                        <div class="col-12 mb-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1">
                                <label class="form-check-label" for="is_featured">Featured Store</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="is_popular" name="is_popular" value="1">
                                <label class="form-check-label" for="is_popular">Popular Store</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="is_top" name="is_top" value="1">
                                <label class="form-check-label" for="is_top">Top Store</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="is_product_display" name="is_product_display" value="1">
                                <label class="form-check-label" for="is_top">Is Product display</label>
                            </div>
                            <div class="col-md-6 mb-3 mt-2">
                                <label for="is_product_display_txt" class="form-label">Product display Text</label>
                                <input type="text" class="form-control" id="is_product_display_txt" name="is_product_display_txt" 
                                        placeholder="">
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= BASE_URL ?>/admin/stores" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Store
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
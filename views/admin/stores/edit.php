<?php ob_start(); ?>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit Store: <?php echo htmlspecialchars($store['name']); ?></h5>
                    <a href="<?= BASE_URL ?>/admin/stores" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Stores
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/admin/store/edit/<?php echo $store['id']; ?>" enctype="multipart/form-data" class="admin-form">
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Store Name *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo htmlspecialchars($store['name']); ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label">Category</label>
                            <select class="form-select" id="category_id" name="category_id">
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                        <?php echo $store['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($store['description'] ?? ''); ?></textarea>
                        </div>

                        <!-- URLs -->
                        <div class="col-md-6 mb-3">
                            <label for="website_url" class="form-label">Website URL *</label>
                            <input type="url" class="form-control" id="website_url" name="website_url" 
                                   value="<?php echo htmlspecialchars($store['website_url']); ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="affiliate_url" class="form-label">Affiliate URL</label>
                            <input type="url" class="form-control" id="affiliate_url" name="affiliate_url" 
                                   value="<?php echo htmlspecialchars($store['affiliate_url'] ?? ''); ?>">
                        </div>

                        <!-- Cashback Information -->
                        <div class="col-md-6 mb-3">
                            <label for="cashback_text" class="form-label">Cashback Text</label>
                            <input type="text" class="form-control" id="cashback_text" name="cashback_text" 
                                   value="<?php echo htmlspecialchars($store['cashback_text'] ?? ''); ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="cashback_percentage" class="form-label">Cashback Percentage (%)</label>
                            <input type="number" class="form-control" id="cashback_percentage" name="cashback_percentage" 
                                   step="0.01" min="0" max="100" value="<?php echo $store['cashback_percentage']; ?>">
                        </div>

                        <!-- Current Images Section -->
                        <div class="col-12 mb-3">
                            <hr>
                            <h6>Current Images</h6>
                        </div>

                        <!-- Current Logo -->
                        <?php if (!empty($store['logo'])): ?>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Current Logo</label>
                            <div>
                                <img src="<?= BASE_URL ?>/public/uploads/stores/<?php echo $store['logo']; ?>" 
                                     alt="Logo" class="img-thumbnail" style="max-height: 100px;">
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Current Card Image -->
                        <?php if (!empty($store['card_image'])): ?>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Current Card Preview Image</label>
                            <div>
                                <img src="<?= BASE_URL ?>/public/uploads/stores/<?php echo $store['card_image']; ?>" 
                                     alt="Card Image" class="img-thumbnail" style="max-height: 100px;">
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Upload New Images Section -->
                        <div class="col-12 mb-3">
                            <hr>
                            <h6>Update Images</h6>
                        </div>

                        <!-- New Logo Upload -->
                        <div class="col-md-6 mb-3">
                            <label for="logo" class="form-label">Store Logo <?php echo !empty($store['logo']) ? '(Update)' : ''; ?></label>
                            <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                            <?php if (!empty($store['logo'])): ?>
                            <small class="text-muted">Leave empty to keep current logo</small>
                            <?php else: ?>
                            <small class="text-muted">Recommended: 200x200px (Square)</small>
                            <?php endif; ?>
                        </div>

                        <!-- New Card Image Upload -->
                        <div class="col-md-6 mb-3">
                            <label for="card_image" class="form-label">Card Preview Image <?php echo !empty($store['card_image']) ? '(Update)' : ''; ?></label>
                            <input type="file" class="form-control" id="card_image" name="card_image" accept="image/*">
                            <?php if (!empty($store['card_image'])): ?>
                            <small class="text-muted">Leave empty to keep current card image</small>
                            <?php else: ?>
                            <small class="text-muted">Recommended: 600x400px (For store cards)</small>
                            <?php endif; ?>
                        </div>

                        <!-- Banner Images Section -->
                        <div class="col-12 mb-3">
                            <hr>
                            <h6>Banner Images</h6>
                        </div>

                        <!-- Display Existing Banners -->
                        <?php if (!empty($banners)): ?>
                        <div class="col-12 mb-3">
                            <label class="form-label">Current Banner Images</label>
                            <div class="row g-3">
                                <?php foreach ($banners as $banner): ?>
                                <div class="col-md-3">
                                    <div class="card">
                                        <img src="<?= BASE_URL ?>/public/uploads/stores/<?php echo $banner['banner_image']; ?>" 
                                             class="card-img-top" alt="Banner" style="height: 150px; object-fit: cover;">
                                        <div class="card-body p-2">
                                            <a href="<?= BASE_URL ?>/admin/store/banner/delete/<?php echo $banner['id']; ?>" 
                                               class="btn btn-danger btn-sm w-100"
                                               onclick="return confirm('Are you sure you want to delete this banner?');">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Upload New Banner Images -->
                        <div class="col-md-6 mb-3">
                            <label for="banner_images" class="form-label">Add Banner Images</label>
                            <input type="file" class="form-control" id="banner_images" name="banner_images[]" accept="image/*" multiple>
                            <small class="text-muted">Multiple images allowed</small>
                        </div>

                        <div class="col-12 mb-3">
                            <hr>
                        </div>

                        <!-- Additional Settings -->
                        <div class="col-md-4 mb-3">
                            <label for="sale_label" class="form-label">Sale Label</label>
                            <input type="text" class="form-control" id="sale_label" name="sale_label" 
                                   value="<?php echo htmlspecialchars($store['sale_label'] ?? ''); ?>">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="display_order" class="form-label">Display Order</label>
                            <input type="number" class="form-control" id="display_order" name="display_order" 
                                   value="<?php echo $store['display_order']; ?>">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="active" <?php echo $store['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $store['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>

                        <!-- Checkboxes -->
                        <div class="col-12 mb-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1"
                                       <?php echo !empty($store['is_featured']) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_featured">Featured Store</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="is_popular" name="is_popular" value="1"
                                       <?php echo !empty($store['is_popular']) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_popular">Popular Store</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="is_top" name="is_top" value="1"
                                       <?php echo !empty($store['is_top']) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_top">Top Store</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="is_product_display" name="is_product_display" value="1" <?php echo !empty($store['is_product_display']) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_product_display">Is Product display</label>
                            </div>
                            
                            <div class="col-md-6 mb-3 mt-2">
                                <label for="is_product_display_txt" class="form-label">Product display Text</label>
                                <input type="text" class="form-control" id="is_product_display_txt" name="is_product_display_txt" value="<?php echo htmlspecialchars($store['is_product_display_txt'] ?? ''); ?>" placeholder="">
                            </div>

                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="<?= BASE_URL ?>/admin/store/delete/<?php echo $store['id']; ?>" 
                           class="btn btn-danger"
                           onclick="return confirm('Are you sure you want to delete this store? This will also delete all associated banners.');">
                            <i class="fas fa-trash"></i> Delete Store
                        </a>

                        <div class="d-flex gap-2">
                            <a href="<?= BASE_URL ?>/admin/stores" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Store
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
<?php ob_start(); ?>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Create New Product</h5>
                    <a href="<?= BASE_URL ?>/admin/products" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Products
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/admin/product/create" enctype="multipart/form-data" class="admin-form">
                    
                    <!-- Basic Information Section -->
                    <h6 class="border-bottom pb-2 mb-3">Basic Information</h6>
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="name" class="form-label">Product Name *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="brand" class="form-label">Brand</label>
                            <input type="text" class="form-control" id="brand" name="brand">
                        </div>

                        <div class="col-12 mb-3">
                            <label for="short_description" class="form-label">Short Description</label>
                            <textarea class="form-control" id="short_description" name="short_description" rows="2"></textarea>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Full Description</label>
                            <textarea class="form-control" id="description" name="description" rows="5"></textarea>
                        </div>
                    </div>

                    <!-- Pricing Section -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Pricing Information</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label">Current Price (₹)</label>
                            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" value="0">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="original_price" class="form-label">Original Price (₹)</label>
                            <input type="number" class="form-control" id="original_price" name="original_price" step="0.01" min="0" value="0">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="discount_percentage" class="form-label">Discount (%)</label>
                            <input type="number" class="form-control" id="discount_percentage" name="discount_percentage" step="0.01" min="0" max="100" value="0">
                        </div>
                    </div>

                    <!-- Coupon Section -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Coupon Information</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="coupon_code" class="form-label">Coupon Code</label>
                            <input type="text" class="form-control" id="coupon_code" name="coupon_code" placeholder="e.g., SAVE20">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="coupon_description" class="form-label">Coupon Description</label>
                            <input type="text" class="form-control" id="coupon_description" name="coupon_description" placeholder="e.g., Get 20% off on this product">
                        </div>
                    </div>

                    <!-- Images Section -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Product Images</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="main_image" class="form-label">Main Product Image</label>
                            <input type="file" class="form-control" id="main_image" name="main_image" accept="image/*">
                            <small class="text-muted">Recommended: 600x600px</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="product_images" class="form-label">Additional Images</label>
                            <input type="file" class="form-control" id="product_images" name="product_images[]" accept="image/*" multiple>
                            <small class="text-muted">You can select multiple images</small>
                        </div>
                    </div>

                    <!-- Categories Section -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Categories</h6>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label">Select Categories</label>
                            <div class="row">
                                <?php foreach ($categories as $category): ?>
                                <div class="col-md-3 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="categories[]" 
                                               value="<?php echo $category['id']; ?>" id="cat_<?php echo $category['id']; ?>">
                                        <label class="form-check-label" for="cat_<?php echo $category['id']; ?>">
                                            <?php echo htmlspecialchars($category['name']); ?>
                                        </label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Stores Section -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Available in Stores</h6>
                    <div class="stores-section">
                        <?php foreach ($stores as $store): ?>
                        <div class="card mb-3">
                            <div class="card-header">
                                <div class="form-check">
                                    <input class="form-check-input store-checkbox" type="checkbox" name="stores[]" 
                                           value="<?php echo $store['id']; ?>" id="store_<?php echo $store['id']; ?>"
                                           onchange="toggleStoreFields(<?php echo $store['id']; ?>)">
                                    <label class="form-check-label fw-bold" for="store_<?php echo $store['id']; ?>">
                                        <?php echo htmlspecialchars($store['name']); ?>
                                    </label>
                                </div>
                            </div>
                            <div class="card-body store-fields" id="store_fields_<?php echo $store['id']; ?>" style="display: none;">
                                <div class="row">
                                    <div class="col-md-3 mb-2">
                                        <label class="form-label">Store Price (₹)</label>
                                        <input type="number" class="form-control form-control-sm" 
                                               name="store_price_<?php echo $store['id']; ?>" step="0.01" min="0" value="0">
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label class="form-label">Original Price (₹)</label>
                                        <input type="number" class="form-control form-control-sm" 
                                               name="store_original_price_<?php echo $store['id']; ?>" step="0.01" min="0" value="0">
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label class="form-label">Discount (%)</label>
                                        <input type="number" class="form-control form-control-sm" 
                                               name="store_discount_<?php echo $store['id']; ?>" step="0.01" min="0" max="100" value="0">
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label class="form-label">Cashback (₹)</label>
                                        <input type="number" class="form-control form-control-sm" 
                                               name="store_cashback_<?php echo $store['id']; ?>" step="0.01" min="0" value="0">
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label class="form-label">Cashback (%)</label>
                                        <input type="number" class="form-control form-control-sm" 
                                               name="store_cashback_percentage_<?php echo $store['id']; ?>" step="0.01" min="0" max="100" value="0">
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label">Product URL at Store</label>
                                        <input type="url" class="form-control form-control-sm" 
                                               name="store_url_<?php echo $store['id']; ?>" placeholder="https://...">
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label">Store Coupon Code</label>
                                        <input type="text" class="form-control form-control-sm" 
                                               name="store_coupon_<?php echo $store['id']; ?>" placeholder="e.g., SAVE10">
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label class="form-label">&nbsp;</label>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   name="is_primary_<?php echo $store['id']; ?>" value="1"
                                                   id="primary_<?php echo $store['id']; ?>">
                                            <label class="form-check-label" for="primary_<?php echo $store['id']; ?>">
                                                Primary Store
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Product Details Section -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Product Details</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="asin" class="form-label">ASIN</label>
                            <input type="text" class="form-control" id="asin" name="asin">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="model_number" class="form-label">Model Number</label>
                            <input type="text" class="form-control" id="model_number" name="model_number">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="manufacturer" class="form-label">Manufacturer</label>
                            <input type="text" class="form-control" id="manufacturer" name="manufacturer">
                        </div>

                        <div class="col-12 mb-3">
                            <label for="product_url" class="form-label">Product URL</label>
                            <input type="url" class="form-control" id="product_url" name="product_url">
                        </div>

                        <div class="col-12 mb-3">
                            <label for="specifications" class="form-label">Specifications</label>
                            <textarea class="form-control" id="specifications" name="specifications" rows="4"></textarea>
                        </div>
                    </div>

                    <!-- Rating & Reviews Section -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Rating & Reviews</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="rating" class="form-label">Rating (out of 5)</label>
                            <input type="number" class="form-control" id="rating" name="rating" step="0.01" min="0" max="5" value="0">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="reviews_count" class="form-label">Number of Reviews</label>
                            <input type="number" class="form-control" id="reviews_count" name="reviews_count" min="0" value="0">
                        </div>
                    </div>

                    <!-- Settings Section -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Settings</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="out_of_stock">Out of Stock</option>
                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1">
                                <label class="form-check-label" for="is_featured">Featured Product</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="is_trending" name="is_trending" value="1">
                                <label class="form-check-label" for="is_trending">Trending Product</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="is_bestseller" name="is_bestseller" value="1">
                                <label class="form-check-label" for="is_bestseller">Bestseller</label>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= BASE_URL ?>/admin/products" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- TinyMCE for rich text editing -->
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

    // Initialize TinyMCE for Specifications
    tinymce.init({
        selector: '#specifications',
        height: 200,
        menubar: false,
        plugins: ['lists', 'table', 'code'],
        toolbar: 'undo redo | bold italic | bullist numlist | table | code',
        content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 14px; }',
        branding: false
    });

    // Toggle store fields visibility
    function toggleStoreFields(storeId) {
        const checkbox = document.getElementById('store_' + storeId);
        const fields = document.getElementById('store_fields_' + storeId);
        fields.style.display = checkbox.checked ? 'block' : 'none';
    }
</script>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.php';
?>
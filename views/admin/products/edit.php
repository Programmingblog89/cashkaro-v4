<?php ob_start(); ?>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit Product: <?php echo htmlspecialchars($product['name']); ?></h5>
                    <a href="<?= BASE_URL ?>/admin/products" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Products
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/admin/product/edit/<?php echo $product['id']; ?>" enctype="multipart/form-data" class="admin-form">
                    
                    <!-- Basic Information Section -->
                    <h6 class="border-bottom pb-2 mb-3">Basic Information</h6>
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="name" class="form-label">Product Name *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo htmlspecialchars($product['name']); ?>" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="brand" class="form-label">Brand</label>
                            <input type="text" class="form-control" id="brand" name="brand" 
                                   value="<?php echo htmlspecialchars($product['brand'] ?? ''); ?>">
                        </div>

                        <div class="col-12 mb-3">
                            <label for="short_description" class="form-label">Short Description</label>
                            <textarea class="form-control" id="short_description" name="short_description" rows="2"><?php echo htmlspecialchars($product['short_description'] ?? ''); ?></textarea>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Full Description</label>
                            <div id="description" style="height: 200px;"></div>
                        </div>
                    </div>

                    <!-- Pricing Section -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Pricing Information</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label">Current Price (₹)</label>
                            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" 
                                   value="<?php echo $product['price']; ?>">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="original_price" class="form-label">Original Price (₹)</label>
                            <input type="number" class="form-control" id="original_price" name="original_price" step="0.01" min="0" 
                                   value="<?php echo $product['original_price']; ?>">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="discount_percentage" class="form-label">Discount (%)</label>
                            <input type="number" class="form-control" id="discount_percentage" name="discount_percentage" step="0.01" min="0" max="100" 
                                   value="<?php echo $product['discount_percentage']; ?>">
                        </div>
                    </div>

                    <!-- Coupon Section -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Coupon Information</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="coupon_code" class="form-label">Coupon Code</label>
                            <input type="text" class="form-control" id="coupon_code" name="coupon_code" 
                                   value="<?php echo htmlspecialchars($product['coupon_code'] ?? ''); ?>" placeholder="e.g., SAVE20">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="coupon_description" class="form-label">Coupon Description</label>
                            <input type="text" class="form-control" id="coupon_description" name="coupon_description" 
                                   value="<?php echo htmlspecialchars($product['coupon_description'] ?? ''); ?>" placeholder="e.g., Get 20% off on this product">
                        </div>
                    </div>

                    <!-- Images Section -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Product Images</h6>
                    
                    <!-- Current Main Image -->
                    <?php if (!empty($product['main_image'])): ?>
                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="form-label">Current Main Image</label>
                            <div>
                                <img src="<?= BASE_URL ?>/public/uploads/products/<?php echo $product['main_image']; ?>" 
                                     alt="Main Image" class="img-thumbnail" style="max-height: 150px;">
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="main_image" class="form-label">Main Product Image <?php echo !empty($product['main_image']) ? '(Update)' : ''; ?></label>
                            <input type="file" class="form-control" id="main_image" name="main_image" accept="image/*">
                            <?php if (!empty($product['main_image'])): ?>
                            <small class="text-muted">Leave empty to keep current image</small>
                            <?php else: ?>
                            <small class="text-muted">Recommended: 600x600px</small>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="product_images" class="form-label">Add More Images</label>
                            <input type="file" class="form-control" id="product_images" name="product_images[]" accept="image/*" multiple>
                            <small class="text-muted">You can select multiple images</small>
                        </div>
                    </div>

                    <!-- Display Additional Product Images -->
                    <?php if (!empty($productImages)): ?>
                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="form-label">Additional Product Images</label>
                            <div class="row g-3">
                                <?php foreach ($productImages as $image): ?>
                                <div class="col-md-2">
                                    <div class="card">
                                        <img src="<?= BASE_URL ?>/public/uploads/products/<?php echo $image['image_url']; ?>" 
                                             class="card-img-top" alt="Product Image" style="height: 120px; object-fit: cover;">
                                        <div class="card-body p-2">
                                            <a href="<?= BASE_URL ?>/admin/product/image/delete/<?php echo $image['id']; ?>" 
                                               class="btn btn-danger btn-sm w-100"
                                               onclick="return confirm('Are you sure you want to delete this image?');">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Categories Section -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Categories</h6>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label">Select Categories</label>
                            <?php
                            $selectedCategories = array_column($productCategories, 'id');
                            ?>
                            <div class="row">
                                <?php foreach ($categories as $category): ?>
                                <div class="col-md-3 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="categories[]" 
                                               value="<?php echo $category['id']; ?>" 
                                               id="cat_<?php echo $category['id']; ?>"
                                               <?php echo in_array($category['id'], $selectedCategories) ? 'checked' : ''; ?>>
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
                        <?php
                        // Create array of store IDs that have this product and their data
                        $productStoreIds = [];
                        $productStoreData = [];
                        if (!empty($productStores)) {
                            foreach ($productStores as $ps) {
                                // Check if id key exists, otherwise use store_id
                                $storeId = isset($ps['id']) ? $ps['id'] : (isset($ps['store_id']) ? $ps['store_id'] : null);
                                if ($storeId) {
                                    $productStoreIds[] = $storeId;
                                    $productStoreData[$storeId] = $ps;
                                }
                            }
                        }
                        ?>
                        <?php foreach ($stores as $store): ?>
                        <?php
                        $isSelected = in_array($store['id'], $productStoreIds);
                        $storeData = $isSelected ? $productStoreData[$store['id']] : null;
                        ?>
                        <div class="card mb-3">
                            <div class="card-header">
                                <div class="form-check">
                                    <input class="form-check-input store-checkbox" type="checkbox" name="stores[]" 
                                           value="<?php echo $store['id']; ?>" id="store_<?php echo $store['id']; ?>"
                                           <?php echo $isSelected ? 'checked' : ''; ?>
                                           onchange="toggleStoreFields(<?php echo $store['id']; ?>)">
                                    <label class="form-check-label fw-bold" for="store_<?php echo $store['id']; ?>">
                                        <?php echo htmlspecialchars($store['name']); ?>
                                    </label>
                                </div>
                            </div>
                            <div class="card-body store-fields" id="store_fields_<?php echo $store['id']; ?>" style="display: <?php echo $isSelected ? 'block' : 'none'; ?>;">
                                <div class="row">
                                    <div class="col-md-3 mb-2">
                                        <label class="form-label">Store Price (₹)</label>
                                        <input type="number" class="form-control form-control-sm" 
                                               name="store_price_<?php echo $store['id']; ?>" step="0.01" min="0" 
                                               value="<?php echo $storeData ? ($storeData['store_price'] ?? '0') : '0'; ?>">
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label class="form-label">Original Price (₹)</label>
                                        <input type="number" class="form-control form-control-sm" 
                                               name="store_original_price_<?php echo $store['id']; ?>" step="0.01" min="0" 
                                               value="<?php echo $storeData ? ($storeData['store_original_price'] ?? '0') : '0'; ?>">
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label class="form-label">Discount (%)</label>
                                        <input type="number" class="form-control form-control-sm" 
                                               name="store_discount_<?php echo $store['id']; ?>" step="0.01" min="0" max="100" 
                                               value="<?php echo $storeData ? ($storeData['store_discount_percentage'] ?? '0') : '0'; ?>">
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label class="form-label">Cashback (₹)</label>
                                        <input type="number" class="form-control form-control-sm" 
                                               name="store_cashback_<?php echo $store['id']; ?>" step="0.01" min="0" 
                                               value="<?php echo $storeData ? ($storeData['store_cashback'] ?? '0') : '0'; ?>">
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label class="form-label">Cashback (%)</label>
                                        <input type="number" class="form-control form-control-sm" 
                                               name="store_cashback_percentage_<?php echo $store['id']; ?>" step="0.01" min="0" max="100" 
                                               value="<?php echo $storeData ? ($storeData['store_cashback_percentage'] ?? '0') : '0'; ?>">
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label">Product URL at Store</label>
                                        <input type="url" class="form-control form-control-sm" 
                                               name="store_url_<?php echo $store['id']; ?>" placeholder="https://..."
                                               value="<?php echo $storeData ? htmlspecialchars($storeData['store_url'] ?? '') : ''; ?>">
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label">Store Coupon Code</label>
                                        <input type="text" class="form-control form-control-sm" 
                                               name="store_coupon_<?php echo $store['id']; ?>" placeholder="e.g., SAVE10"
                                               value="<?php echo $storeData ? htmlspecialchars($storeData['store_coupon_code'] ?? '') : ''; ?>">
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label class="form-label">&nbsp;</label>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   name="is_primary_<?php echo $store['id']; ?>" value="1"
                                                   id="primary_<?php echo $store['id']; ?>"
                                                   <?php echo ($storeData && !empty($storeData['is_primary'])) ? 'checked' : ''; ?>>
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
                            <input type="text" class="form-control" id="asin" name="asin" 
                                   value="<?php echo htmlspecialchars($product['asin'] ?? ''); ?>">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="model_number" class="form-label">Model Number</label>
                            <input type="text" class="form-control" id="model_number" name="model_number" 
                                   value="<?php echo htmlspecialchars($product['model_number'] ?? ''); ?>">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="manufacturer" class="form-label">Manufacturer</label>
                            <input type="text" class="form-control" id="manufacturer" name="manufacturer" 
                                   value="<?php echo htmlspecialchars($product['manufacturer'] ?? ''); ?>">
                        </div>

                        <div class="col-12 mb-3">
                            <label for="product_url" class="form-label">Product URL</label>
                            <input type="url" class="form-control" id="product_url" name="product_url" 
                                   value="<?php echo htmlspecialchars($product['product_url'] ?? ''); ?>">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Specifications</label>
                            <div id="specifications" style="height: 150px;"></div>
                        </div>
                    </div>

                    <!-- Rating & Reviews Section -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Rating & Reviews</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="rating" class="form-label">Rating (out of 5)</label>
                            <input type="number" class="form-control" id="rating" name="rating" step="0.01" min="0" max="5" 
                                   value="<?php echo $product['rating']; ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="reviews_count" class="form-label">Number of Reviews</label>
                            <input type="number" class="form-control" id="reviews_count" name="reviews_count" min="0" 
                                   value="<?php echo $product['reviews_count']; ?>">
                        </div>
                    </div>

                    <!-- Statistics Section (Read-only) -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Statistics</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Click Count</label>
                            <input type="text" class="form-control" value="<?php echo $product['click_count']; ?>" readonly>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Conversion Count</label>
                            <input type="text" class="form-control" value="<?php echo $product['conversion_count']; ?>" readonly>
                        </div>
                    </div>

                    <!-- Settings Section -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Settings</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="active" <?php echo $product['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $product['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                <option value="out_of_stock" <?php echo $product['status'] == 'out_of_stock' ? 'selected' : ''; ?>>Out of Stock</option>
                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1"
                                       <?php echo $product['is_featured'] ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_featured">Featured Product</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="is_trending" name="is_trending" value="1"
                                       <?php echo $product['is_trending'] ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_trending">Trending Product</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="is_bestseller" name="is_bestseller" value="1"
                                       <?php echo $product['is_bestseller'] ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_bestseller">Bestseller</label>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <form method="POST" action="<?= BASE_URL ?>/admin/product/delete/<?php echo $product['id']; ?>" 
                              onsubmit="return confirm('Are you sure you want to delete this product? This will also delete all associated images.');">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Delete Product
                            </button>
                        </form>

                        <div class="d-flex gap-2">
                            <a href="<?= BASE_URL ?>/admin/products" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Product
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Quill Editor CSS -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

<!-- Quill Editor JS -->
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

<script>
    // Initialize Quill for Description
    var quillDescription = new Quill('#description', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'color': [] }, { 'background': [] }],
                ['link'],
                ['clean']
            ]
        }
    });

    // Set existing content for description
    <?php if (!empty($product['description'])): ?>
    quillDescription.root.innerHTML = <?php echo json_encode($product['description']); ?>;
    <?php endif; ?>

    // Initialize Quill for Specifications
    var quillSpecifications = new Quill('#specifications', {
        theme: 'snow',
        modules: {
            toolbar: [
                ['bold', 'italic', 'underline'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['link'],
                ['clean']
            ]
        }
    });

    // Set existing content for specifications
    <?php if (!empty($product['specifications'])): ?>
    quillSpecifications.root.innerHTML = <?php echo json_encode($product['specifications']); ?>;
    <?php endif; ?>

    // Handle form submission - convert Quill content to hidden fields
    document.querySelector('form.admin-form').addEventListener('submit', function(e) {
        // Get HTML content from Quill editors
        var descriptionContent = quillDescription.root.innerHTML;
        var specificationsContent = quillSpecifications.root.innerHTML;
        
        // Create hidden inputs to store the content
        var descInput = document.createElement('input');
        descInput.type = 'hidden';
        descInput.name = 'description';
        descInput.value = descriptionContent;
        
        var specInput = document.createElement('input');
        specInput.type = 'hidden';
        specInput.name = 'specifications';
        specInput.value = specificationsContent;
        
        // Append to form
        this.appendChild(descInput);
        this.appendChild(specInput);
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
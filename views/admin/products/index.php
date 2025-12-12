<?php ob_start(); ?>

<div class="admin-products">
    <?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">All Products</h5>
                <a href="<?= BASE_URL ?>/admin/product/create" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Product
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 data-table">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Brand</th>
                            <th>Price</th>
                            <th>Discount</th>
                            <th>Stores</th>
                            <th>Featured</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($products)): ?>
                            <?php foreach ($products as $product): ?>
                            <?php
                            $productModel = new \Models\Product();
                            $productStores = $productModel->getProductStores($product['id']);
                            ?>
                            <tr>
                                <td><?php echo $product['id']; ?></td>
                                <td>
                                    <?php if ($product['main_image']): ?>
                                    <img src="<?= BASE_URL ?>/public/uploads/products/<?php echo $product['main_image']; ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                         class="img-thumbnail" style="height: 50px; width: 50px; object-fit: cover;">
                                    <?php else: ?>
                                    <span class="text-muted">No image</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                    <?php if ($product['coupon_code']): ?>
                                    <br><span class="badge bg-success"><?php echo htmlspecialchars($product['coupon_code']); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($product['brand'] ?? '-'); ?></td>
                                <td>
                                    ₹<?php echo number_format($product['price'], 2); ?>
                                    <?php if ($product['original_price'] > 0 && $product['original_price'] > $product['price']): ?>
                                    <br><small class="text-muted"><del>₹<?php echo number_format($product['original_price'], 2); ?></del></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($product['discount_percentage'] > 0): ?>
                                    <span class="badge bg-danger"><?php echo $product['discount_percentage']; ?>% OFF</span>
                                    <?php else: ?>
                                    -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?php echo count($productStores); ?> stores</span>
                                </td>
                                <td>
                                    <?php if ($product['is_featured']): ?>
                                    <span class="badge bg-warning">Featured</span>
                                    <?php endif; ?>
                                    <?php if ($product['is_trending']): ?>
                                    <span class="badge bg-primary">Trending</span>
                                    <?php endif; ?>
                                    <?php if ($product['is_bestseller']): ?>
                                    <span class="badge bg-success">Bestseller</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $product['status'] == 'active' ? 'success' : ($product['status'] == 'out_of_stock' ? 'warning' : 'danger'); ?>">
                                        <?php echo ucfirst($product['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?= BASE_URL ?>/admin/product/edit/<?php echo $product['id']; ?>" 
                                           class="btn btn-sm btn-primary" 
                                           data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="<?= BASE_URL ?>/admin/product/delete/<?php echo $product['id']; ?>" 
                                              style="display: inline;" 
                                              onsubmit="return confirm('Are you sure you want to delete this product?');">
                                            <button type="submit" class="btn btn-sm btn-danger" 
                                                    data-bs-toggle="tooltip" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center py-4 text-muted">No products found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.php';
?>
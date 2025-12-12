<?php ob_start(); ?>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit Category: <?php echo htmlspecialchars($category['name']); ?></h5>
                    <a href="<?= BASE_URL ?>/admin/categories" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Categories
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/admin/category/edit/<?php echo $category['id']; ?>" enctype="multipart/form-data" class="admin-form">
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Category Name *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo htmlspecialchars($category['name']); ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="parent_id" class="form-label">Parent Category</label>
                            <select class="form-select" id="parent_id" name="parent_id">
                                <option value="">None (Top Level)</option>
                                <?php foreach ($parentCategories as $parent): ?>
                                    <?php if ($parent['id'] != $category['id']): ?>
                                    <option value="<?php echo $parent['id']; ?>" 
                                            <?php echo $category['parent_id'] == $parent['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($parent['name']); ?>
                                    </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($category['description'] ?? ''); ?></textarea>
                        </div>

                        <!-- Current Image -->
                        <?php if ($category['image']): ?>
                        <div class="col-12 mb-3">
                            <label class="form-label">Current Image</label>
                            <div>
                                <img src="<?= BASE_URL ?>/public/uploads/categories/<?php echo $category['image']; ?>" 
                                     alt="Category Image" class="img-thumbnail" style="max-height: 150px;">
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Icon & Image -->
                        <div class="col-md-6 mb-3">
                            <label for="icon" class="form-label">FontAwesome Icon Class</label>
                            <input type="text" class="form-control" id="icon" name="icon" 
                                   value="<?php echo htmlspecialchars($category['icon'] ?? ''); ?>" 
                                   placeholder="e.g., fa-shopping-bag">
                            <small class="text-muted">Visit <a href="https://fontawesome.com/icons" target="_blank">FontAwesome</a> for icon classes</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="image" class="form-label">Category Image (Update)</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <small class="text-muted">Leave empty to keep current image</small>
                        </div>

                        <!-- Settings -->
                        <div class="col-md-6 mb-3">
                            <label for="display_order" class="form-label">Display Order</label>
                            <input type="number" class="form-control" id="display_order" name="display_order" 
                                   value="<?php echo $category['display_order']; ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="active" <?php echo $category['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $category['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <form method="POST" action="<?= BASE_URL ?>/admin/category/delete/<?php echo $category['id']; ?>" 
                              onsubmit="return confirm('Are you sure you want to delete this category? All subcategories will also be affected.');">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Delete Category
                            </button>
                        </form>

                        <div class="d-flex gap-2">
                            <a href="<?= BASE_URL ?>/admin/categories" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Category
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
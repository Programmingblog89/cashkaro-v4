<?php ob_start(); ?>

<div class="admin-categories">
    <?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">All Categories</h5>
                <a href="<?= BASE_URL ?>/admin/category/create" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Category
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
                            <th>Name</th>
                            <th>Icon</th>
                            <th>Parent</th>
                            <th>Display Order</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $category): ?>
                            <tr>
                                <td><?php echo $category['id']; ?></td>
                                <td>
                                    <?php if ($category['image']): ?>
                                    <img src="<?= BASE_URL ?>/public/uploads/categories/<?php echo $category['image']; ?>" 
                                         alt="<?php echo htmlspecialchars($category['name']); ?>" 
                                         class="img-thumbnail" style="height: 40px;">
                                    <?php else: ?>
                                    <span class="text-muted">No image</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?php echo htmlspecialchars($category['name']); ?></strong></td>
                                <td>
                                    <?php if ($category['icon']): ?>
                                    <i class="fas <?php echo htmlspecialchars($category['icon']); ?> fa-2x"></i>
                                    <?php else: ?>
                                    <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    if ($category['parent_id']) {
                                        $parent = null;
                                        foreach ($categories as $cat) {
                                            if ($cat['id'] == $category['parent_id']) {
                                                $parent = $cat;
                                                break;
                                            }
                                        }
                                        echo $parent ? htmlspecialchars($parent['name']) : '-';
                                    } else {
                                        echo '<span class="badge bg-primary">Top Level</span>';
                                    }
                                    ?>
                                </td>
                                <td><?php echo $category['display_order']; ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $category['status'] == 'active' ? 'success' : 'danger'; ?>">
                                        <?php echo ucfirst($category['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?= BASE_URL ?>/category/<?php echo $category['slug']; ?>" 
                                           class="btn btn-sm btn-info" target="_blank" 
                                           data-bs-toggle="tooltip" title="View Category">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= BASE_URL ?>/admin/category/edit/<?php echo $category['id']; ?>" 
                                           class="btn btn-sm btn-primary" 
                                           data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="<?= BASE_URL ?>/admin/category/delete/<?php echo $category['id']; ?>" 
                                              style="display: inline;" 
                                              onsubmit="return confirm('Are you sure you want to delete this category?');">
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
                                <td colspan="8" class="text-center py-4 text-muted">No categories found</td>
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
include __DIR__ . '/../layouts/admin.php';
?>
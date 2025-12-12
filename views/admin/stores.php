<?php ob_start(); ?>

<div class="admin-stores">
    <?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">All Stores</h5>
                <a href="<?= BASE_URL ?>/admin/store/create" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Store
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 data-table">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Logo</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Cashback</th>
                            <th>Featured</th>
                            <th>Popular</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($stores)): ?>
                            <?php foreach ($stores as $store): ?>
                            <tr>
                                <td><?php echo $store['id']; ?></td>
                                <td>
                                    <?php if ($store['logo']): ?>
                                    <img src="<?= BASE_URL ?>/public/uploads/stores/<?php echo $store['logo']; ?>" 
                                         alt="<?php echo htmlspecialchars($store['name']); ?>" 
                                         class="img-thumbnail" style="height: 40px;">
                                    <?php else: ?>
                                    <span class="text-muted">No logo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($store['name']); ?></strong>
                                    <?php if ($store['sale_label']): ?>
                                    <br><span class="badge bg-danger"><?php echo htmlspecialchars($store['sale_label']); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $category = null;
                                    foreach ($categories as $cat) {
                                        if ($cat['id'] == $store['category_id']) {
                                            $category = $cat;
                                            break;
                                        }
                                    }
                                    echo $category ? htmlspecialchars($category['name']) : '-';
                                    ?>
                                </td>
                                <td><?php echo $store['cashback_percentage']; ?>%</td>
                                <td>
                                    <span class="badge bg-<?php echo $store['is_featured'] ? 'success' : 'secondary'; ?>">
                                        <?php echo $store['is_featured'] ? 'Yes' : 'No'; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $store['is_popular'] ? 'success' : 'secondary'; ?>">
                                        <?php echo $store['is_popular'] ? 'Yes' : 'No'; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $store['status'] == 'active' ? 'success' : 'danger'; ?>">
                                        <?php echo ucfirst($store['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?= BASE_URL ?>/store/<?php echo $store['slug']; ?>" 
                                           class="btn btn-sm btn-info" target="_blank" 
                                           data-bs-toggle="tooltip" title="View Store">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= BASE_URL ?>/admin/store/edit/<?php echo $store['id']; ?>" 
                                           class="btn btn-sm btn-primary" 
                                           data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="<?= BASE_URL ?>/admin/store/delete/<?php echo $store['id']; ?>" 
                                              style="display: inline;" 
                                              onsubmit="return confirm('Are you sure you want to delete this store?');">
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
                                <td colspan="9" class="text-center py-4 text-muted">No stores found</td>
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
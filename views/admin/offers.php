<?php ob_start(); ?>

<div class="admin-offers">
    <?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">All Offers</h5>
                <a href="<?= BASE_URL ?>/admin/offer/create" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Offer
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 data-table">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Store</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Coupon Code</th>
                            <th>Discount</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($offers)): ?>
                            <?php foreach ($offers as $offer): ?>
                            <tr>
                                <td><?php echo $offer['id']; ?></td>
                                <td><?php echo htmlspecialchars($offer['store_name']); ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars(str_limit($offer['title'], 50)); ?></strong>
                                    <?php if ($offer['is_featured']): ?>
                                    <span class="badge bg-warning text-dark">Featured</span>
                                    <?php endif; ?>
                                    <?php if ($offer['is_exclusive']): ?>
                                    <span class="badge bg-info">Exclusive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-primary">
                                        <?php echo ucfirst($offer['offer_type']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($offer['coupon_code']): ?>
                                    <code><?php echo htmlspecialchars($offer['coupon_code']); ?></code>
                                    <?php else: ?>
                                    <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($offer['discount_text'] ?? '-'); ?></td>
                                <td>
                                    <?php if ($offer['end_date']): ?>
                                    <?php echo date('M d, Y', strtotime($offer['end_date'])); ?>
                                    <?php else: ?>
                                    <span class="text-muted">No expiry</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $statusClass = [
                                        'active' => 'success',
                                        'inactive' => 'secondary',
                                        'expired' => 'danger'
                                    ];
                                    $class = $statusClass[$offer['status']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?php echo $class; ?>">
                                        <?php echo ucfirst($offer['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?= BASE_URL ?>/admin/offer/edit/<?php echo $offer['id']; ?>" 
                                           class="btn btn-sm btn-primary" 
                                           data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="<?= BASE_URL ?>/admin/offer/delete/<?php echo $offer['id']; ?>" 
                                              style="display: inline;" 
                                              onsubmit="return confirm('Are you sure you want to delete this offer?');">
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
                                <td colspan="9" class="text-center py-4 text-muted">No offers found</td>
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
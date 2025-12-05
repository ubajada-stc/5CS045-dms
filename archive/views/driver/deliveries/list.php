<?php
$title = 'My Deliveries';
ob_start();
?>

<div class="page-header">
    <h1>My Deliveries</h1>
    <a href="/dashboard" class="btn btn-secondary">Back to Dashboard</a>
</div>

<?php if (empty($deliveries)): ?>
    <div class="card text-center">
        <div class="empty-state">
            <h2>No deliveries assigned</h2>
            <p>You don't have any deliveries assigned yet.</p>
            <a href="/dashboard" class="btn btn-primary mt-2">Back to Dashboard</a>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <table class="deliveries-table">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Pickup</th>
                    <th>Delivery</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deliveries as $delivery): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($delivery->getOrderNumber()) ?></strong></td>
                        <td>
                            <div class="address-preview">
                                <?= htmlspecialchars(substr($delivery->getPickupAddress(), 0, 40)) ?>
                                <?php if (strlen($delivery->getPickupAddress()) > 40): ?>...<?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <div class="address-preview">
                                <?= htmlspecialchars(substr($delivery->getDeliveryAddress(), 0, 40)) ?>
                                <?php if (strlen($delivery->getDeliveryAddress()) > 40): ?>...<?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <?php
                            $statusClass = 'badge-secondary';
                            $statusLabel = ucfirst($delivery->getStatus());

                            switch ($delivery->getStatus()) {
                                case 'assigned':
                                    $statusClass = 'badge-info';
                                    break;
                                case 'picked_up':
                                    $statusClass = 'badge-primary';
                                    $statusLabel = 'Picked Up';
                                    break;
                                case 'in_transit':
                                    $statusClass = 'badge-warning';
                                    $statusLabel = 'In Transit';
                                    break;
                                case 'delivered':
                                    $statusClass = 'badge-success';
                                    break;
                            }
                            ?>
                            <span class="badge <?= $statusClass ?>">
                                <?= $statusLabel ?>
                            </span>
                        </td>
                        <td>
                            <?php
                            $date = new DateTime($delivery->getCreatedAt());
                            echo $date->format('M d, Y g:i A');
                            ?>
                        </td>
                        <td>
                            <a href="/deliveries/view/<?= $delivery->getGuid() ?>" class="btn btn-sm btn-primary">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>
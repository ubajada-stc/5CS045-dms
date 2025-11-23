<?php 
$title = 'My Orders';
ob_start(); 
?>

<div class="page-header">
    <h1>My Orders</h1>
    <a href="/orders/create" class="btn btn-primary">Create New Order</a>
</div>

<div class="stats">
    <div class="stat-card pending">
        <div class="stat-icon">⏳</div>
        <div class="stat-content">
            <h3><?= $pendingCount ?></h3>
            <p>Pending Orders</p>
        </div>
    </div>
    <div class="stat-card active">
        <div class="stat-icon">🚚</div>
        <div class="stat-content">
            <h3><?= $activeCount ?></h3>
            <p>Active Orders</p>
        </div>
    </div>
    <div class="stat-card completed">
        <div class="stat-icon">✓</div>
        <div class="stat-content">
            <h3><?= $completedCount ?></h3>
            <p>Completed Orders</p>
        </div>
    </div>
</div>

<style>
.stats {
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card.pending .stat-icon {
    background: #fff3cd;
}

.stat-card.active .stat-icon {
    background: #cfe2ff;
}

.stat-card.completed .stat-icon {
    background: #d4edda;
}
</style>

<?php if (empty($orders)): ?>
    <div class="card text-center">
        <div class="empty-state">
            <h2>No orders yet</h2>
            <p>Create your first delivery order to get started!</p>
            <a href="/orders/create" class="btn btn-primary mt-2">Create Your First Order</a>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <table class="orders-table">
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
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($order->getOrderNumber()) ?></strong>
                        </td>
                        <td>
                            <div class="address-preview">
                                <?= htmlspecialchars(substr($order->getPickupAddress(), 0, 40)) ?>
                                <?php if (strlen($order->getPickupAddress()) > 40): ?>...<?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <div class="address-preview">
                                <?= htmlspecialchars(substr($order->getDeliveryAddress(), 0, 40)) ?>
                                <?php if (strlen($order->getDeliveryAddress()) > 40): ?>...<?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <?php
                            $statusClass = 'badge-secondary';
                            $statusLabel = ucfirst($order->getStatus());

                            switch ($order->getStatus()) {
                                case 'pending':
                                    $statusClass = 'badge-warning';
                                    break;
                                case 'assigned':
                                    $statusClass = 'badge-info';
                                    break;
                                case 'picked_up':
                                    $statusClass = 'badge-primary';
                                    break;
                                case 'in_transit':
                                    $statusClass = 'badge-primary';
                                    $statusLabel = 'In Transit';
                                    break;
                                case 'delivered':
                                    $statusClass = 'badge-success';
                                    break;
                                case 'cancelled':
                                    $statusClass = 'badge-danger';
                                    break;
                            }
                            ?>
                            <span class="badge <?= $statusClass ?>">
                                <?= $statusLabel ?>
                            </span>
                        </td>
                        <td>
                            <?php
                            $date = new DateTime($order->getCreatedAt());
                            echo $date->format('M d, Y g:i A');
                            ?>
                        </td>
                        <td>
                            <a href="/orders/view/<?= $order->getGuid() ?>" class="btn btn-sm btn-primary">View</a>
                            <?php if ($order->getStatus() === 'pending'): ?>
                                <form method="POST" action="/orders/cancel/<?= $order->getGuid() ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                    <button type="submit" class="btn btn-sm btn-danger">Cancel</button>
                                </form>
                            <?php endif; ?>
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
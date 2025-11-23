<?php
$title = 'Customer Dashboard';
ob_start();
?>

<div class="page-header">
    <h1>Customer Dashboard</h1>
</div>

<!-- Statistics Grid -->
<div class="stats-grid">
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
            <p>Active Deliveries</p>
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

<!-- Quick Actions -->
<div class="card">
    <h2>Quick Actions</h2>
    <div class="quick-actions">
        <a href="/orders/create" class="action-button primary">
            <div class="action-icon">📦</div>
            <div class="action-content">
                <strong>Create New Order</strong>
                <span>Start a new delivery request</span>
            </div>
        </a>

        <a href="/addresses" class="action-button secondary">
            <div class="action-icon">📍</div>
            <div class="action-content">
                <strong>Manage Addresses</strong>
                <span>View and edit your saved addresses</span>
            </div>
        </a>

        <a href="/orders" class="action-button secondary">
            <div class="action-icon">📋</div>
            <div class="action-content">
                <strong>View All Orders</strong>
                <span>See your complete order history</span>
            </div>
        </a>
    </div>
</div>

<!-- Recent Orders -->
<div class="card">
    <div class="card-header-section">
        <h2>Recent Orders</h2>
        <?php if (!empty($recentOrders)): ?>
            <a href="/orders" class="btn btn-secondary btn-sm">View All</a>
        <?php endif; ?>
    </div>

    <?php if (empty($recentOrders)): ?>
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <h3>No orders yet</h3>
            <p>You haven't placed any orders. Create your first order to get started!</p>
            <a href="/orders/create" class="btn btn-primary mt-2">Create New Order</a>
        </div>
    <?php else: ?>
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Status</th>
                    <th>Pickup</th>
                    <th>Delivery</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentOrders as $order): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($order->getOrderNumber()) ?></strong></td>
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
                                    $statusLabel = 'Picked Up';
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
                            <div class="address-preview">
                                <?= htmlspecialchars(substr($order->getPickupAddress(), 0, 30)) ?>
                                <?php if (strlen($order->getPickupAddress()) > 30): ?>...<?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <div class="address-preview">
                                <?= htmlspecialchars(substr($order->getDeliveryAddress(), 0, 30)) ?>
                                <?php if (strlen($order->getDeliveryAddress()) > 30): ?>...<?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <?php
                            $date = new DateTime($order->getCreatedAt());
                            echo $date->format('M d, g:i A');
                            ?>
                        </td>
                        <td>
                            <a href="/orders/view/<?= $order->getGuid() ?>" class="btn btn-sm btn-primary">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<style>
.page-header {
    margin-bottom: 30px;
}

.page-header h1 {
    margin: 0;
    font-size: 28px;
    color: #333;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    flex-shrink: 0;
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

.stat-content h3 {
    margin: 0 0 5px 0;
    font-size: 32px;
    color: #333;
}

.stat-content p {
    margin: 0;
    color: #666;
    font-size: 14px;
}

.card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.card h2 {
    margin-top: 0;
    margin-bottom: 20px;
    font-size: 20px;
    color: #333;
    border-bottom: 2px solid #007bff;
    padding-bottom: 10px;
}

.card-header-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.card-header-section h2 {
    margin: 0;
    border-bottom: none;
    padding-bottom: 0;
}

.quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 15px;
}

.action-button {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.2s;
    border: 2px solid transparent;
}

.action-button.primary {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
}

.action-button.primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
}

.action-button.secondary {
    background: #f8f9fa;
    border-color: #dee2e6;
    color: #333;
}

.action-button.secondary:hover {
    background: #e9ecef;
    border-color: #007bff;
}

.action-icon {
    font-size: 32px;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.action-content {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.action-content strong {
    font-size: 16px;
}

.action-button.primary .action-content strong {
    color: white;
}

.action-content span {
    font-size: 13px;
    opacity: 0.8;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-icon {
    font-size: 64px;
    margin-bottom: 20px;
    opacity: 0.5;
}

.empty-state h3 {
    margin: 0 0 10px 0;
    color: #333;
    font-size: 22px;
}

.empty-state p {
    color: #6c757d;
    margin-bottom: 20px;
    font-size: 15px;
}

.orders-table {
    width: 100%;
    border-collapse: collapse;
}

.orders-table th {
    text-align: left;
    font-weight: 600;
    padding: 12px;
    background: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    font-size: 14px;
}

.orders-table td {
    padding: 12px;
    border-bottom: 1px solid #dee2e6;
    vertical-align: middle;
}

.orders-table tr:last-child td {
    border-bottom: none;
}

.orders-table tr:hover {
    background-color: #f8f9fa;
}

.address-preview {
    max-width: 200px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    font-size: 13px;
}

.badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.badge-warning {
    background-color: #ffc107;
    color: #000;
}

.badge-info {
    background-color: #17a2b8;
    color: white;
}

.badge-primary {
    background-color: #007bff;
    color: white;
}

.badge-success {
    background-color: #28a745;
    color: white;
}

.badge-danger {
    background-color: #dc3545;
    color: white;
}

.badge-secondary {
    background-color: #6c757d;
    color: white;
}

.btn {
    display: inline-block;
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.2s;
}

.btn-primary {
    background-color: #007bff;
    color: white;
}

.btn-primary:hover {
    background-color: #0056b3;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background-color: #545b62;
}

.btn-sm {
    padding: 6px 12px;
    font-size: 13px;
}

.mt-2 {
    margin-top: 20px;
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }

    .quick-actions {
        grid-template-columns: 1fr;
    }

    .orders-table {
        font-size: 12px;
    }

    .orders-table th,
    .orders-table td {
        padding: 8px;
    }

    .address-preview {
        max-width: 120px;
    }
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
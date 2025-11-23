<?php
$title = 'All Orders';
ob_start();
?>

<div class="page-header">
    <h1>All Orders</h1>
    <div class="header-actions">
        <a href="/dashboard" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>

<?php if (empty($orders)): ?>
    <div class="card text-center">
        <div class="empty-state">
            <h2>No orders found</h2>
            <p>There are no orders in the system yet.</p>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Customer</th>
                    <th>Driver</th>
                    <th>Status</th>
                    <th>Pickup</th>
                    <th>Delivery</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($order->getOrderNumber()) ?></strong></td>
                        <td><?= htmlspecialchars($order->customerName ?? 'Unknown') ?></td>
                        <td>
                            <?php if ($order->driverName): ?>
                                <?= htmlspecialchars($order->driverName) ?>
                            <?php else: ?>
                                <span class="text-muted">Unassigned</span>
                            <?php endif; ?>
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
                                <?= htmlspecialchars(substr($order->getPickupAddress(), 0, 35)) ?>
                                <?php if (strlen($order->getPickupAddress()) > 35): ?>...<?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <div class="address-preview">
                                <?= htmlspecialchars(substr($order->getDeliveryAddress(), 0, 35)) ?>
                                <?php if (strlen($order->getDeliveryAddress()) > 35): ?>...<?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <?php
                            $date = new DateTime($order->getCreatedAt());
                            echo $date->format('M d, Y g:i A');
                            ?>
                        </td>
                        <td>
                            <a href="/dispatcher/orders/view/<?= $order->getGuid() ?>" class="btn btn-secondary btn-sm">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.page-header h1 {
    margin: 0;
    font-size: 28px;
    color: #333;
}

.header-actions {
    display: flex;
    gap: 10px;
}

.card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
}

.empty-state h2 {
    color: #6c757d;
    margin-bottom: 10px;
}

.empty-state p {
    color: #6c757d;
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
    max-width: 250px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    font-size: 13px;
}

.text-muted {
    color: #6c757d;
    font-style: italic;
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

@media (max-width: 1024px) {
    .orders-table {
        font-size: 12px;
    }

    .orders-table th,
    .orders-table td {
        padding: 8px;
    }

    .address-preview {
        max-width: 150px;
    }
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>
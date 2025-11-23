<?php
$title = 'Pending Orders';
ob_start();
?>

<div class="page-header">
    <h1>Pending Orders</h1>
    <div class="header-actions">
        <a href="/dispatcher/orders" class="btn btn-secondary">All Orders</a>
        <a href="/dashboard" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>

<?php if (empty($orders)): ?>
    <div class="card text-center">
        <div class="empty-state">
            <h2>No pending orders</h2>
            <p>All orders have been assigned to drivers.</p>
            <a href="/dispatcher/orders" class="btn btn-primary mt-2">View All Orders</a>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="alert alert-info">
            <strong><?= count($orders) ?></strong> order(s) awaiting driver assignment.
        </div>

        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Customer</th>
                    <th>Pickup Address</th>
                    <th>Pickup Time</th>
                    <th>Delivery Address</th>
                    <th>Delivery Time</th>
                    <th>Package</th>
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
                            <div class="address-info">
                                <div class="address-preview">
                                    <?= htmlspecialchars($order->getPickupAddress()) ?>
                                </div>
                                <?php if ($order->getPickupContactName()): ?>
                                    <small class="contact-info">
                                        <?= htmlspecialchars($order->getPickupContactName()) ?>
                                        <?php if ($order->getPickupContactPhone()): ?>
                                            - <?= htmlspecialchars($order->getPickupContactPhone()) ?>
                                        <?php endif; ?>
                                    </small>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <?php if ($order->getScheduledPickupTime()): ?>
                                <?php
                                $pickupTime = new DateTime($order->getScheduledPickupTime());
                                echo $pickupTime->format('M d, Y');
                                echo '<br><small>' . $pickupTime->format('g:i A') . '</small>';
                                ?>
                            <?php else: ?>
                                <span style="color: #999;">Not scheduled</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="address-info">
                                <div class="address-preview">
                                    <?= htmlspecialchars($order->getDeliveryAddress()) ?>
                                </div>
                                <small class="contact-info">
                                    <?= htmlspecialchars($order->getDeliveryContactName()) ?>
                                    - <?= htmlspecialchars($order->getDeliveryContactPhone()) ?>
                                </small>
                            </div>
                        </td>
                        <td>
                            <?php if ($order->getScheduledDeliveryTime()): ?>
                                <?php
                                $deliveryTime = new DateTime($order->getScheduledDeliveryTime());
                                echo $deliveryTime->format('M d, Y');
                                echo '<br><small>' . $deliveryTime->format('g:i A') . '</small>';
                                ?>
                            <?php else: ?>
                                <span style="color: #999;">Not scheduled</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($order->getPackageDescription()): ?>
                                <div class="package-info">
                                    <?= htmlspecialchars(substr($order->getPackageDescription(), 0, 30)) ?>
                                    <?php if (strlen($order->getPackageDescription()) > 30): ?>...<?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($order->getPackageWeight()): ?>
                                <small><?= $order->getPackageWeight() ?> kg</small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                            $date = new DateTime($order->getCreatedAt());
                            echo $date->format('M d, Y');
                            echo '<br><small>' . $date->format('g:i A') . '</small>';
                            ?>
                        </td>
                        <td>
                            <a href="/dispatcher/orders/view/<?= $order->getGuid() ?>" class="btn btn-sm btn-primary">
                                Assign Driver
                            </a>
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

.alert {
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 4px;
    border-left: 4px solid;
}

.alert-info {
    background-color: #d1ecf1;
    border-color: #17a2b8;
    color: #0c5460;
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
    margin-bottom: 20px;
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
    vertical-align: top;
}

.orders-table tr:last-child td {
    border-bottom: none;
}

.orders-table tr:hover {
    background-color: #f8f9fa;
}

.address-info {
    max-width: 300px;
}

.address-preview {
    font-size: 14px;
    margin-bottom: 5px;
    line-height: 1.4;
}

.contact-info {
    display: block;
    color: #6c757d;
    font-size: 12px;
}

.package-info {
    font-size: 13px;
    margin-bottom: 3px;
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

@media (max-width: 1024px) {
    .orders-table {
        font-size: 12px;
    }

    .orders-table th,
    .orders-table td {
        padding: 8px;
    }

    .address-info {
        max-width: 200px;
    }
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }

    .header-actions {
        flex-direction: column;
        width: 100%;
    }

    .header-actions .btn {
        width: 100%;
    }
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>
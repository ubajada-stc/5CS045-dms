<?php
$title = 'Dispatcher Dashboard';
ob_start();
?>

<div class="page-header">
    <h1>Dispatcher Dashboard</h1>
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
            <h3><?= $completedTodayCount ?></h3>
            <p>Completed Today</p>
        </div>
    </div>

    <div class="stat-card available">
        <div class="stat-icon">👥</div>
        <div class="stat-content">
            <h3><?= $availableDriversCount ?></h3>
            <p>Available Drivers</p>
        </div>
    </div>
</div>

<!-- Pending Orders Requiring Assignment -->
<div class="card">
    <div class="card-header-section">
        <h2>Pending Orders Requiring Assignment</h2>
        <a href="/dispatcher/orders/pending" class="btn btn-secondary btn-sm">View All</a>
    </div>

    <?php if (empty($recentPending)): ?>
        <div class="empty-state">
            <p>No pending orders at the moment.</p>
        </div>
    <?php else: ?>
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Customer</th>
                    <th>Pickup</th>
                    <th>Pickup Time</th>
                    <th>Delivery</th>
                    <th>Delivery Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentPending as $order): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($order->getOrderNumber()) ?></strong></td>
                        <td><?= htmlspecialchars($order->customerName ?? 'Unknown') ?></td>
                        <td>
                            <div class="address-preview">
                                <?= htmlspecialchars(substr($order->getPickupAddress(), 0, 30)) ?>
                                <?php if (strlen($order->getPickupAddress()) > 30): ?>...<?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <?php if ($order->getScheduledPickupTime()): ?>
                                <?php
                                $pickupTime = new DateTime($order->getScheduledPickupTime());
                                echo $pickupTime->format('M d, g:i A');
                                ?>
                            <?php else: ?>
                                <span style="color: #999;">Not scheduled</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="address-preview">
                                <?= htmlspecialchars(substr($order->getDeliveryAddress(), 0, 30)) ?>
                                <?php if (strlen($order->getDeliveryAddress()) > 30): ?>...<?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <?php if ($order->getScheduledDeliveryTime()): ?>
                                <?php
                                $deliveryTime = new DateTime($order->getScheduledDeliveryTime());
                                echo $deliveryTime->format('M d, g:i A');
                                ?>
                            <?php else: ?>
                                <span style="color: #999;">Not scheduled</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="/dispatcher/orders/view/<?= $order->getGuid() ?>" class="btn btn-primary btn-sm">Assign</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<!-- Active Deliveries -->
<div class="card">
    <div class="card-header-section">
        <h2>Active Deliveries</h2>
        <a href="/dispatcher/orders" class="btn btn-secondary btn-sm">View All</a>
    </div>

    <?php if (empty($recentActive)): ?>
        <div class="empty-state">
            <p>No active deliveries at the moment.</p>
        </div>
    <?php else: ?>
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Driver</th>
                    <th>Status</th>
                    <th>Pickup → Delivery</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentActive as $order): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($order->getOrderNumber()) ?></strong></td>
                        <td><?= htmlspecialchars($order->getDriverId() ?? 'Unassigned') ?></td>
                        <td>
                            <?php
                            $statusClass = 'badge-secondary';
                            $statusLabel = ucfirst($order->getStatus());

                            switch ($order->getStatus()) {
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
                            }
                            ?>
                            <span class="badge <?= $statusClass ?>">
                                <?= $statusLabel ?>
                            </span>
                        </td>
                        <td>
                            <div class="route-preview">
                                <?= htmlspecialchars(substr($order->getPickupAddress(), 0, 20)) ?>...
                                →
                                <?= htmlspecialchars(substr($order->getDeliveryAddress(), 0, 20)) ?>...
                            </div>
                        </td>
                        <td>
                            <a href="/dispatcher/orders/view/<?= $order->getGuid() ?>" class="btn btn-secondary btn-sm">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<!-- Available Drivers -->
<div class="card">
    <div class="card-header-section">
        <h2>Available Drivers</h2>
        <a href="/dispatcher/drivers" class="btn btn-secondary btn-sm">View All</a>
    </div>

    <?php if (empty($availableDrivers)): ?>
        <div class="empty-state">
            <p>No available drivers at the moment.</p>
        </div>
    <?php else: ?>
        <div class="drivers-grid">
            <?php foreach (array_slice($availableDrivers, 0, 6) as $driver): ?>
                <div class="driver-card">
                    <div class="driver-info">
                        <strong>Driver ID: <?= $driver->getUserId() ?></strong>
                        <p><?= htmlspecialchars($driver->getVehicleType() ?? 'Unknown') ?> - <?= htmlspecialchars($driver->getVehiclePlate() ?? '') ?></p>
                        <div class="driver-stats">
                            <span>📦 <?= $driver->getTotalDeliveries() ?> deliveries</span>
                        </div>
                    </div>
                    <span class="badge badge-success">Available</span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
<?php
$title = 'Driver Details';
ob_start();
?>

<div class="page-header">
    <h1>Driver Details</h1>
    <div class="header-actions">
        <a href="/dispatcher/drivers/edit/<?= $user->getGuid() ?>" class="btn btn-primary">Edit Driver</a>
        <a href="/dispatcher/drivers/change-password/<?= $user->getGuid() ?>" class="btn btn-warning">Change Password</a>
        <a href="/dispatcher/drivers" class="btn btn-secondary">Back to Drivers</a>
    </div>
</div>

<!-- Driver Information -->
<div class="card">
    <h2>Driver Information</h2>
    <div class="info-grid">
        <div class="info-item">
            <label>Driver ID:</label>
            <strong><?= $driver->getUserId() ?></strong>
        </div>
        <div class="info-item">
            <label>Full Name:</label>
            <p><?= htmlspecialchars($user->getFullName()) ?></p>
        </div>
        <div class="info-item">
            <label>Email:</label>
            <p><?= htmlspecialchars($user->getEmail()) ?></p>
        </div>
        <div class="info-item">
            <label>Phone:</label>
            <p><?= htmlspecialchars($user->getPhone() ?? 'Not provided') ?></p>
        </div>
        <div class="info-item">
            <label>Status:</label>
            <?php
            $badge = $driver->getAvailabilityBadge();
            ?>
            <span class="badge <?= $badge['class'] ?>">
                <?= $badge['label'] ?>
            </span>
        </div>
        <div class="info-item">
            <label>Member Since:</label>
            <p>
                <?php
                $date = new DateTime($user->getCreatedAt());
                echo $date->format('M d, Y');
                ?>
            </p>
        </div>
    </div>
</div>

<!-- Vehicle Information -->
<div class="card">
    <h2>Vehicle Information</h2>
    <div class="info-grid">
        <div class="info-item">
            <label>Vehicle Type:</label>
            <p><?= htmlspecialchars($driver->getVehicleType() ?? 'Not set') ?></p>
        </div>
        <div class="info-item">
            <label>Vehicle Plate:</label>
            <p><?= htmlspecialchars($driver->getVehiclePlate() ?? 'Not set') ?></p>
        </div>
        <div class="info-item">
            <label>License Number:</label>
            <p><?= htmlspecialchars($driver->getLicenseNumber() ?? 'Not set') ?></p>
        </div>
    </div>
</div>

<!-- Driver Statistics -->
<div class="card">
    <h2>Performance Statistics</h2>
    <div class="stats-grid">
        <div class="stat-box">
            <div class="stat-icon" style="background: #007bff;">📦</div>
            <div class="stat-content">
                <h3><?= $driver->getTotalDeliveries() ?></h3>
                <p>Total Deliveries</p>
            </div>
        </div>
    </div>
</div>

<!-- Location Information -->
<?php if ($driver->hasLocation()): ?>
<div class="card">
    <h2>Location Information</h2>
    <div class="info-grid">
        <div class="info-item">
            <label>Latitude:</label>
            <p><?= $driver->getCurrentLocationLat() ?></p>
        </div>
        <div class="info-item">
            <label>Longitude:</label>
            <p><?= $driver->getCurrentLocationLng() ?></p>
        </div>
        <?php if ($driver->getLastLocationUpdate()): ?>
        <div class="info-item">
            <label>Last Updated:</label>
            <p>
                <?php
                $date = new DateTime($driver->getLastLocationUpdate());
                echo $date->format('M d, Y g:i A');
                ?>
            </p>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<!-- Assigned Orders -->
<div class="card">
    <div class="card-header-section">
        <h2>Assigned Deliveries</h2>
    </div>

    <?php if (empty($assignedOrders)): ?>
        <div class="empty-state">
            <p>No deliveries assigned to this driver.</p>
        </div>
    <?php else: ?>
        <?php
        // Separate orders by status
        $activeOrders = [];
        $completedOrders = [];

        foreach ($assignedOrders as $order) {
            if (in_array($order->getStatus(), ['assigned', 'picked_up', 'in_transit'])) {
                $activeOrders[] = $order;
            } else {
                $completedOrders[] = $order;
            }
        }
        ?>

        <?php if (!empty($activeOrders)): ?>
            <h3>Active Deliveries (<?= count($activeOrders) ?>)</h3>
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
                    <?php foreach ($activeOrders as $order): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($order->getOrderNumber()) ?></strong></td>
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
                                <a href="/dispatcher/orders/view/<?= $order->getGuid() ?>" class="btn btn-sm btn-primary">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <?php if (!empty($completedOrders)): ?>
            <h3 class="mt-3">Delivery History (<?= count($completedOrders) ?>)</h3>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Status</th>
                        <th>Route</th>
                        <th>Completed</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($completedOrders, 0, 10) as $order): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($order->getOrderNumber()) ?></strong></td>
                            <td>
                                <?php
                                $statusClass = $order->getStatus() === 'delivered' ? 'badge-success' : 'badge-secondary';
                                $statusLabel = ucfirst($order->getStatus());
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
                                <?php
                                $date = new DateTime($order->getUpdatedAt());
                                echo $date->format('M d, Y');
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (count($completedOrders) > 10): ?>
                <p class="text-muted mt-2">Showing 10 of <?= count($completedOrders) ?> completed deliveries</p>
            <?php endif; ?>
        <?php endif; ?>
    <?php endif; ?>
</div>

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

.card h3 {
    margin-top: 20px;
    margin-bottom: 15px;
    font-size: 18px;
    color: #555;
}

.card-header-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header-section h2 {
    border-bottom: none;
    padding-bottom: 0;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.info-item {
    display: flex;
    flex-direction: column;
}

.info-item label {
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
    font-size: 14px;
}

.info-item p,
.info-item strong {
    margin: 0;
    color: #333;
    font-size: 15px;
}

.badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
}

.badge-success {
    background-color: #28a745;
    color: white;
}

.badge-warning {
    background-color: #ffc107;
    color: #000;
}

.badge-secondary {
    background-color: #6c757d;
    color: white;
}

.badge-info {
    background-color: #17a2b8;
    color: white;
}

.badge-primary {
    background-color: #007bff;
    color: white;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.stat-box {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: white;
}

.stat-content h3 {
    margin: 0 0 5px 0;
    font-size: 28px;
    color: #333;
}

.stat-content p {
    margin: 0;
    color: #666;
    font-size: 14px;
}

.empty-state {
    text-align: center;
    padding: 30px 20px;
    color: #6c757d;
}

.orders-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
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

.address-preview {
    max-width: 250px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    font-size: 13px;
}

.route-preview {
    font-size: 13px;
    color: #666;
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

.btn-warning {
    background-color: #ffc107;
    color: #333;
}

.btn-warning:hover {
    background-color: #e0a800;
}

.btn-sm {
    padding: 6px 12px;
    font-size: 13px;
}

.text-muted {
    color: #6c757d;
    font-size: 14px;
}

.mt-2 {
    margin-top: 20px;
}

.mt-3 {
    margin-top: 30px;
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }

    .info-grid {
        grid-template-columns: 1fr;
    }

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .orders-table {
        font-size: 12px;
    }

    .orders-table th,
    .orders-table td {
        padding: 8px;
    }
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>
<?php
$title = 'Driver Dashboard';
ob_start();
?>

<div class="page-header">
    <h1>Driver Dashboard</h1>
    <div class="header-actions">
        <a href="/availability" class="btn btn-secondary">Manage Availability</a>
    </div>
</div>

<!-- Driver Stats -->
<div class="stats-grid">
    <div class="stat-card ready">
        <div class="stat-icon">📦</div>
        <div class="stat-content">
            <h3><?= count($readyToPickup) ?></h3>
            <p>Ready to Pick Up</p>
        </div>
    </div>

    <div class="stat-card active">
        <div class="stat-icon">🚚</div>
        <div class="stat-content">
            <h3><?= count($inProgress) + count($readyToDeliver) ?></h3>
            <p>In Progress</p>
        </div>
    </div>

    <div class="stat-card completed">
        <div class="stat-icon">✓</div>
        <div class="stat-content">
            <h3><?= count($completedToday) ?></h3>
            <p>Completed Today</p>
        </div>
    </div>
</div>

<!-- Current Status -->
<div class="card">
    <h2>Current Status</h2>
    <div class="status-container">
        <?php
        $badge = $driver->getAvailabilityBadge();
        ?>
        <div class="status-item">
            <label>Availability:</label>
            <span class="badge <?= $badge['class'] ?>"><?= $badge['label'] ?></span>
        </div>
        <div class="status-item">
            <label>Vehicle:</label>
            <p><?= htmlspecialchars($driver->getVehicleType() ?? 'Not set') ?> - <?= htmlspecialchars($driver->getVehiclePlate() ?? '') ?></p>
        </div>
    </div>
</div>

<!-- Ready to Pick Up -->
<?php if (!empty($readyToPickup)): ?>
<div class="card">
    <h2>📦 Ready to Pick Up (<?= count($readyToPickup) ?>)</h2>
    <div class="deliveries-list">
        <?php foreach ($readyToPickup as $delivery): ?>
            <div class="delivery-card">
                <div class="delivery-header">
                    <strong><?= htmlspecialchars($delivery->getOrderNumber()) ?></strong>
                    <span class="badge badge-info">Assigned</span>
                </div>
                <div class="delivery-details">
                    <div class="delivery-row">
                        <span class="label">📍 Pickup:</span>
                        <span class="value"><?= htmlspecialchars(substr($delivery->getPickupAddress(), 0, 50)) ?><?= strlen($delivery->getPickupAddress()) > 50 ? '...' : '' ?></span>
                    </div>
                    <div class="delivery-row">
                        <span class="label">🚩 Delivery:</span>
                        <span class="value"><?= htmlspecialchars(substr($delivery->getDeliveryAddress(), 0, 50)) ?><?= strlen($delivery->getDeliveryAddress()) > 50 ? '...' : '' ?></span>
                    </div>
                    <?php if ($delivery->getScheduledPickupTime()): ?>
                    <div class="delivery-row">
                        <span class="label">🕐 Scheduled:</span>
                        <span class="value">
                            <?php
                            $scheduledTime = new DateTime($delivery->getScheduledPickupTime());
                            echo $scheduledTime->format('M d, Y g:i A');
                            ?>
                        </span>
                    </div>
                    <?php endif; ?>
                    <?php if ($delivery->getPackageDescription()): ?>
                    <div class="delivery-row">
                        <span class="label">📦 Package:</span>
                        <span class="value"><?= htmlspecialchars(substr($delivery->getPackageDescription(), 0, 40)) ?><?= strlen($delivery->getPackageDescription()) > 40 ? '...' : '' ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="delivery-actions">
                    <form method="POST" action="/deliveries/update-status/<?= $delivery->getGuid() ?>" style="display: inline;">
                        <input type="hidden" name="status" value="picked_up">
                        <input type="hidden" name="notes" value="">
                        <button type="submit" class="btn btn-success">✓ Mark as Picked Up</button>
                    </form>
                    <a href="/deliveries/view/<?= $delivery->getGuid() ?>" class="btn btn-secondary">View Details</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- In Progress (Picked Up) -->
<?php if (!empty($inProgress)): ?>
<div class="card">
    <h2>📦 Picked Up - Ready for Transit (<?= count($inProgress) ?>)</h2>
    <div class="deliveries-list">
        <?php foreach ($inProgress as $delivery): ?>
            <div class="delivery-card">
                <div class="delivery-header">
                    <strong><?= htmlspecialchars($delivery->getOrderNumber()) ?></strong>
                    <span class="badge badge-primary">Picked Up</span>
                </div>
                <div class="delivery-details">
                    <div class="delivery-row">
                        <span class="label">📍 Pickup:</span>
                        <span class="value"><?= htmlspecialchars(substr($delivery->getPickupAddress(), 0, 50)) ?><?= strlen($delivery->getPickupAddress()) > 50 ? '...' : '' ?></span>
                    </div>
                    <div class="delivery-row">
                        <span class="label">🚩 Delivery:</span>
                        <span class="value"><?= htmlspecialchars(substr($delivery->getDeliveryAddress(), 0, 50)) ?><?= strlen($delivery->getDeliveryAddress()) > 50 ? '...' : '' ?></span>
                    </div>
                    <?php if ($delivery->getPackageDescription()): ?>
                    <div class="delivery-row">
                        <span class="label">📦 Package:</span>
                        <span class="value"><?= htmlspecialchars(substr($delivery->getPackageDescription(), 0, 40)) ?><?= strlen($delivery->getPackageDescription()) > 40 ? '...' : '' ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="delivery-actions">
                    <form method="POST" action="/deliveries/update-status/<?= $delivery->getGuid() ?>" style="display: inline;">
                        <input type="hidden" name="status" value="in_transit">
                        <input type="hidden" name="notes" value="">
                        <button type="submit" class="btn btn-warning">🚚 Mark as In Transit</button>
                    </form>
                    <a href="/deliveries/view/<?= $delivery->getGuid() ?>" class="btn btn-secondary">View Details</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Ready to Deliver (In Transit) -->
<?php if (!empty($readyToDeliver)): ?>
<div class="card">
    <h2>🚚 In Transit - Ready to Deliver (<?= count($readyToDeliver) ?>)</h2>
    <div class="deliveries-list">
        <?php foreach ($readyToDeliver as $delivery): ?>
            <div class="delivery-card">
                <div class="delivery-header">
                    <strong><?= htmlspecialchars($delivery->getOrderNumber()) ?></strong>
                    <span class="badge badge-warning">In Transit</span>
                </div>
                <div class="delivery-details">
                    <div class="delivery-row">
                        <span class="label">🚩 Delivery:</span>
                        <span class="value"><?= htmlspecialchars(substr($delivery->getDeliveryAddress(), 0, 50)) ?><?= strlen($delivery->getDeliveryAddress()) > 50 ? '...' : '' ?></span>
                    </div>
                    <div class="delivery-row">
                        <span class="label">📞 Contact:</span>
                        <span class="value"><?= htmlspecialchars($delivery->getDeliveryContactName()) ?> - <?= htmlspecialchars($delivery->getDeliveryContactPhone()) ?></span>
                    </div>
                    <?php if ($delivery->getPackageDescription()): ?>
                    <div class="delivery-row">
                        <span class="label">📦 Package:</span>
                        <span class="value"><?= htmlspecialchars(substr($delivery->getPackageDescription(), 0, 40)) ?><?= strlen($delivery->getPackageDescription()) > 40 ? '...' : '' ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if ($delivery->getSpecialInstructions()): ?>
                    <div class="delivery-row special">
                        <span class="label">⚠️ Special:</span>
                        <span class="value"><?= htmlspecialchars(substr($delivery->getSpecialInstructions(), 0, 60)) ?><?= strlen($delivery->getSpecialInstructions()) > 60 ? '...' : '' ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="delivery-actions">
                    <form method="POST" action="/deliveries/update-status/<?= $delivery->getGuid() ?>" style="display: inline;">
                        <input type="hidden" name="status" value="delivered">
                        <input type="hidden" name="notes" value="">
                        <button type="submit" class="btn btn-success">✓ Mark as Delivered</button>
                    </form>
                    <a href="/deliveries/view/<?= $delivery->getGuid() ?>" class="btn btn-secondary">View Details</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Completed Today -->
<?php if (!empty($completedToday)): ?>
<div class="card">
    <h2>✅ Completed Today (<?= count($completedToday) ?>)</h2>
    <div class="deliveries-list">
        <?php foreach ($completedToday as $delivery): ?>
            <div class="delivery-card completed">
                <div class="delivery-header">
                    <strong><?= htmlspecialchars($delivery->getOrderNumber()) ?></strong>
                    <span class="badge badge-success">Delivered</span>
                </div>
                <div class="delivery-details">
                    <div class="delivery-row">
                        <span class="label">🚩 Delivered to:</span>
                        <span class="value"><?= htmlspecialchars(substr($delivery->getDeliveryAddress(), 0, 50)) ?><?= strlen($delivery->getDeliveryAddress()) > 50 ? '...' : '' ?></span>
                    </div>
                    <div class="delivery-row">
                        <span class="label">🕐 Completed:</span>
                        <span class="value">
                            <?php
                            $completedTime = new DateTime($delivery->getUpdatedAt());
                            echo $completedTime->format('g:i A');
                            ?>
                        </span>
                    </div>
                </div>
                <div class="delivery-actions">
                    <a href="/deliveries/view/<?= $delivery->getGuid() ?>" class="btn btn-secondary">View Details</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- No Deliveries -->
<?php if (empty($readyToPickup) && empty($inProgress) && empty($readyToDeliver) && empty($completedToday)): ?>
<div class="card">
    <div class="empty-state">
        <h3>No Deliveries Assigned</h3>
        <p>You don't have any deliveries at the moment.</p>
        <p>Make sure your availability is set to "Available" to receive new assignments.</p>
        <a href="/availability" class="btn btn-primary mt-2">Update Availability</a>
    </div>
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

.stat-card.ready .stat-icon {
    background: #cfe2ff;
}

.stat-card.active .stat-icon {
    background: #fff3cd;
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
}

.status-container {
    display: grid;
    gap: 15px;
    margin-top: 15px;
}

.status-item {
    padding-bottom: 10px;
    border-bottom: 1px solid #e0e0e0;
}

.status-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.status-item label {
    display: block;
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
}

.status-item p {
    margin: 0;
    color: #333;
}

.deliveries-list {
    display: grid;
    gap: 15px;
    margin-top: 20px;
}

.delivery-card {
    background: #f8f9fa;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 15px;
    transition: box-shadow 0.2s;
}

.delivery-card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.delivery-card.completed {
    opacity: 0.8;
    background: #f0f9f4;
    border-color: #c3e6cb;
}

.delivery-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 2px solid #e0e0e0;
}

.delivery-header strong {
    font-size: 16px;
    color: #333;
}

.delivery-details {
    margin-bottom: 15px;
}

.delivery-row {
    display: flex;
    gap: 10px;
    margin-bottom: 8px;
    font-size: 14px;
}

.delivery-row .label {
    color: #666;
    font-weight: 600;
    min-width: 90px;
    flex-shrink: 0;
}

.delivery-row .value {
    color: #333;
    flex: 1;
}

.delivery-row.special {
    background: #fff3cd;
    padding: 8px;
    border-radius: 4px;
    margin-top: 5px;
}

.delivery-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.delivery-actions form {
    flex: 1;
    min-width: 180px;
}

.delivery-actions .btn {
    width: 100%;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state h3 {
    margin-top: 0;
    color: #333;
    font-size: 22px;
}

.empty-state p {
    color: #6c757d;
    margin-bottom: 10px;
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

.badge-primary {
    background-color: #007bff;
    color: white;
}

.badge-info {
    background-color: #17a2b8;
    color: white;
}

.mt-2 {
    margin-top: 20px;
}

.btn {
    display: inline-block;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.2s;
    text-align: center;
}

.btn-primary {
    background-color: #007bff;
    color: white;
}

.btn-primary:hover {
    background-color: #0056b3;
}

.btn-success {
    background-color: #28a745;
    color: white;
}

.btn-success:hover {
    background-color: #218838;
}

.btn-warning {
    background-color: #ffc107;
    color: #000;
}

.btn-warning:hover {
    background-color: #e0a800;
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

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .delivery-actions {
        flex-direction: column;
    }

    .delivery-actions form {
        width: 100%;
    }

    .delivery-row {
        flex-direction: column;
        gap: 5px;
    }

    .delivery-row .label {
        min-width: auto;
    }
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>

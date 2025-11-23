<?php
$title = 'Order Details - ' . $order->getOrderNumber();
ob_start();
?>

<div class="page-header">
    <h1>Order Details</h1>
    <a href="/orders" class="btn btn-secondary">Back to Orders</a>
</div>

<div class="order-details-container">
    <!-- Order Summary Card -->
    <div class="card">
        <h2>Order Summary</h2>
        <div class="order-info-grid">
            <div class="info-item">
                <label>Order Number:</label>
                <strong><?= htmlspecialchars($order->getOrderNumber()) ?></strong>
            </div>
            <div class="info-item">
                <label>Status:</label>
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
            </div>
            <div class="info-item">
                <label>Created:</label>
                <span>
                    <?php
                    $date = new DateTime($order->getCreatedAt());
                    echo $date->format('M d, Y g:i A');
                    ?>
                </span>
            </div>
            <?php if ($order->getPrice()): ?>
            <div class="info-item">
                <label>Price:</label>
                <strong>$<?= number_format($order->getPrice(), 2) ?></strong>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Pickup Details Card -->
    <div class="card">
        <h2>Pickup Details</h2>
        <div class="address-section">
            <div class="info-item">
                <label>Address:</label>
                <p><?= nl2br(htmlspecialchars($order->getPickupAddress())) ?></p>
            </div>
            <?php if ($order->getPickupContactName()): ?>
            <div class="info-item">
                <label>Contact Name:</label>
                <p><?= htmlspecialchars($order->getPickupContactName()) ?></p>
            </div>
            <?php endif; ?>
            <?php if ($order->getPickupContactPhone()): ?>
            <div class="info-item">
                <label>Contact Phone:</label>
                <p><?= htmlspecialchars($order->getPickupContactPhone()) ?></p>
            </div>
            <?php endif; ?>
            <?php if ($order->getScheduledPickupTime()): ?>
            <div class="info-item">
                <label>Scheduled Pickup:</label>
                <p>
                    <?php
                    $pickupDate = new DateTime($order->getScheduledPickupTime());
                    echo $pickupDate->format('M d, Y g:i A');
                    ?>
                </p>
            </div>
            <?php endif; ?>
            <?php if ($order->getPickupLat() && $order->getPickupLng()): ?>
            <div class="info-item">
                <label>Coordinates:</label>
                <p><?= htmlspecialchars($order->getPickupLat()) ?>, <?= htmlspecialchars($order->getPickupLng()) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Delivery Details Card -->
    <div class="card">
        <h2>Delivery Details</h2>
        <div class="address-section">
            <div class="info-item">
                <label>Address:</label>
                <p><?= nl2br(htmlspecialchars($order->getDeliveryAddress())) ?></p>
            </div>
            <?php if ($order->getDeliveryContactName()): ?>
            <div class="info-item">
                <label>Contact Name:</label>
                <p><?= htmlspecialchars($order->getDeliveryContactName()) ?></p>
            </div>
            <?php endif; ?>
            <?php if ($order->getDeliveryContactPhone()): ?>
            <div class="info-item">
                <label>Contact Phone:</label>
                <p><?= htmlspecialchars($order->getDeliveryContactPhone()) ?></p>
            </div>
            <?php endif; ?>
            <?php if ($order->getScheduledDeliveryTime()): ?>
            <div class="info-item">
                <label>Scheduled Delivery:</label>
                <p>
                    <?php
                    $scheduledDeliveryDate = new DateTime($order->getScheduledDeliveryTime());
                    echo $scheduledDeliveryDate->format('M d, Y g:i A');
                    ?>
                </p>
            </div>
            <?php endif; ?>
            <?php if ($order->getEstimatedDeliveryTime()): ?>
            <div class="info-item">
                <label>Estimated Delivery:</label>
                <p>
                    <?php
                    $deliveryDate = new DateTime($order->getEstimatedDeliveryTime());
                    echo $deliveryDate->format('M d, Y g:i A');
                    ?>
                </p>
            </div>
            <?php endif; ?>
            <?php if ($order->getDeliveryLat() && $order->getDeliveryLng()): ?>
            <div class="info-item">
                <label>Coordinates:</label>
                <p><?= htmlspecialchars($order->getDeliveryLat()) ?>, <?= htmlspecialchars($order->getDeliveryLng()) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Package Details Card -->
    <div class="card">
        <h2>Package Details</h2>
        <div class="package-section">
            <?php if ($order->getPackageDescription()): ?>
            <div class="info-item">
                <label>Description:</label>
                <p><?= nl2br(htmlspecialchars($order->getPackageDescription())) ?></p>
            </div>
            <?php endif; ?>
            <?php if ($order->getPackageWeight()): ?>
            <div class="info-item">
                <label>Weight:</label>
                <p><?= htmlspecialchars($order->getPackageWeight()) ?> kg</p>
            </div>
            <?php endif; ?>
            <?php if ($order->getPackageSize()): ?>
            <div class="info-item">
                <label>Size:</label>
                <p><?= ucfirst(htmlspecialchars($order->getPackageSize())) ?></p>
            </div>
            <?php endif; ?>
            <?php if ($order->getSpecialInstructions()): ?>
            <div class="info-item">
                <label>Special Instructions:</label>
                <p><?= nl2br(htmlspecialchars($order->getSpecialInstructions())) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Status History Timeline -->
    <?php if (!empty($statusHistory)): ?>
    <div class="card">
        <h2>Order Timeline</h2>
        <div class="timeline">
            <?php foreach ($statusHistory as $history): ?>
                <?php
                $statusInfo = $history->getStatusInfo();
                $date = new DateTime($history->getCreatedAt());
                ?>
                <div class="timeline-item">
                    <div class="timeline-icon">
                        <?= $statusInfo['icon'] ?>
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-header">
                            <strong><?= $statusInfo['label'] ?></strong>
                            <span class="timeline-time"><?= $date->format('M d, Y g:i A') ?></span>
                        </div>
                        <?php if ($history->getNotes()): ?>
                            <div class="timeline-notes">
                                <?= htmlspecialchars($history->getNotes()) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Actions -->
    <div class="card">
        <div class="form-actions">
            <?php if ($order->getStatus() === 'pending'): ?>
                <form method="POST" action="/orders/cancel/<?= $order->getGuid() ?>" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                    <button type="submit" class="btn btn-danger">Cancel Order</button>
                </form>
            <?php endif; ?>
            <a href="/orders" class="btn btn-secondary">Back to Orders</a>
        </div>
    </div>
</div>

<style>
.order-details-container {
    max-width: 900px;
    margin: 0 auto;
}

.order-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 15px;
}

.info-item {
    margin-bottom: 15px;
}

.info-item label {
    display: block;
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
}

.info-item p,
.info-item span {
    margin: 0;
    color: #333;
}

.address-section,
.package-section {
    margin-top: 15px;
}

.card h2 {
    margin-top: 0;
    margin-bottom: 20px;
    color: #333;
    border-bottom: 2px solid #e0e0e0;
    padding-bottom: 10px;
}

.badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 4px;
    font-size: 14px;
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

/* Timeline styles */
.timeline {
    position: relative;
    padding-left: 0;
}

.timeline-item {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
    position: relative;
}

.timeline-item:not(:last-child)::after {
    content: '';
    position: absolute;
    left: 19px;
    top: 40px;
    bottom: -20px;
    width: 2px;
    background-color: #e0e0e0;
}

.timeline-icon {
    flex-shrink: 0;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #f8f9fa;
    border: 2px solid #007bff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    z-index: 1;
}

.timeline-content {
    flex: 1;
    padding-top: 5px;
}

.timeline-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 5px;
}

.timeline-header strong {
    color: #333;
    font-size: 16px;
}

.timeline-time {
    color: #666;
    font-size: 13px;
}

.timeline-notes {
    color: #555;
    font-size: 14px;
    padding: 8px 12px;
    background-color: #f8f9fa;
    border-radius: 4px;
    margin-top: 5px;
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>
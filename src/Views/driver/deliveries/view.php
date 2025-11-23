<?php
$title = 'Delivery Details';
ob_start();
?>

<div class="page-header">
    <h1>Delivery Details</h1>
    <div class="header-actions">
        <a href="/deliveries" class="btn btn-secondary">Back to Deliveries</a>
    </div>
</div>

<!-- Order Information Card -->
<div class="card">
    <h2>Order Information</h2>
    <div class="info-grid">
        <div class="info-item">
            <label>Order Number:</label>
            <strong><?= htmlspecialchars($delivery->getOrderNumber()) ?></strong>
        </div>
        <div class="info-item">
            <label>Status:</label>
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
        </div>
        <div class="info-item">
            <label>Created:</label>
            <p>
                <?php
                $date = new DateTime($delivery->getCreatedAt());
                echo $date->format('M d, Y g:i A');
                ?>
            </p>
        </div>
        <?php if ($delivery->getScheduledPickupTime()): ?>
        <div class="info-item">
            <label>Scheduled Pickup:</label>
            <p>
                <?php
                $pickupDate = new DateTime($delivery->getScheduledPickupTime());
                echo $pickupDate->format('M d, Y g:i A');
                ?>
            </p>
        </div>
        <?php endif; ?>
        <?php if ($delivery->getScheduledDeliveryTime()): ?>
        <div class="info-item">
            <label>Scheduled Delivery:</label>
            <p>
                <?php
                $scheduledDeliveryDate = new DateTime($delivery->getScheduledDeliveryTime());
                echo $scheduledDeliveryDate->format('M d, Y g:i A');
                ?>
            </p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Pickup Details -->
<div class="card">
    <h2>Pickup Information</h2>
    <div class="info-grid">
        <div class="info-item full-width">
            <label>Pickup Address:</label>
            <p><?= htmlspecialchars($delivery->getPickupAddress()) ?></p>
        </div>
        <?php if ($delivery->getPickupContactName()): ?>
        <div class="info-item">
            <label>Contact Name:</label>
            <p><?= htmlspecialchars($delivery->getPickupContactName()) ?></p>
        </div>
        <?php endif; ?>
        <?php if ($delivery->getPickupContactPhone()): ?>
        <div class="info-item">
            <label>Contact Phone:</label>
            <p><a href="tel:<?= htmlspecialchars($delivery->getPickupContactPhone()) ?>"><?= htmlspecialchars($delivery->getPickupContactPhone()) ?></a></p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Delivery Details -->
<div class="card">
    <h2>Delivery Information</h2>
    <div class="info-grid">
        <div class="info-item full-width">
            <label>Delivery Address:</label>
            <p><?= htmlspecialchars($delivery->getDeliveryAddress()) ?></p>
        </div>
        <?php if ($delivery->getDeliveryContactName()): ?>
        <div class="info-item">
            <label>Contact Name:</label>
            <p><?= htmlspecialchars($delivery->getDeliveryContactName()) ?></p>
        </div>
        <?php endif; ?>
        <?php if ($delivery->getDeliveryContactPhone()): ?>
        <div class="info-item">
            <label>Contact Phone:</label>
            <p><a href="tel:<?= htmlspecialchars($delivery->getDeliveryContactPhone()) ?>"><?= htmlspecialchars($delivery->getDeliveryContactPhone()) ?></a></p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Package Details -->
<div class="card">
    <h2>Package Information</h2>
    <div class="info-grid">
        <?php if ($delivery->getPackageDescription()): ?>
        <div class="info-item">
            <label>Package Description:</label>
            <p><?= htmlspecialchars($delivery->getPackageDescription()) ?></p>
        </div>
        <?php endif; ?>
        <?php if ($delivery->getPackageWeight()): ?>
        <div class="info-item">
            <label>Weight:</label>
            <p><?= htmlspecialchars($delivery->getPackageWeight()) ?> kg</p>
        </div>
        <?php endif; ?>
        <?php if ($delivery->getPackageSize()): ?>
        <div class="info-item">
            <label>Package Size:</label>
            <p><?= htmlspecialchars($delivery->getPackageSize()) ?></p>
        </div>
        <?php endif; ?>
        <?php if ($delivery->getPrice()): ?>
        <div class="info-item">
            <label>Delivery Fee:</label>
            <p>$<?= number_format($delivery->getPrice(), 2) ?></p>
        </div>
        <?php endif; ?>
        <?php if ($delivery->getSpecialInstructions()): ?>
        <div class="info-item full-width">
            <label>Special Instructions:</label>
            <p><?= nl2br(htmlspecialchars($delivery->getSpecialInstructions())) ?></p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Status History -->
<?php if (!empty($statusHistory)): ?>
<div class="card">
    <h2>Delivery Timeline</h2>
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

<!-- Status Update Form -->
<?php if (in_array($delivery->getStatus(), ['assigned', 'picked_up', 'in_transit'])): ?>
<div class="card">
    <h2>Update Delivery Status</h2>

    <?php
    // Determine next status
    $nextStatus = '';
    $nextStatusLabel = '';

    switch ($delivery->getStatus()) {
        case 'assigned':
            $nextStatus = 'picked_up';
            $nextStatusLabel = 'Mark as Picked Up';
            break;
        case 'picked_up':
            $nextStatus = 'in_transit';
            $nextStatusLabel = 'Mark as In Transit';
            break;
        case 'in_transit':
            $nextStatus = 'delivered';
            $nextStatusLabel = 'Mark as Delivered';
            break;
    }
    ?>

    <form method="POST" action="/deliveries/update-status/<?= $delivery->getGuid() ?>" class="status-update-form">
        <input type="hidden" name="status" value="<?= $nextStatus ?>">

        <div class="form-group">
            <label for="notes">Notes (optional):</label>
            <textarea
                id="notes"
                name="notes"
                rows="3"
                class="form-control"
                placeholder="Add any notes about this status update..."
            ></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <?= $nextStatusLabel ?>
            </button>
        </div>
    </form>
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

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.info-item {
    display: flex;
    flex-direction: column;
}

.info-item.full-width {
    grid-column: 1 / -1;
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

.info-item a {
    color: #007bff;
    text-decoration: none;
}

.info-item a:hover {
    text-decoration: underline;
}

.badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
}

.badge-info {
    background-color: #17a2b8;
    color: white;
}

.badge-primary {
    background-color: #007bff;
    color: white;
}

.badge-warning {
    background-color: #ffc107;
    color: #000;
}

.badge-success {
    background-color: #28a745;
    color: white;
}

.badge-secondary {
    background-color: #6c757d;
    color: white;
}

.status-update-form {
    max-width: 600px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
}

.form-control {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    font-family: inherit;
    resize: vertical;
}

.form-control:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
}

.form-actions {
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

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }

    .info-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>
<?php
$title = 'Order Details';
ob_start();
?>

<div class="page-header">
    <h1>Order Details</h1>
    <div class="header-actions">
        <?php if ($order->getStatus() === 'pending'): ?>
            <a href="/dispatcher/orders/pending" class="btn btn-secondary">Back to Pending</a>
        <?php else: ?>
            <a href="/dispatcher/orders" class="btn btn-secondary">Back to Orders</a>
        <?php endif; ?>
    </div>
</div>

<!-- Order Status Badge -->
<div class="status-banner <?= $order->getStatus() ?>">
    <?php
    $statusLabel = ucfirst($order->getStatus());
    switch ($order->getStatus()) {
        case 'picked_up':
            $statusLabel = 'Picked Up';
            break;
        case 'in_transit':
            $statusLabel = 'In Transit';
            break;
    }
    ?>
    <h2>Status: <?= $statusLabel ?></h2>
</div>

<!-- Order Information -->
<div class="card">
    <h2>Order Information</h2>
    <div class="info-grid">
        <div class="info-item">
            <label>Order Number:</label>
            <strong><?= htmlspecialchars($order->getOrderNumber()) ?></strong>
        </div>
        <div class="info-item">
            <label>Customer ID:</label>
            <p><?= $order->getCustomerId() ?></p>
        </div>
        <div class="info-item">
            <label>Driver ID:</label>
            <p><?= $order->getDriverId() ? $order->getDriverId() : '<span class="text-muted">Not assigned</span>' ?></p>
        </div>
        <div class="info-item">
            <label>Created:</label>
            <p>
                <?php
                $date = new DateTime($order->getCreatedAt());
                echo $date->format('M d, Y g:i A');
                ?>
            </p>
        </div>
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
    </div>
</div>

<!-- Pickup Details -->
<div class="card">
    <h2>Pickup Information</h2>
    <div class="info-grid">
        <div class="info-item full-width">
            <label>Address:</label>
            <p><?= htmlspecialchars($order->getPickupAddress()) ?></p>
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
            <p><a href="tel:<?= htmlspecialchars($order->getPickupContactPhone()) ?>"><?= htmlspecialchars($order->getPickupContactPhone()) ?></a></p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Delivery Details -->
<div class="card">
    <h2>Delivery Information</h2>
    <div class="info-grid">
        <div class="info-item full-width">
            <label>Address:</label>
            <p><?= htmlspecialchars($order->getDeliveryAddress()) ?></p>
        </div>
        <div class="info-item">
            <label>Contact Name:</label>
            <p><?= htmlspecialchars($order->getDeliveryContactName()) ?></p>
        </div>
        <div class="info-item">
            <label>Contact Phone:</label>
            <p><a href="tel:<?= htmlspecialchars($order->getDeliveryContactPhone()) ?>"><?= htmlspecialchars($order->getDeliveryContactPhone()) ?></a></p>
        </div>
    </div>
</div>

<!-- Package Details -->
<div class="card">
    <h2>Package Information</h2>
    <div class="info-grid">
        <?php if ($order->getPackageDescription()): ?>
        <div class="info-item full-width">
            <label>Description:</label>
            <p><?= htmlspecialchars($order->getPackageDescription()) ?></p>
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
            <p><?= htmlspecialchars(ucfirst($order->getPackageSize())) ?></p>
        </div>
        <?php endif; ?>
        <?php if ($order->getSpecialInstructions()): ?>
        <div class="info-item full-width">
            <label>Special Instructions:</label>
            <p><?= nl2br(htmlspecialchars($order->getSpecialInstructions())) ?></p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Assign Driver (if pending) -->
<?php if ($order->getStatus() === 'pending' && !empty($availableDrivers)): ?>
<div class="card">
    <h2>Assign Driver</h2>
    <p class="help-text"><?= count($availableDrivers) ?> driver(s) available for assignment.</p>

    <form method="POST" action="/dispatcher/orders/assign/<?= $order->getGuid() ?>" class="assign-form">
        <div class="form-group">
            <label for="driver_id">Select Driver:</label>
            <select id="driver_id" name="driver_id" class="form-control" required>
                <option value="">-- Choose a driver --</option>
                <?php foreach ($availableDrivers as $driver): ?>
                    <option value="<?= $driver->getUserId() ?>">
                        <?= htmlspecialchars($driver->getFullName() ?? 'Unknown Driver') ?> -
                        <?= htmlspecialchars($driver->getVehicleType() ?? 'Unknown') ?>
                        (<?= htmlspecialchars($driver->getVehiclePlate() ?? '') ?>) -
                        <?= $driver->getTotalDeliveries() ?> deliveries
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Assign Driver</button>
        </div>
    </form>
</div>
<?php elseif ($order->getStatus() === 'pending'): ?>
<div class="card">
    <div class="alert alert-warning">
        <strong>No available drivers</strong><br>
        There are currently no drivers available for assignment. Please check back later or contact drivers to update their availability.
    </div>
</div>
<?php endif; ?>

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

<!-- Cancel Order -->
<?php if (!in_array($order->getStatus(), ['delivered', 'cancelled'])): ?>
<div class="card danger-zone">
    <h2>Danger Zone</h2>
    <p class="help-text">Cancel this order if it cannot be fulfilled.</p>

    <button type="button" class="btn btn-danger" onclick="showCancelModal()">Cancel Order</button>
</div>

<!-- Cancel Modal -->
<div id="cancelModal" class="modal">
    <div class="modal-content">
        <h3>Cancel Order</h3>
        <p>Are you sure you want to cancel this order? This action cannot be undone.</p>

        <form method="POST" action="/dispatcher/orders/cancel/<?= $order->getGuid() ?>">
            <div class="form-group">
                <label for="reason">Reason for cancellation:</label>
                <textarea
                    id="reason"
                    name="reason"
                    class="form-control"
                    rows="3"
                    required
                    placeholder="Enter reason for cancellation..."
                ></textarea>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="hideCancelModal()">Nevermind</button>
                <button type="submit" class="btn btn-danger">Yes, Cancel Order</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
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

.status-banner {
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
}

.status-banner h2 {
    margin: 0;
    color: white;
    font-size: 20px;
}

.status-banner.pending {
    background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
}

.status-banner.assigned {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
}

.status-banner.picked_up,
.status-banner.in_transit {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
}

.status-banner.delivered {
    background: linear-gradient(135deg, #28a745 0%, #218838 100%);
}

.status-banner.cancelled {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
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

.danger-zone {
    border: 2px solid #dc3545;
}

.danger-zone h2 {
    border-bottom-color: #dc3545;
    color: #dc3545;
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

.text-muted {
    color: #6c757d;
    font-style: italic;
}

.help-text {
    color: #666;
    margin-bottom: 20px;
}

.alert {
    padding: 15px;
    border-radius: 4px;
    border-left: 4px solid;
}

.alert-warning {
    background-color: #fff3cd;
    border-color: #ffc107;
    color: #856404;
}

.assign-form {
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

.btn-danger {
    background-color: #dc3545;
    color: white;
}

.btn-danger:hover {
    background-color: #c82333;
}

/* Modal */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    align-items: center;
    justify-content: center;
}

.modal.active {
    display: flex;
}

.modal-content {
    background: white;
    padding: 30px;
    border-radius: 8px;
    max-width: 500px;
    width: 90%;
}

.modal-content h3 {
    margin-top: 0;
    color: #333;
}

.modal-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
    justify-content: flex-end;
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

<script>
function showCancelModal() {
    document.getElementById('cancelModal').classList.add('active');
}

function hideCancelModal() {
    document.getElementById('cancelModal').classList.remove('active');
}

// Close modal when clicking outside
document.getElementById('cancelModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        hideCancelModal();
    }
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>
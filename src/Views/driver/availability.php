<?php
$title = 'Manage Availability';
ob_start();
?>

<div class="page-header">
    <h1>Manage Availability</h1>
    <div class="header-actions">
        <a href="/dashboard" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>

<!-- Current Status Card -->
<div class="card">
    <h2>Current Status</h2>
    <div class="current-status">
        <?php
        $badge = $driver->getAvailabilityBadge();
        ?>
        <div class="status-display">
            <span class="status-label">Your current availability:</span>
            <span class="badge <?= $badge['class'] ?> badge-lg">
                <?= $badge['label'] ?>
            </span>
        </div>
    </div>
</div>

<!-- Update Status Card -->
<div class="card">
    <h2>Update Your Status</h2>
    <p class="help-text">Choose your current availability status. This helps dispatchers know whether you're available for new deliveries.</p>

    <form method="POST" action="/availability/update" class="availability-form">
        <div class="status-options">
            <label class="status-option <?= $driver->getAvailabilityStatus() === 'available' ? 'selected' : '' ?>">
                <input
                    type="radio"
                    name="status"
                    value="available"
                    <?= $driver->getAvailabilityStatus() === 'available' ? 'checked' : '' ?>
                    required
                >
                <div class="option-content">
                    <div class="option-icon available">✓</div>
                    <div class="option-details">
                        <strong>Available</strong>
                        <p>Ready to accept new deliveries</p>
                    </div>
                </div>
            </label>

            <label class="status-option <?= $driver->getAvailabilityStatus() === 'busy' ? 'selected' : '' ?>">
                <input
                    type="radio"
                    name="status"
                    value="busy"
                    <?= $driver->getAvailabilityStatus() === 'busy' ? 'checked' : '' ?>
                    required
                >
                <div class="option-content">
                    <div class="option-icon busy">!</div>
                    <div class="option-details">
                        <strong>Busy</strong>
                        <p>Currently on a delivery, not available for new orders</p>
                    </div>
                </div>
            </label>

            <label class="status-option <?= $driver->getAvailabilityStatus() === 'offline' ? 'selected' : '' ?>">
                <input
                    type="radio"
                    name="status"
                    value="offline"
                    <?= $driver->getAvailabilityStatus() === 'offline' ? 'checked' : '' ?>
                    required
                >
                <div class="option-content">
                    <div class="option-icon offline">×</div>
                    <div class="option-details">
                        <strong>Offline</strong>
                        <p>Not working, unavailable for deliveries</p>
                    </div>
                </div>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg">
                Update Status
            </button>
        </div>
    </form>
</div>

<!-- Status Information -->
<div class="card">
    <h2>Status Information</h2>
    <div class="info-section">
        <div class="info-item">
            <strong>Available:</strong>
            <p>You are ready to accept new delivery assignments. Dispatchers can assign orders to you.</p>
        </div>
        <div class="info-item">
            <strong>Busy:</strong>
            <p>You are currently working on a delivery. Use this status when you're actively delivering packages. You won't receive new assignments.</p>
        </div>
        <div class="info-item">
            <strong>Offline:</strong>
            <p>You are not working or unavailable. Use this when you're off duty, on break, or not available for deliveries.</p>
        </div>
    </div>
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

.help-text {
    color: #666;
    margin-bottom: 25px;
    line-height: 1.5;
}

.current-status {
    padding: 20px;
    background: #f8f9fa;
    border-radius: 4px;
}

.status-display {
    display: flex;
    align-items: center;
    gap: 15px;
}

.status-label {
    font-size: 16px;
    color: #555;
    font-weight: 600;
}

.badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
}

.badge-lg {
    padding: 10px 20px;
    font-size: 16px;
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

.availability-form {
    max-width: 800px;
}

.status-options {
    display: grid;
    gap: 15px;
    margin-bottom: 30px;
}

.status-option {
    border: 2px solid #ddd;
    border-radius: 8px;
    padding: 20px;
    cursor: pointer;
    transition: all 0.2s;
    display: block;
}

.status-option:hover {
    border-color: #007bff;
    background: #f8f9fa;
}

.status-option.selected {
    border-color: #007bff;
    background: #e7f3ff;
}

.status-option input[type="radio"] {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.option-content {
    display: flex;
    align-items: center;
    gap: 20px;
}

.option-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: bold;
    flex-shrink: 0;
}

.option-icon.available {
    background: #28a745;
    color: white;
}

.option-icon.busy {
    background: #ffc107;
    color: #000;
}

.option-icon.offline {
    background: #6c757d;
    color: white;
}

.option-details strong {
    display: block;
    font-size: 18px;
    color: #333;
    margin-bottom: 5px;
}

.option-details p {
    margin: 0;
    color: #666;
    font-size: 14px;
    line-height: 1.4;
}

.form-actions {
    display: flex;
    justify-content: flex-start;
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

.btn-lg {
    padding: 12px 30px;
    font-size: 16px;
}

.info-section {
    display: grid;
    gap: 20px;
}

.info-item strong {
    display: block;
    color: #333;
    margin-bottom: 5px;
    font-size: 16px;
}

.info-item p {
    margin: 0;
    color: #666;
    line-height: 1.5;
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }

    .status-display {
        flex-direction: column;
        align-items: flex-start;
    }

    .option-content {
        gap: 15px;
    }

    .option-icon {
        width: 40px;
        height: 40px;
        font-size: 20px;
    }
}
</style>

<script>
// Update selected state when radio button changes
document.querySelectorAll('.status-option input[type="radio"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.status-option').forEach(option => {
            option.classList.remove('selected');
        });
        this.closest('.status-option').classList.add('selected');
    });
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
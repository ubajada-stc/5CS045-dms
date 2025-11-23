<?php
$title = 'My Profile';
ob_start();
?>

<div class="page-header">
    <h1>My Profile</h1>
    <div class="header-actions">
        <a href="/dashboard" class="btn btn-secondary">Back to Dashboard</a>
        <a href="/profile/edit" class="btn btn-primary">Edit Profile</a>
    </div>
</div>

<!-- Personal Information -->
<div class="card">
    <h2>Personal Information</h2>
    <div class="info-grid">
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
        <div class="info-item">
            <label>Current Status:</label>
            <?php
            $badge = $driver->getAvailabilityBadge();
            ?>
            <span class="badge <?= $badge['class'] ?>">
                <?= $badge['label'] ?>
            </span>
        </div>
    </div>
</div>

<!-- Driver Statistics -->
<div class="card">
    <h2>Driver Statistics</h2>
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

<!-- Account Actions -->
<div class="card">
    <h2>Account Settings</h2>
    <div class="action-links">
        <a href="/profile/edit" class="action-link">
            <strong>Edit Profile</strong>
            <span>Update your personal and vehicle information</span>
        </a>
        <a href="/profile/change-password" class="action-link">
            <strong>Change Password</strong>
            <span>Update your account password</span>
        </a>
        <a href="/availability" class="action-link">
            <strong>Manage Availability</strong>
            <span>Update your availability status</span>
        </a>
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

.info-item p {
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

.action-links {
    display: grid;
    gap: 15px;
}

.action-link {
    display: block;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 4px;
    text-decoration: none;
    color: inherit;
    transition: background 0.2s;
    border: 1px solid #e0e0e0;
}

.action-link:hover {
    background: #e9ecef;
}

.action-link strong {
    display: block;
    color: #333;
    margin-bottom: 5px;
    font-size: 16px;
}

.action-link span {
    display: block;
    color: #666;
    font-size: 14px;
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
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>
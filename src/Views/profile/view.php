<?php
$title = $title ?? 'My Profile';
ob_start();
?>

<div class="page-header">
    <h1>My Profile</h1>
    <div class="header-actions">
        <a href="/profile/edit" class="btn btn-primary">Edit Profile</a>
        <a href="/profile/change-password" class="btn btn-secondary">Change Password</a>
    </div>
</div>

<div class="profile-container">
    <div class="card">
        <h2>Personal Information</h2>
        <div class="profile-info">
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
                <p><?= $user->getPhone() ? htmlspecialchars($user->getPhone()) : '<em>Not provided</em>' ?></p>
            </div>

            <div class="info-item">
                <label>Role:</label>
                <p><?= ucfirst(htmlspecialchars($user->getRole())) ?></p>
            </div>

            <div class="info-item">
                <label>Account Status:</label>
                <p>
                    <?php if ($user->getStatus() === 'active'): ?>
                        <span class="badge badge-success">Active</span>
                    <?php else: ?>
                        <span class="badge badge-secondary"><?= ucfirst(htmlspecialchars($user->getStatus())) ?></span>
                    <?php endif; ?>
                </p>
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

    <?php if ($role === 'driver' && $driver): ?>
    <div class="card">
        <h2>Vehicle Information</h2>
        <div class="profile-info">
            <div class="info-item">
                <label>Vehicle Type:</label>
                <p><?= htmlspecialchars($driver->getVehicleType()) ?></p>
            </div>

            <div class="info-item">
                <label>Vehicle Plate:</label>
                <p><?= htmlspecialchars($driver->getVehiclePlate()) ?></p>
            </div>

            <div class="info-item">
                <label>License Number:</label>
                <p><?= htmlspecialchars($driver->getLicenseNumber()) ?></p>
            </div>

            <div class="info-item">
                <label>Availability Status:</label>
                <p>
                    <?php
                    $badge = $driver->getAvailabilityBadge();
                    echo '<span class="badge ' . $badge['class'] . '">' . $badge['label'] . '</span>';
                    ?>
                </p>
            </div>

            <div class="info-item">
                <label>Total Deliveries:</label>
                <p><?= $driver->getTotalDeliveries() ?></p>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="card">
        <h2>Quick Actions</h2>
        <div class="quick-links">
            <a href="/dashboard" class="quick-link-item">
                <strong>Dashboard</strong>
                <span>Back to your dashboard</span>
            </a>
            <a href="/profile/edit" class="quick-link-item">
                <strong>Edit Profile</strong>
                <span>Update your personal information</span>
            </a>
            <a href="/profile/change-password" class="quick-link-item">
                <strong>Change Password</strong>
                <span>Update your account password</span>
            </a>
        </div>
    </div>
</div>

<style>
.profile-container {
    max-width: 800px;
    margin: 0 auto;
}

.header-actions {
    display: flex;
    gap: 10px;
}

.profile-info {
    margin-top: 20px;
}

.info-item {
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #e0e0e0;
}

.info-item:last-child {
    border-bottom: none;
}

.info-item label {
    display: block;
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
    font-size: 14px;
}

.info-item p {
    margin: 0;
    color: #333;
    font-size: 16px;
}

.info-item em {
    color: #999;
}

.card h2 {
    margin-top: 0;
    margin-bottom: 20px;
    color: #333;
    border-bottom: 2px solid #e0e0e0;
    padding-bottom: 10px;
}

.quick-links {
    display: grid;
    gap: 15px;
}

.quick-link-item {
    display: block;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 4px;
    text-decoration: none;
    color: inherit;
    transition: background 0.2s;
    border: 1px solid #e0e0e0;
}

.quick-link-item:hover {
    background: #e9ecef;
}

.quick-link-item strong {
    display: block;
    color: #333;
    margin-bottom: 5px;
    font-size: 16px;
}

.quick-link-item span {
    display: block;
    color: #666;
    font-size: 14px;
}

.badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
}

.badge-success {
    background-color: #28a745;
    color: white;
}

.badge-secondary {
    background-color: #6c757d;
    color: white;
}

.badge-warning {
    background-color: #ffc107;
    color: #333;
}

@media (max-width: 768px) {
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
require __DIR__ . '/../layouts/main.php';
?>

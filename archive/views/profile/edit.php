<?php
$title = $title ?? 'Edit Profile';
ob_start();
?>

<div class="page-header">
    <h1>Edit Profile</h1>
    <a href="/profile" class="btn btn-secondary">Back to Profile</a>
</div>

<div class="profile-container">
    <div class="card">
        <h2>Update Your Information</h2>
        <form method="POST" action="/profile/edit">
            <div class="form-group">
                <label for="full_name">Full Name *</label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    placeholder="Enter your full name"
                    value="<?= htmlspecialchars($_POST['full_name'] ?? $user->getFullName()) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email Address *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="<?= htmlspecialchars($_POST['email'] ?? $user->getEmail()) ?>"
                    required
                >
                <small>This will be your login email</small>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    placeholder="e.g., +1234567890"
                    value="<?= htmlspecialchars($_POST['phone'] ?? $user->getPhone() ?? '') ?>"
                >
                <small>Optional - for contact purposes</small>
            </div>

            <?php if ($role === 'driver' && $driver): ?>
            <h3 style="margin-top: 30px; margin-bottom: 20px; color: #333;">Vehicle Information</h3>

            <div class="form-group">
                <label for="vehicle_type">Vehicle Type *</label>
                <input
                    type="text"
                    id="vehicle_type"
                    name="vehicle_type"
                    placeholder="e.g., Van, Truck, Motorcycle"
                    value="<?= htmlspecialchars($_POST['vehicle_type'] ?? $driver->getVehicleType()) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="vehicle_plate">Vehicle Plate Number *</label>
                <input
                    type="text"
                    id="vehicle_plate"
                    name="vehicle_plate"
                    placeholder="e.g., ABC-1234"
                    value="<?= htmlspecialchars($_POST['vehicle_plate'] ?? $driver->getVehiclePlate()) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="license_number">Driver License Number *</label>
                <input
                    type="text"
                    id="license_number"
                    name="license_number"
                    placeholder="Enter your license number"
                    value="<?= htmlspecialchars($_POST['license_number'] ?? $driver->getLicenseNumber()) ?>"
                    required
                >
            </div>
            <?php endif; ?>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="/profile" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<style>
.profile-container {
    max-width: 600px;
    margin: 0 auto;
}

.card h2 {
    margin-top: 0;
    margin-bottom: 20px;
    color: #333;
    border-bottom: 2px solid #e0e0e0;
    padding-bottom: 10px;
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>

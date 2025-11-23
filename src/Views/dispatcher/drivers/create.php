<?php
$title = $title ?? 'Create New Driver';
ob_start();
?>

<div class="page-header">
    <h1>Create New Driver</h1>
    <a href="/dispatcher/drivers" class="btn btn-secondary">Back to Drivers</a>
</div>

<div class="form-container">
    <div class="card">
        <h2>Driver Information</h2>
        <form method="POST" action="/dispatcher/drivers/create">
            <h3>Personal Information</h3>

            <div class="form-group">
                <label for="full_name">Full Name *</label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    placeholder="Enter driver's full name"
                    value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email Address *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter driver's email"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                    required
                >
                <small>This will be used for login</small>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number *</label>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    placeholder="e.g., +1234567890"
                    value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                    required
                >
            </div>

            <h3 style="margin-top: 30px;">Vehicle Information</h3>

            <div class="form-group">
                <label for="vehicle_type">Vehicle Type *</label>
                <input
                    type="text"
                    id="vehicle_type"
                    name="vehicle_type"
                    placeholder="e.g., Van, Truck, Motorcycle"
                    value="<?= htmlspecialchars($_POST['vehicle_type'] ?? '') ?>"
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
                    value="<?= htmlspecialchars($_POST['vehicle_plate'] ?? '') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="license_number">Driver License Number *</label>
                <input
                    type="text"
                    id="license_number"
                    name="license_number"
                    placeholder="Enter license number"
                    value="<?= htmlspecialchars($_POST['license_number'] ?? '') ?>"
                    required
                >
            </div>

            <h3 style="margin-top: 30px;">Account Credentials</h3>

            <div class="form-group">
                <label for="password">Password *</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter password (min. 8 characters)"
                    minlength="8"
                    required
                >
                <small>Minimum 8 characters</small>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password *</label>
                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Confirm password"
                    minlength="8"
                    required
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Create Driver</button>
                <a href="/dispatcher/drivers" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<style>
.form-container {
    max-width: 700px;
    margin: 0 auto;
}

.card h2 {
    margin-top: 0;
    margin-bottom: 20px;
    color: #333;
    border-bottom: 2px solid #e0e0e0;
    padding-bottom: 10px;
}

h3 {
    color: #555;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e0e0e0;
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>

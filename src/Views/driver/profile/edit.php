<?php
$title = 'Edit Profile';
ob_start();
?>

<div class="page-header">
    <h1>Edit Profile</h1>
    <div class="header-actions">
        <a href="/profile" class="btn btn-secondary">Cancel</a>
    </div>
</div>

<div class="card">
    <h2>Personal Information</h2>
    <form method="POST" action="/profile/edit" class="profile-form">
        <div class="form-row">
            <div class="form-group">
                <label for="full_name">Full Name *</label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    class="form-control"
                    value="<?= htmlspecialchars($user->getFullName()) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    value="<?= htmlspecialchars($user->getEmail()) ?>"
                    required
                >
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="phone">Phone</label>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    class="form-control"
                    value="<?= htmlspecialchars($user->getPhone() ?? '') ?>"
                    placeholder="Optional"
                >
            </div>
        </div>

        <h3 class="section-title">Vehicle Information</h3>

        <div class="form-row">
            <div class="form-group">
                <label for="vehicle_type">Vehicle Type *</label>
                <select
                    id="vehicle_type"
                    name="vehicle_type"
                    class="form-control"
                    required
                >
                    <option value="">Select vehicle type</option>
                    <option value="motorcycle" <?= $driver->getVehicleType() === 'motorcycle' ? 'selected' : '' ?>>Motorcycle</option>
                    <option value="car" <?= $driver->getVehicleType() === 'car' ? 'selected' : '' ?>>Car</option>
                    <option value="van" <?= $driver->getVehicleType() === 'van' ? 'selected' : '' ?>>Van</option>
                    <option value="truck" <?= $driver->getVehicleType() === 'truck' ? 'selected' : '' ?>>Truck</option>
                </select>
            </div>

            <div class="form-group">
                <label for="vehicle_plate">Vehicle Plate *</label>
                <input
                    type="text"
                    id="vehicle_plate"
                    name="vehicle_plate"
                    class="form-control"
                    value="<?= htmlspecialchars($driver->getVehiclePlate() ?? '') ?>"
                    required
                    placeholder="e.g., ABC-1234"
                >
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="license_number">License Number *</label>
                <input
                    type="text"
                    id="license_number"
                    name="license_number"
                    class="form-control"
                    value="<?= htmlspecialchars($driver->getLicenseNumber() ?? '') ?>"
                    required
                >
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="/profile" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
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

.section-title {
    margin-top: 30px;
    margin-bottom: 20px;
    font-size: 18px;
    color: #333;
    border-bottom: 1px solid #e0e0e0;
    padding-bottom: 10px;
}

.profile-form {
    max-width: 800px;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
}

.form-control {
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
    margin-top: 30px;
    display: flex;
    gap: 10px;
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

    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
<?php
$title = $title ?? 'Edit Customer';
ob_start();
?>

<div class="page-header">
    <h1>Edit Customer</h1>
    <a href="/dispatcher/customers/view/<?= $user->getGuid() ?>" class="btn btn-secondary">Back to Customer</a>
</div>

<div class="form-container">
    <div class="card">
        <h2>Customer Information</h2>
        <form method="POST" action="/dispatcher/customers/edit/<?= $user->getGuid() ?>">
            <div class="form-group">
                <label for="full_name">Full Name *</label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    placeholder="Enter customer's full name"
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
                    placeholder="Enter customer's email"
                    value="<?= htmlspecialchars($_POST['email'] ?? $user->getEmail()) ?>"
                    required
                >
                <small>This is used for login</small>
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
            </div>

            <h3 style="margin-top: 30px;">Account Status</h3>

            <div class="form-group">
                <label for="status">Status *</label>
                <select id="status" name="status" required>
                    <option value="active" <?= ($user->getStatus() === 'active') ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= ($user->getStatus() === 'inactive') ? 'selected' : '' ?>>Inactive</option>
                </select>
                <small>Inactive customers cannot log in</small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Customer</button>
                <a href="/dispatcher/customers/view/<?= $user->getGuid() ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Additional Actions</h2>
        <div class="action-list">
            <a href="/dispatcher/customers/change-password/<?= $user->getGuid() ?>" class="action-item">
                <strong>Change Password</strong>
                <span>Update customer's password</span>
            </a>
        </div>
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

.action-list {
    display: grid;
    gap: 10px;
}

.action-item {
    display: block;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 4px;
    text-decoration: none;
    color: inherit;
    transition: background 0.2s;
    border: 1px solid #e0e0e0;
}

.action-item:hover {
    background: #e9ecef;
}

.action-item strong {
    display: block;
    color: #333;
    margin-bottom: 5px;
}

.action-item span {
    display: block;
    color: #666;
    font-size: 14px;
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>

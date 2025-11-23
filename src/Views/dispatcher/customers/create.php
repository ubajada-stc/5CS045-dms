<?php
$title = $title ?? 'Create New Customer';
ob_start();
?>

<div class="page-header">
    <h1>Create New Customer</h1>
    <a href="/dispatcher/customers" class="btn btn-secondary">Back to Customers</a>
</div>

<div class="form-container">
    <div class="card">
        <h2>Customer Information</h2>
        <form method="POST" action="/dispatcher/customers/create">
            <div class="form-group">
                <label for="full_name">Full Name *</label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    placeholder="Enter customer's full name"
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
                    placeholder="Enter customer's email"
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
                <button type="submit" class="btn btn-primary">Create Customer</button>
                <a href="/dispatcher/customers" class="btn btn-secondary">Cancel</a>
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

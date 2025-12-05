<?php
$title = 'Change Password';
ob_start();
?>

<div class="page-header">
    <h1>Change Password</h1>
    <div class="header-actions">
        <a href="/profile" class="btn btn-secondary">Back to Profile</a>
    </div>
</div>

<div class="card">
    <h2>Update Your Password</h2>
    <p class="help-text">Choose a strong password to keep your account secure.</p>

    <form method="POST" action="/profile/change-password" class="password-form">
        <div class="form-group">
            <label for="current_password">Current Password *</label>
            <input
                type="password"
                id="current_password"
                name="current_password"
                class="form-control"
                required
                autocomplete="current-password"
            >
        </div>

        <div class="form-group">
            <label for="new_password">New Password *</label>
            <input
                type="password"
                id="new_password"
                name="new_password"
                class="form-control"
                required
                minlength="6"
                autocomplete="new-password"
            >
            <small class="form-text">Password must be at least 6 characters long.</small>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm New Password *</label>
            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                class="form-control"
                required
                minlength="6"
                autocomplete="new-password"
            >
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Change Password</button>
            <a href="/profile" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<!-- Password Requirements Card -->
<div class="card">
    <h2>Password Requirements</h2>
    <ul class="requirements-list">
        <li>At least 6 characters long</li>
        <li>Should be unique and not used on other websites</li>
        <li>Consider using a mix of letters, numbers, and special characters</li>
    </ul>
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

.password-form {
    max-width: 500px;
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

.form-text {
    display: block;
    margin-top: 5px;
    color: #666;
    font-size: 13px;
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

.requirements-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.requirements-list li {
    padding: 10px 0;
    padding-left: 30px;
    position: relative;
    color: #333;
}

.requirements-list li:before {
    content: "✓";
    position: absolute;
    left: 0;
    color: #28a745;
    font-weight: bold;
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
}
</style>

<script>
// Client-side password match validation
document.querySelector('.password-form').addEventListener('submit', function(e) {
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('confirm_password').value;

    if (newPassword !== confirmPassword) {
        e.preventDefault();
        alert('Passwords do not match. Please try again.');
        document.getElementById('confirm_password').focus();
    }
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
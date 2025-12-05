<?php
$title = 'Change Password';
ob_start();
?>

<div class="page-header">
    <h1>Change Password</h1>
    <a href="/profile" class="btn btn-secondary">Back to Profile</a>
</div>

<div class="profile-container">
    <div class="card">
        <h2>Update Your Password</h2>
        <p class="info-text">Choose a strong password to keep your account secure.</p>

        <form method="POST" action="/profile/change-password">
            <div class="form-group">
                <label for="current_password">Current Password *</label>
                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    placeholder="Enter your current password"
                    required
                >
            </div>

            <div class="form-group">
                <label for="new_password">New Password *</label>
                <input
                    type="password"
                    id="new_password"
                    name="new_password"
                    placeholder="Enter new password"
                    minlength="6"
                    required
                >
                <small>Minimum 6 characters</small>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm New Password *</label>
                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Confirm new password"
                    minlength="6"
                    required
                >
            </div>

            <div class="password-requirements">
                <h4>Password Requirements:</h4>
                <ul>
                    <li>At least 6 characters long</li>
                    <li>Should be unique and not easily guessable</li>
                    <li>Consider using a mix of letters, numbers, and symbols</li>
                </ul>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Change Password</button>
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
    margin-bottom: 10px;
    color: #333;
    border-bottom: 2px solid #e0e0e0;
    padding-bottom: 10px;
}

.info-text {
    color: #666;
    margin-bottom: 25px;
    font-size: 14px;
}

.password-requirements {
    background: #f8f9fa;
    border: 1px solid #e0e0e0;
    border-radius: 4px;
    padding: 15px;
    margin-bottom: 20px;
}

.password-requirements h4 {
    margin-top: 0;
    margin-bottom: 10px;
    font-size: 14px;
    color: #333;
}

.password-requirements ul {
    margin: 0;
    padding-left: 20px;
}

.password-requirements li {
    color: #666;
    font-size: 13px;
    margin-bottom: 5px;
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>
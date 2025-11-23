<?php
$title = $title ?? 'Change Password';
ob_start();
?>

<div class="page-header">
    <h1>Change Password</h1>
    <a href="/profile" class="btn btn-secondary">Back to Profile</a>
</div>

<div class="profile-container">
    <div class="card">
        <h2>Update Your Password</h2>
        <p class="help-text">Choose a strong password to keep your account secure.</p>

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
                    placeholder="Enter new password (min. 8 characters)"
                    minlength="8"
                    required
                >
                <small>Minimum 8 characters</small>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm New Password *</label>
                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Confirm new password"
                    minlength="8"
                    required
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Change Password</button>
                <a href="/profile" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

    <div class="card">
        <h3>Password Security Tips</h3>
        <ul class="security-tips">
            <li>Use at least 8 characters</li>
            <li>Include uppercase and lowercase letters</li>
            <li>Add numbers and special characters</li>
            <li>Avoid common words or personal information</li>
            <li>Don't reuse passwords from other accounts</li>
        </ul>
    </div>
</div>

<style>
.profile-container {
    max-width: 600px;
    margin: 0 auto;
}

.card h2, .card h3 {
    margin-top: 0;
    margin-bottom: 15px;
    color: #333;
    border-bottom: 2px solid #e0e0e0;
    padding-bottom: 10px;
}

.help-text {
    color: #666;
    margin-bottom: 25px;
}

.security-tips {
    margin: 15px 0;
    padding-left: 20px;
}

.security-tips li {
    margin-bottom: 8px;
    color: #555;
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>

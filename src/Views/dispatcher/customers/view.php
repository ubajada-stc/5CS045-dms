<?php
$title = $title ?? 'Customer Details';
ob_start();
?>

<div class="page-header">
    <h1>Customer Details</h1>
    <div class="header-actions">
        <a href="/dispatcher/customers/edit/<?= $user->getGuid() ?>" class="btn btn-primary">Edit Customer</a>
        <a href="/dispatcher/customers" class="btn btn-secondary">Back to Customers</a>
    </div>
</div>

<div class="details-container">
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
                <p><?= $user->getPhone() ? htmlspecialchars($user->getPhone()) : '<em>Not provided</em>' ?></p>
            </div>

            <div class="info-item">
                <label>Account Status:</label>
                <p>
                    <?php if ($user->getStatus() === 'active'): ?>
                        <span class="badge badge-success">Active</span>
                    <?php else: ?>
                        <span class="badge badge-secondary">Inactive</span>
                    <?php endif; ?>
                </p>
            </div>

            <div class="info-item">
                <label>Member Since:</label>
                <p>
                    <?php
                    $date = new DateTime($user->getCreatedAt());
                    echo $date->format('M d, Y g:i A');
                    ?>
                </p>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Orders History</h2>
        <?php if (empty($orders)): ?>
            <p class="empty-message">No orders found for this customer.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($order->getOrderNumber()) ?></strong></td>
                                <td>
                                    <?php
                                    $orderDate = new DateTime($order->getCreatedAt());
                                    echo $orderDate->format('M d, Y g:i A');
                                    ?>
                                </td>
                                <td>
                                    <span class="status-badge status-<?= htmlspecialchars($order->getStatus()) ?>">
                                        <?= ucfirst(str_replace('_', ' ', htmlspecialchars($order->getStatus()))) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/dispatcher/orders/view/<?= $order->getGuid() ?>" class="btn btn-sm btn-secondary">View</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>Actions</h2>
        <div class="action-list">
            <a href="/dispatcher/customers/edit/<?= $user->getGuid() ?>" class="action-item">
                <strong>Edit Customer</strong>
                <span>Update customer information</span>
            </a>
            <a href="/dispatcher/customers/change-password/<?= $user->getGuid() ?>" class="action-item">
                <strong>Change Password</strong>
                <span>Update customer's password</span>
            </a>
            <form method="POST" action="/dispatcher/customers/delete/<?= $user->getGuid() ?>" onsubmit="return confirm('Are you sure you want to delete this customer? This action cannot be undone.');" style="margin: 0;">
                <button type="submit" class="action-item danger">
                    <strong>Delete Customer</strong>
                    <span>Permanently remove this customer</span>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
.details-container {
    max-width: 900px;
    margin: 0 auto;
}

.header-actions {
    display: flex;
    gap: 10px;
}

.card h2 {
    margin-top: 0;
    margin-bottom: 20px;
    color: #333;
    border-bottom: 2px solid #e0e0e0;
    padding-bottom: 10px;
}

.info-grid {
    display: grid;
    gap: 20px;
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

.empty-message {
    color: #666;
    text-align: center;
    padding: 40px 20px;
}

.table-responsive {
    overflow-x: auto;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.data-table th,
.data-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #e0e0e0;
}

.data-table th {
    background-color: #f8f9fa;
    font-weight: 600;
    color: #333;
}

.data-table tbody tr:hover {
    background-color: #f8f9fa;
}

.status-badge {
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.status-pending {
    background-color: #ffc107;
    color: #333;
}

.status-assigned,
.status-picked_up,
.status-in_transit {
    background-color: #17a2b8;
    color: white;
}

.status-delivered {
    background-color: #28a745;
    color: white;
}

.status-cancelled {
    background-color: #dc3545;
    color: white;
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
    cursor: pointer;
    width: 100%;
    text-align: left;
}

.action-item:hover {
    background: #e9ecef;
}

.action-item.danger {
    background: #fee;
    border-color: #fcc;
}

.action-item.danger:hover {
    background: #fcc;
}

.action-item strong {
    display: block;
    color: #333;
    margin-bottom: 5px;
}

.action-item.danger strong {
    color: #dc3545;
}

.action-item span {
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
require __DIR__ . '/../../layouts/main.php';
?>

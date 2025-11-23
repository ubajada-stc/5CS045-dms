<?php
$title = $title ?? 'Customers';
ob_start();
?>

<div class="page-header">
    <h1>Customers</h1>
    <a href="/dispatcher/customers/create" class="btn btn-primary">Add New Customer</a>
</div>

<div class="card">
    <?php if (empty($customers)): ?>
        <div class="empty-state">
            <p>No customers found.</p>
            <a href="/dispatcher/customers/create" class="btn btn-primary">Add First Customer</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($customer->getFullName()) ?></strong>
                            </td>
                            <td><?= htmlspecialchars($customer->getEmail()) ?></td>
                            <td><?= $customer->getPhone() ? htmlspecialchars($customer->getPhone()) : '-' ?></td>
                            <td>
                                <?php if ($customer->getStatus() === 'active'): ?>
                                    <span class="badge badge-success">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $date = new DateTime($customer->getCreatedAt());
                                echo $date->format('M d, Y');
                                ?>
                            </td>
                            <td class="actions">
                                <a href="/dispatcher/customers/view/<?= $customer->getGuid() ?>" class="btn btn-secondary btn-sm">View</a>
                                <a href="/dispatcher/customers/edit/<?= $customer->getGuid() ?>" class="btn btn-primary btn-sm">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<style>
.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state p {
    color: #666;
    font-size: 18px;
    margin-bottom: 20px;
}

.table-responsive {
    overflow-x: auto;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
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

.data-table td.actions {
    white-space: nowrap;
}

.data-table td.actions .btn {
    margin-right: 5px;
}

.badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 12px;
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
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>

<?php
$title = 'Drivers';
ob_start();
?>

<div class="page-header">
    <h1>Drivers</h1>
    <a href="/dispatcher/drivers/create" class="btn btn-primary">Add New Driver</a>
</div>

<div class="card">
    <?php if (empty($drivers)): ?>
        <div class="empty-state">
            <p>No drivers found.</p>
            <a href="/dispatcher/drivers/create" class="btn btn-primary">Add First Driver</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Vehicle</th>
                        <th>Status</th>
                        <th>Deliveries</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($drivers as $driver): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($driver->getFullName()) ?></strong>
                            </td>
                            <td><?= htmlspecialchars($driver->getEmail()) ?></td>
                            <td><?= $driver->getPhone() ? htmlspecialchars($driver->getPhone()) : '-' ?></td>
                            <td>
                                <?= htmlspecialchars($driver->getVehicleType() ?? 'Not set') ?>
                                <?php if ($driver->getVehiclePlate()): ?>
                                    <br><small class="text-muted"><?= htmlspecialchars($driver->getVehiclePlate()) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $badge = $driver->getAvailabilityBadge();
                                ?>
                                <span class="badge <?= $badge['class'] ?>">
                                    <?= $badge['label'] ?>
                                </span>
                            </td>
                            <td>
                                <?= $driver->getTotalDeliveries() ?>
                            </td>
                            <td class="actions">
                                <a href="/dispatcher/drivers/view/<?= $driver->getUserGuid() ?>" class="btn btn-sm btn-secondary">View</a>
                                <a href="/dispatcher/drivers/edit/<?= $driver->getUserGuid() ?>" class="btn btn-sm btn-primary">Edit</a>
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

.badge-warning {
    background-color: #ffc107;
    color: #000;
}

.badge-secondary {
    background-color: #6c757d;
    color: white;
}

.text-muted {
    color: #6c757d;
    font-size: 11px;
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>

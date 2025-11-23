<?php 
$title = 'My Addresses';
ob_start(); 
?>

<div class="page-header">
    <h1>My Addresses</h1>
    <a href="/addresses/create" class="btn btn-primary">Add New Address</a>
</div>

<?php if (empty($addresses)): ?>
    <div class="card text-center">
        <div class="empty-state">
            <h2>No addresses found</h2>
            <p>You haven't added any addresses yet.</p>
            <a href="/addresses/create" class="btn btn-primary mt-2">Add Your First Address</a>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Label</th>
                    <th>Address</th>
                    <th>Contact Name</th>
                    <th>Contact Phone</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($addresses as $address): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($address->getLabel()) ?></strong>
                        </td>
                        <td>
                            <div class="address-preview">
                                <?= nl2br(htmlspecialchars($address->getAddress())) ?>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($address->getContactName()) ?></td>
                        <td><?= htmlspecialchars($address->getContactPhone()) ?></td>
                        <td>
                            <?php if ($address->getIsDefault()): ?>
                                <span class="badge badge-primary">Default</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="table-actions">
                            <?php if (!$address->getIsDefault()): ?>
                                <form method="POST" action="/addresses/set-default/<?= $address->getGuid() ?>" style="display: inline;">
                                    <button type="submit" class="btn btn-secondary btn-sm">Set Default</button>
                                </form>
                            <?php endif; ?>
                            <a href="/addresses/edit/<?= $address->getGuid() ?>" class="btn btn-primary btn-sm">Edit</a>
                            <form method="POST" action="/addresses/delete/<?= $address->getGuid() ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this address?');">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>
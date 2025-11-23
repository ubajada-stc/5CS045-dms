<nav class="main-nav">
    <ul>
        <li><a href="/dashboard">Dashboard</a></li>

        <?php if (getCurrentUserRole() === 'customer'): ?>
            <li><a href="/orders">My Orders</a></li>
            <li><a href="/addresses">My Addresses</a></li>
        <?php endif; ?>

        <?php if (getCurrentUserRole() === 'driver'): ?>
            <li><a href="/deliveries">My Deliveries</a></li>
            <li><a href="/availability">Availability</a></li>
        <?php endif; ?>

        <?php if (getCurrentUserRole() === 'dispatcher'): ?>
            <li><a href="/dispatcher/orders/pending">Pending Orders</a></li>
            <li><a href="/dispatcher/orders">All Orders</a></li>
            <li><a href="/dispatcher/drivers">Drivers</a></li>
            <li><a href="/dispatcher/customers">Customers</a></li>
        <?php endif; ?>

        <li><a href="/profile">Profile</a></li>
        <li><a href="/logout">Logout</a></li>
    </ul>
</nav>
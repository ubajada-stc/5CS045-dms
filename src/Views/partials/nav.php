<nav class="main-nav">
    <ul>
        <li><a href="/dashboard">Dashboard</a></li>
        
        <?php if (getUserRole() === 'customer'): ?>
            <li><a href="/orders">My Orders</a></li>
            <li><a href="/addresses">My Addresses</a></li>
        <?php endif; ?>
        
        <?php if (getUserRole() === 'driver'): ?>
            <li><a href="/deliveries">My Deliveries</a></li>
            <li><a href="/availability">Availability</a></li>
        <?php endif; ?>
        
        <?php if (getUserRole() === 'dispatcher'): ?>
            <li><a href="/pending-orders">Pending Orders</a></li>
            <li><a href="/all-orders">All Orders</a></li>
            <li><a href="/drivers">Drivers</a></li>
        <?php endif; ?>
        
        <li><a href="/profile">Profile</a></li>
        <li><a href="/logout">Logout</a></li>
    </ul>
</nav>
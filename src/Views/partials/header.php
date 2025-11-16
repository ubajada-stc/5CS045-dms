<header class="main-header">
    <div class="container">
        <div class="header-content">
            <h1 class="logo">
                <a href="/">DMS</a>
            </h1>
            
            <?php if (isLoggedIn()): ?>
                <?php require __DIR__ . '/nav.php'; ?>
            <?php endif; ?>
        </div>
    </div>
</header>
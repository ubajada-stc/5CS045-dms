<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'DMS - Delivery Management System' ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/../partials/header.php'; ?>
    
    <main class="container">
        <?php require __DIR__ . '/../partials/flash-messages.php'; ?>
        
        <?= $content ?? '' ?>
    </main>
    
    <?php require __DIR__ . '/../partials/footer.php'; ?>
    
    <script src="/assets/js/main.js"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'DMS - Authentication' ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <?php require __DIR__ . '/../partials/flash-messages.php'; ?>
        
        <?= $content ?? '' ?>
    </div>
    
    <script src="/assets/js/main.js"></script>
</body>
</html>
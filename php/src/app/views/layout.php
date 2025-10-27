<?php
// filepath: php/src/app/views/layout.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Nimonspedia' ?></title>
    <link rel="stylesheet" href="/../../public/css/styles.css?v=<?php echo time(); ?>">
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
</head>
<body>
    <?php if (!isset($hideNavbar) || !$hideNavbar): ?>
        <?php include __DIR__ . '/components/navbar.php'; ?>
    <?php endif; ?>
    
    <main class="main-content">
        <?= $content ?? '' ?>
    </main>
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
    <script src="/js/app.js"></script>
    
    <?php if (isset($additionalScripts)): ?>
        <?= $additionalScripts ?>
    <?php endif; ?>
</body>
</html>
<?php
// filepath: php/src/app/views/layout.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Nimonspedia' ?></title>
    <link rel="stylesheet" href="/public/css/styles.css">
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
</head>
<body>
    <?php 
    $role = $_SESSION['role'] ?? null;

    if (!isset($hideNavbar) || !$hideNavbar):
        switch ($role) {
            case 'SELLER':
                include __DIR__ . '/components/navbar-seller.php';
                break;
            case 'BUYER':
                include __DIR__ . '/components/navbar-buyer.php';
                break;
            default:
                include __DIR__ . '/components/navbar-guest.php';
                break;
        }
    endif; 
    ?>
    
    <main class="main-content">
        <?= $content ?? '' ?>
    </main>
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
    <script src="/public/js/app.js"></script>
    <script>
        console.log(window.location.href);      // URL lengkap
        console.log(window.location.pathname);  // path setelah domain
    </script>
    
    <?php if (isset($additionalScripts)): ?>
        <?= $additionalScripts ?>
    <?php endif; ?>
</body>
</html>
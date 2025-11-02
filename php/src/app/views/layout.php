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
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
</head>
<body>

    <?php 
    // menampilkan notifikasi toast jika ada
    if ($_SESSION['notification'] ?? false) {
        $notification = $_SESSION['notification'];
        $notification_type = $_SESSION['notification_type'] ?? 'info';
        Toast::show($notification, $notification_type);
        // hapus notifikasi dari session setelah diambil
        unset($_SESSION['notification']);
        unset($_SESSION['notification_type']);
    }
    if (isset($notification) && !empty($notification) && isset($notification_type) && !empty($notification_type)) {
        Toast::show($notification, $notification_type);
        // reset notification setelah ditampilkan
        $notification = null;
        $notification_type = null;
    }


    // menampilkan header sesuai role user yang login
    $role = $_SESSION['role'] ?? null;
    if (!isset($hideNavbar) || !$hideNavbar):
        switch ($role) {
            case 'SELLER':
                include __DIR__ . '/components/navbarSeller.php';
                break;
            case 'BUYER':
                include __DIR__ . '/components/navbarBuyer.php';
                break;
            default:
                include __DIR__ . '/components/navbarGuest.php';
                break;
        }
    endif; 
    ?>


    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
    <script src="/public/js/app.js"></script>
    <main class="main-content">
        <?= $content ?? '' ?>
    </main>
    
    <?php if (isset($additionalScripts)): ?>
        <?= $additionalScripts ?>
    <?php endif; ?>

    <script>
        // debugging
        console.log("session :", <?= json_encode($_SESSION) ?>);
    </script>
</body>
</html>
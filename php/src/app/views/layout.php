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

        <?php if (isset($_SESSION['user_id'])): ?>
        (async function() {
            // Check browser support
            if (!('Notification' in window) || !('serviceWorker' in navigator)) {
                return;
            }

            // Don't prompt if already denied
            if (Notification.permission === 'denied') {
                return;
            }

            // Check if already subscribed
            try {
                const registration = await navigator.serviceWorker.ready;
                const subscription = await registration.pushManager.getSubscription();
                
                if (subscription) {
                    return; // Already subscribed
                }

                // If permission is default (not yet asked), prompt automatically after delay
                if (Notification.permission === 'default' || Notification.permission === 'granted') {
                    setTimeout(async () => {
                        try {
                            // Request permission
                            const permission = await Notification.requestPermission();
                            if (permission !== 'granted') {
                                return;
                            }

                            // Get VAPID key
                            const vapidResponse = await fetch('/api/node/push/vapid-public-key');
                            if (!vapidResponse.ok) return;
                            const { publicKey } = await vapidResponse.json();

                            // Convert VAPID key
                            function urlBase64ToUint8Array(base64String) {
                                const padding = '='.repeat((4 - base64String.length % 4) % 4);
                                const base64 = (base64String + padding).replace(/\-/g, '+').replace(/_/g, '/');
                                const rawData = window.atob(base64);
                                const outputArray = new Uint8Array(rawData.length);
                                for (let i = 0; i < rawData.length; ++i) {
                                    outputArray[i] = rawData.charCodeAt(i);
                                }
                                return outputArray;
                            }

                            // Subscribe
                            const reg = await navigator.serviceWorker.register('/service-worker.js', { scope: '/' });
                            await navigator.serviceWorker.ready;
                            
                            const newSubscription = await reg.pushManager.subscribe({
                                userVisibleOnly: true,
                                applicationServerKey: urlBase64ToUint8Array(publicKey)
                            });

                            // Save to backend
                            await fetch('/api/node/push/subscribe', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                credentials: 'include',
                                body: JSON.stringify({
                                    endpoint: newSubscription.endpoint,
                                    keys: {
                                        p256dh: btoa(String.fromCharCode(...new Uint8Array(newSubscription.getKey('p256dh')))),
                                        auth: btoa(String.fromCharCode(...new Uint8Array(newSubscription.getKey('auth'))))
                                    }
                                })
                            });

                            console.log('✅ Push notification subscribed automatically');
                        } catch (error) {
                            console.error('Failed to subscribe to push:', error);
                        }
                    }, 5000); // 5 second delay after page load
                }
            } catch (error) {
                console.error('Error checking push subscription:', error);
            }
        })();
        <?php endif; ?>
    </script>
</body>
</html>
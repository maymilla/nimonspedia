<?php
    // harus login dulu le
    requireAuth();
?>

<div class="profile-container">
    <div class="profile-container-info">
        <?php
        // memastikan data user dari controller
        if (!isset($name)) {
            $name = "Default Name";
        }
        if (!isset($email)) {
            $email = "default@email.com";
        }
        if (!isset($address)) {
            $address = "Default Address";
        }
        // print_r($_SESSION);
        ?>
        <div class="avatar-container">
            <div class="avatar-container-2">
                <?php if (isset($_SESSION['avatar_path'])): ?>
                    <img src="<?php echo $_SESSION['avatar_path']; ?>"/>
                <?php else: ?>
                    <img src="/public/assets/images/profiles/default-avatar.webp"/>
                <?php endif; ?>
            </div>
            <a href="#edit-avatar-form" class="profile-change-container">change avatar</a>
        </div>
        <div class="profile-details">
            <span class="profile-details-title">Profile Details</span>
            <div class="profile-details-2">
                <div class="profile-detail-labels">
                    <div class="profile-label-item">Name</div>
                    <div class="profile-label-item">Email</div>
                    <div class="profile-label-item">Password</div>
                    <div class="profile-label-item">Address</div>
                </div>
                <div class="profile-detail-values">
                    <div class="profile-value-item"> 
                        <?php echo htmlspecialchars($name); ?>
                        <a href="#edit-username-form">
                            <img src="/public/assets/images/icons/edit-icon.png" alt="Edit" class="edit-icon" />
                        </a>
                    </div>
                    <div class="profile-value-item"> 
                        <?php echo htmlspecialchars($email); ?>
                        <!-- Email tidak bisa di edit -->
                    </div>
                    <div class="profile-value-item"> 
                        *******
                        <a href="#edit-password-form">
                            <img src="/public/assets/images/icons/edit-icon.png" alt="Edit" class="edit-icon" />
                        </a>
                    </div>    
                    <div class="profile-value-item"> 
                        <?php echo htmlspecialchars($address); ?>
                        <a href="#edit-address-form">
                            <img src="/public/assets/images/icons/edit-icon.png" alt="Edit" class="edit-icon" />
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="profile-container-edit">
        <div class="profile-edit-username"> 
            <div id="edit-username-title" class="profile-edit-title">Edit Username</div>
            <form action="/profile/edit-username" method="POST" class="profile-edit-box" id="edit-username-form">
                <input type="text" name="new_username" class="profile-edit-input" placeholder="New Username" required/>
                <button type="submit" class="profile-edit-button">Edit</button>
            </form>
            <div class="profile-edit-title">Edit Address</div>
            <form action="/profile/edit-address" method="POST" class="profile-edit-box" id="edit-address-form">
                <input type="text" name="new_address" class="profile-edit-input" placeholder="New Address" required/>
                <button type="submit" class="profile-edit-button">Edit</button>
            </form>
            <div class="profile-edit-title">Edit Avatar</div>
            <form action="/profile/edit-avatar" method="POST" class="profile-edit-box" id="edit-avatar-form" enctype="multipart/form-data">
                <input type="file" name="new_avatar" class="profile-edit-input" accept=".png, .jpg, .jpeg, .webp" required/>
                <button type="submit" class="profile-edit-button">Edit</button>
            </form>
        </div>
        <div class="profile-edit-password"> 
            <div id="edit-password-title" class="profile-edit-title">Edit Password</div>
            <form action="/profile/edit-password" method="POST" id="edit-password-form" class="profile-edit-box-password">
                <input type="password" name="old_password" class="profile-edit-input" placeholder="Old Password" required/>
                <input type="password" name="new_password" class="profile-edit-input" placeholder="New Password" required/>
                <input type="password" name="new_password_confirm" class="profile-edit-input" placeholder="Confirm New Password" required/>
                <button type="button" class="profile-edit-button" id="profile-button-delete-icon" >Edit</button>
            </form>
        </div>
    </div>
    <div class="profile-confirm-toggle">
        <div id="edit-password-title" class="profile-edit-title">Notification Settings</div>
        <form action="/profile/notifications" method="POST" class="profile-notif-toggle-form" id="notification-form">
            <div class="profile-notif-intro">
                Kelola preferensi notifikasi kamu untuk fitur utama. 
                <span id="push-status-indicator" style="display: inline-block; margin-left: 8px;"></span>
            </div>

            <div class="profile-notif-grid">
                <div class="profile-notif-toggle-description">
                    <div class="profile-notif-text">
                        <label class="profile-notif-label" for="notif_chat">Chat</label>
                        <span class="profile-notif-subtext">Aktifkan pemberitahuan pesan masuk.</span>
                    </div>
                    <select class="profile-notif-select <?php echo $pushPrefs['chat_enabled'] ? 'is-enabled' : 'is-disabled'; ?>" id="notif_chat" name="notif_chat">
                        <option value="enabled" <?php echo $pushPrefs['chat_enabled'] ? 'selected' : ''; ?>>Enabled</option>
                        <option value="disabled" <?php echo !$pushPrefs['chat_enabled'] ? 'selected' : ''; ?>>Disabled</option>
                    </select>
                </div>

                <div class="profile-notif-toggle-description">
                    <div class="profile-notif-text">
                        <label class="profile-notif-label" for="notif_lelang">Auction</label>
                        <span class="profile-notif-subtext">Dapatkan update penawaran lelang.</span>
                    </div>
                    <select class="profile-notif-select <?php echo $pushPrefs['auction_enabled'] ? 'is-enabled' : 'is-disabled'; ?>" id="notif_lelang" name="notif_lelang">
                        <option value="enabled" <?php echo $pushPrefs['auction_enabled'] ? 'selected' : ''; ?>>Enabled</option>
                        <option value="disabled" <?php echo !$pushPrefs['auction_enabled'] ? 'selected' : ''; ?>>Disabled</option>
                    </select>
                </div>

                <div class="profile-notif-toggle-description">
                    <div class="profile-notif-text">
                        <label class="profile-notif-label" for="notif_pesanan">Order</label>
                        <span class="profile-notif-subtext">Notifikasi status pesanan terbaru.</span>
                    </div>
                    <select class="profile-notif-select <?php echo $pushPrefs['order_enabled'] ? 'is-enabled' : 'is-disabled'; ?>" id="notif_pesanan" name="notif_pesanan">
                        <option value="enabled" <?php echo $pushPrefs['order_enabled'] ? 'selected' : ''; ?>>Enabled</option>
                        <option value="disabled" <?php echo !$pushPrefs['order_enabled'] ? 'selected' : ''; ?>>Disabled</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="profile-edit-button profile-notif-save" id="save-preferences-btn">Simpan Preferensi</button>
        </form>
        
    </div>
</div>

<!-- Modal -->
 <div class="pm-modal-bg" id="pm-modal-bg"> 
<div id="pm-confirmModal" class="pm-modal-content">
<h3>Edit Password</h3>
<p>Apakah kamu yakin ingin mengubah password?</p>
<div class="modal-actions">
    <button id="pm-cancelBtn" >Batal</button>
    <button id="pm-confirmBtn" >Ya</button>
</div>
</div>
</div>

<script>

    // Sync select styling for enabled/disabled states
    const notifSelects = document.querySelectorAll('.profile-notif-select');
    notifSelects.forEach((select) => {
        const toggleStateClass = (el) => {
            el.classList.remove('is-enabled', 'is-disabled');
            el.classList.add(el.value === 'enabled' ? 'is-enabled' : 'is-disabled');
        };
        toggleStateClass(select);
        select.addEventListener('change', () => toggleStateClass(select));
    });

    // MODAL 
    const pmDeleteBtn = document.getElementById('profile-button-delete-icon');
    const pmConfirmModal = document.getElementById('pm-modal-bg');
    const pmCancelBtn = document.getElementById('pm-cancelBtn');
    const pmConfirmBtn = document.getElementById('pm-confirmBtn');
    const deleteForm = document.getElementById('edit-password-form');

    // console.log(pmConfirmModal);
    // console.log(pmDeleteBtn);
    // console.log(pmCancelBtn);
    // console.log(pmConfirmBtn);
    // console.log(deleteForm);

    pmDeleteBtn.addEventListener("click", () => {
        pmConfirmModal.style.display = "flex";
    });

    pmCancelBtn.addEventListener("click", function() {
        pmConfirmModal.style.display = "none";
    });

    pmConfirmBtn.addEventListener("click", function() {
        deleteForm.submit();
    });

    window.addEventListener("click", (event) => {
    if (event.target === pmConfirmModal) {
        pmConfirmModal.style.display = "none";
    }
    });

    // ============================================
    // SMART PUSH NOTIFICATION MANAGEMENT
    // ============================================

    const pushStatusIndicator = document.getElementById('push-status-indicator');
    const notificationForm = document.getElementById('notification-form');
    const savePrefBtn = document.getElementById('save-preferences-btn');
    const notifSelects = document.querySelectorAll('.profile-notif-select');
    
    let currentSubscription = null;

    // Convert VAPID public key from base64 to Uint8Array
    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding)
            .replace(/\-/g, '+')
            .replace(/_/g, '/');
        
        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);
        
        for (let i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }
        return outputArray;
    }

    // Check subscription status on page load
    async function checkSubscriptionStatus() {
        try {
            // Check if browser supports notifications
            if (!('Notification' in window)) {
                pushStatusText.textContent = '❌ Browser tidak mendukung notifikasi';
                pushStatusText.style.color = '#dc3545';
                return;
            }

            // Check if service worker is supported
            if (!('serviceWorker' in navigator)) {
                pushStatusText.textContent = '❌ Browser tidak mendukung Service Worker';
                pushStatusText.style.color = '#dc3545';
                return;
            }

            // Check permission
            if (Notification.permission === 'denied') {
                pushStatusText.textContent = '🔕 Notifikasi diblokir di browser';
                pushStatusText.style.color = '#dc3545';
                return;
            }

            // Get service worker registration
            const registration = await navigator.serviceWorker.ready;
            const subscription = await registration.pushManager.getSubscription();

            if (subscription) {
                pushStatusText.textContent = '✅ Push notification aktif';
                pushStatusText.style.color = '#28a745';
                disablePushBtn.style.display = 'inline-block';
                enablePushBtn.style.display = 'none';
            } else {
                pushStatusText.textContent = '🔔 Push notification belum aktif';
                pushStatusText.style.color = '#ffc107';
                enablePushBtn.style.display = 'inline-block';
                disablePushBtn.style.display = 'none';
            }
        } catch (error) {
            console.error('Error checking subscription:', error);
            pushStatusText.textContent = '⚠️ Error memeriksa status';
            pushStatusText.style.color = '#dc3545';
        }
    }

    // Enable push notifications
    async function enablePushNotifications() {
        try {
            enablePushBtn.disabled = true;
            pushStatusText.textContent = '⏳ Mengaktifkan...';

            // Request permission
            const permission = await Notification.requestPermission();
            
            if (permission !== 'granted') {
                pushStatusText.textContent = '❌ Izin notifikasi ditolak';
                pushStatusText.style.color = '#dc3545';
                enablePushBtn.disabled = false;
                return;
            }

            // Get VAPID public key from Node.js API
            const vapidResponse = await fetch('/api/node/push/vapid-public-key');
            if (!vapidResponse.ok) {
                throw new Error('Failed to get VAPID key');
            }
            const { publicKey } = await vapidResponse.json();

            // Register service worker if not already registered
            const registration = await navigator.serviceWorker.register('/service-worker.js', { scope: '/' });
            await navigator.serviceWorker.ready;

            // Subscribe to push manager
            const subscription = await registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(publicKey)
            });

            // Send subscription to Node.js backend
            const subscribeResponse = await fetch('/api/node/push/subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                credentials: 'include',
                body: JSON.stringify({
                    endpoint: subscription.endpoint,
                    keys: {
                        p256dh: btoa(String.fromCharCode(...new Uint8Array(subscription.getKey('p256dh')))),
                        auth: btoa(String.fromCharCode(...new Uint8Array(subscription.getKey('auth'))))
                    }
                })
            });

            if (!subscribeResponse.ok) {
                throw new Error('Failed to save subscription');
            }

            pushStatusText.textContent = '✅ Push notification berhasil diaktifkan!';
            pushStatusText.style.color = '#28a745';
            disablePushBtn.style.display = 'inline-block';
            enablePushBtn.style.display = 'none';
            enablePushBtn.disabled = false;

        } catch (error) {
            console.error('Error enabling push:', error);
            pushStatusText.textContent = '❌ Gagal mengaktifkan: ' + error.message;
            pushStatusText.style.color = '#dc3545';
            enablePushBtn.disabled = false;
        }
    }

    // Disable push notifications
    async function disablePushNotifications() {
        try {
            disablePushBtn.disabled = true;
            pushStatusText.textContent = '⏳ Menonaktifkan...';

            const registration = await navigator.serviceWorker.ready;
            const subscription = await registration.pushManager.getSubscription();

            if (subscription) {
                // Unsubscribe from push manager
                await subscription.unsubscribe();

                // Remove from Node.js backend
                await fetch('/api/node/push/unsubscribe', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    credentials: 'include',
                    body: JSON.stringify({
                        endpoint: subscription.endpoint
                    })
                });
            }

            pushStatusText.textContent = '🔕 Push notification dinonaktifkan';
            pushStatusText.style.color = '#ffc107';
            enablePushBtn.style.display = 'inline-block';
            disablePushBtn.style.display = 'none';
            disablePushBtn.disabled = false;

        } catch (error) {
            console.error('Error disabling push:', error);
            pushStatusText.textContent = '❌ Gagal menonaktifkan: ' + error.message;
            pushStatusText.style.color = '#dc3545';
            disablePushBtn.disabled = false;
        }
    }

    // Event listeners
    enablePushBtn.addEventListener('click', enablePushNotifications);
    disablePushBtn.addEventListener('click', disablePushNotifications);

    // Check status on page load
    checkSubscriptionStatus();

</script>





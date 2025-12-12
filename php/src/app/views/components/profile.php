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

    const notificationForm = document.getElementById('notification-form');
    const savePrefBtn = document.getElementById('save-preferences-btn');
    
    let currentSubscription = null;

    // Utility: Convert VAPID key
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

    // Check if any notification is enabled
    function isAnyNotificationEnabled() {
        return Array.from(notifSelects).some(select => select.value === 'enabled');
    }

    // Check current subscription status
    async function checkCurrentSubscription() {
        try {
            if ('serviceWorker' in navigator) {
                const registration = await navigator.serviceWorker.ready;
                currentSubscription = await registration.pushManager.getSubscription();
            }
        } catch (error) {
            console.error('Error checking subscription:', error);
        }
    }

    // Subscribe to push notifications
    async function subscribeToPush() {
        try {
            // Request permission
            const permission = await Notification.requestPermission();
            if (permission !== 'granted') {
                alert('Izin notifikasi browser diperlukan untuk menerima update.');
                return false;
            }

            // Get VAPID key
            const vapidResponse = await fetch('/api/node/push/vapid-public-key');
            if (!vapidResponse.ok) throw new Error('Failed to get VAPID key');
            const { publicKey } = await vapidResponse.json();

            // Register service worker
            const registration = await navigator.serviceWorker.register('/service-worker.js', { scope: '/' });
            await navigator.serviceWorker.ready;

            // Subscribe
            const subscription = await registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(publicKey)
            });

            // Save to backend
            const response = await fetch('/api/node/push/subscribe', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'include',
                body: JSON.stringify({
                    endpoint: subscription.endpoint,
                    keys: {
                        p256dh: btoa(String.fromCharCode(...new Uint8Array(subscription.getKey('p256dh')))),
                        auth: btoa(String.fromCharCode(...new Uint8Array(subscription.getKey('auth'))))
                    }
                })
            });

            if (!response.ok) throw new Error('Failed to save subscription');
            
            currentSubscription = subscription;
            return true;
        } catch (error) {
            console.error('Error subscribing to push:', error);
            alert('Gagal mengaktifkan push notification: ' + error.message);
            return false;
        }
    }

    // Unsubscribe from push notifications
    async function unsubscribeFromPush() {
        try {
            if (currentSubscription) {
                await currentSubscription.unsubscribe();
                
                await fetch('/api/node/push/unsubscribe', {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json' },
                    credentials: 'include',
                    body: JSON.stringify({ endpoint: currentSubscription.endpoint })
                });
                
                currentSubscription = null;
            }
            return true;
        } catch (error) {
            console.error('Error unsubscribing:', error);
            return false;
        }
    }

    // Handle form submission
    notificationForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const anyEnabled = isAnyNotificationEnabled();
        
        // Auto-handle push subscription based on preferences
        if (anyEnabled && !currentSubscription) {
            savePrefBtn.disabled = true;
            savePrefBtn.textContent = 'Mengaktifkan Push...';
            
            const subscribed = await subscribeToPush();
            if (!subscribed) {
                savePrefBtn.disabled = false;
                savePrefBtn.textContent = 'Simpan Preferensi';
                return; // Don't submit if subscription failed
            }
        } else if (!anyEnabled && currentSubscription) {
            // All disabled, unsubscribe
            await unsubscribeFromPush();
        }
        
        // Submit the form
        savePrefBtn.textContent = 'Menyimpan...';
        notificationForm.submit();
    });

    // Initialize - check current subscription on page load
    checkCurrentSubscription();

</script>





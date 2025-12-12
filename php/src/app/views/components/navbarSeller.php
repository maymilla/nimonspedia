<?php
// components/seller-navbar.php
include __DIR__ . '/../modal/topup-balance.php';

// Initialize feature flag helper
$featureHelper = new FeatureFlagHelper();
$userId = $_SESSION['user_id'] ?? null;

// Check feature access
$chatAccess = $featureHelper->checkFeatureAccess($userId, FeatureFlagHelper::CHAT);
?>
<nav class="navbar">
    <a href="/dashboard" class="logo">
        <span>Nimonspedia</span>
    </a>
    <form action="search.php" method="GET" class="search-bar">
        <input 
            type="text" 
            name="query"
            class="search-input"
            placeholder="Cari produk, toko, atau kategori..."
        >
    </form>

    <div class="balance-display" onclick="openTopupModal()">
        <span id="balance-display">Balance: Rp 0</span>
    </div>
    <div class="user-menu">
        <div class="user-avatar" onclick="toggleDropdown()">
            <?php if (isset($_SESSION['avatar_path'])): ?>
                <img src="<?php echo $_SESSION['avatar_path']; ?>"/>
            <?php else: ?>
                <img src="/public/assets/images/profiles/default-avatar.webp"/>
            <?php endif; ?>

        </div>
        <div class="dropdown-menu" id="Dropdown">
            <?php if ($chatAccess['enabled']): ?>
                <a href="/chat" class="dropdown-item">
                    <span>Chat</span>
                </a>
            <?php endif; ?>

            <a href="/profile" class="dropdown-item">
                <span>Profile</span>
            </a>
            <a href="/dashboard" class="dropdown-item">
                <span>Dashboard</span>
            </a>
            <a href="/productmanagement" class="dropdown-item">
                <span>Product Management</span>
            </a>
            <a href="ordermanagement" class="dropdown-item">
                <span>Order Management</span>
            </a>
            <a href="/logout" class="dropdown-item logout" id="logoutBtn">
                <span>Logout</span>
            </a>
        </div>
    </div>

</nav>

<script>

function toggleDropdown() {
    const dropdown = document.getElementById('Dropdown');
    dropdown.classList.toggle('active');
}

function closeDropdown() {
    const dropdown = document.getElementById('Dropdown');
    dropdown.classList.remove('active');
}

document.addEventListener('click', function(event) {
    const userMenu = document.querySelector('.user-menu');

    if (userMenu && !userMenu.contains(event.target)) {
        closeDropdown();
    }
});

</script>

<?php
// components/seller-navbar.php
?>
<nav class="navbar">
    <a href="/dashboard" class="navbar-logo">
        <div class="logo-icon">🛍️</div>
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

    <!-- <div class="seller-nav-menu" onclick="toggleSellerDropdown()">
        <span class="nav-link">Menu</span>
    </div>
    <div class="dropdown-menu" id="sellerDropdown">
        <a href="/dashboard" class="dropdown-item">
            <span>Dashboard</span>
        </a>
        <a href="/productmanagement" class="dropdown-item">
            <span>Products</span>
        </a>
        <a href="/ordermanagement" class="dropdown-item">
            <span>Orders</span>
        </a>
    </div>
    <div class="seller-balance">
        <span>Balance: Rp 5.000.000</span>
    </div>
    <button class="seller-logout" id="logoutBtn">Logout</button> -->
    <div class="balance-display" onclick="openTopupModal()">
        <span>Balance: Rp 1.250.000</span>
    </div>
    <div class="user-menu">
        <div class="user-avatar" onclick="toggleBuyerDropdown()">
            <?php if (isset($_SESSION['avatar_path'])): ?>
                <img src="<?php echo $_SESSION['avatar_path']; ?>"/>
            <?php else: ?>
                <span><?php echo strtoupper(substr($_SESSION['username'], 0, 2)); ?></span>
            <?php endif; ?>
        </div>
        <div class="dropdown-menu" id="buyerDropdown">
            <a href="profile" class="dropdown-item">
                <span>Profile</span>
            </a>
            <a href="dashboard" class="dropdown-item">
                <span>Dashboard</span>
            </a>
            <a href="productmanagement" class="dropdown-item">
                <span>Product Management</span>
            </a>
            <a href="ordermanagement" class="dropdown-item">
                <span>Order Management</span>
            </a>
            <button class="dropdown-item logout" id="logoutBtn">
                <span>Logout</span>
            </button>
        </div>
    </div>

</nav>




<?php
// components/seller-navbar.php
?>
<nav class="navbar">
    <div class="navbar-container">
        <div id="sellerNavbar" class="navbar-content" style="display: flex; width: 100%; align-items: center; justify-content: space-between;">
            <a href="#" class="navbar-logo">
                <div class="logo-icon">🛍️</div>
                <span>Nimonspedia</span>
            </a>
            <div class="navbar-seller">
                <div class="seller-nav-menu" onclick="toggleSellerDropdown()">
                    <a href="#" class="nav-link">Menu</a>
                </div>
                <div class="dropdown-menu" id="sellerDropdown">
                    <a href="#" class="dropdown-item">
                        <span>Dashboard</span>
                    </a>
                    <a href="#" class="dropdown-item">
                        <span>Products</span>
                    </a>
                    <a href="#" class="dropdown-item">
                        <span>Orders</span>
                    </a>
                </div>
                <div class="seller-balance">
                    <span>Balance: Rp 5.000.000</span>
                </div>
                <button class="seller-logout" onclick="handleLogout()">Logout</button>
            </div>
        </div>
    </div>
</nav>




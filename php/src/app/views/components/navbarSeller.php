<?php
// components/seller-navbar.php
?>
<nav class="navbar">
    <div class="navbar-container">
        <div id="sellerNavbar" class="navbar-content">
            <div class="navbar-seller">
                <a href="/dashboard" class="navbar-logo">
                    <div class="logo-icon">🛍️</div>
                    <span>Nimonspedia</span>
                </a>
    
                <div class="seller-nav-menu" onclick="toggleSellerDropdown()">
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
                <div class="search-bar">
                    <form action="search.php" method="GET" class="search-form">
                        <input 
                            type="text" 
                            name="query"
                            class="search-input"
                            placeholder="Cari produk, toko, atau kategori..."
                        >
                    </form>
                </div>
                <div class="seller-balance">
                    <span>Balance: Rp 5.000.000</span>
                </div>
                <button class="seller-logout" id="logoutBtn">Logout</button>
            </div>
        </div>
    </div>
</nav>




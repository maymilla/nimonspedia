<?php
?>
<nav class="navbar">
    <div class="navbar-container">
        <div id="buyerNavbar" class="navbar-content">
            <a href="products" class="navbar-logo">
                <div class="logo-icon">🛍️</div>
                <span>Nimonspedia</span>
            </a>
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
            <div class="navbar-buyer">
                <div class="navbar-actions">
                    <a href="\shoppingcart" class="cart-icon" title="Shopping Cart">
                        🛒
                        <span class="cart-badge">3</span>
                    </a>      
                    <div class="balance-display" onclick="openTopupModal()">
                        <span>Balance: Rp 1.250.000</span>
                    </div>
                    <div class="user-menu">
                        <div class="user-avatar" onclick="toggleBuyerDropdown()">YA</div>
                        <div class="dropdown-menu" id="buyerDropdown">
                            <a href="profile" class="dropdown-item">
                                <span>Profile</span>
                            </a>
                            <a href="orderhistory" class="dropdown-item">
                                <span>Order History</span>
                            </a>
                            <button class="dropdown-item logout" id="logoutBtn">
                                <span>Logout</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>



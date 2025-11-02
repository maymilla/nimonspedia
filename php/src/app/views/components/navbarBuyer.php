<?php include __DIR__ . '/../modal/topup-balance.php'; ?>
<nav class="navbar">
    <a href="products" class="logo">
        <span>Nimonspedia</span>
    </a>
    <form action="search.php" method="GET" class="search-bar">
        <input 
            type="text" 
            name="search"
            class="search-input"
            placeholder="Cari produk, toko, atau kategori..."
        />
    </form>

    <a href="/shoppingcart" class="cart-icon" title="Shopping Cart">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
        </svg>
        <span class="cart-badge" id="cart-badge" style="display: none;">0</span>
    </a>      
    <div class="balance-display" onclick="openTopupModal()">
        <span>Balance: Rp 1.250.000</span>
    </div>
    <div class="user-menu">
        <div class="user-avatar" onclick="toggleDropdown()">
            <?php if (isset($_SESSION['avatar_path'])): ?>
                <img src="<?php echo $_SESSION['avatar_path']; ?>"/>
            <?php else: ?>
                <span><?php echo strtoupper(substr($_SESSION['username'], 0, 2)); ?></span>
            <?php endif; ?>
        </div>
        <div class="dropdown-menu" id="Dropdown">
            <a href="/profile" class="dropdown-item">
                <span>Profile</span>
            </a>
            <a href="/orderhistory" class="dropdown-item">
                <span>Order History</span>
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

// Update cart badge on page load
function updateCartBadge() {
    const cartBadge = document.getElementById('cart-badge');
    if (cartBadge) {
        const xhr = new XMLHttpRequest();
        xhr.open('GET', '/api/shoppingcart/count', true);
        
        xhr.onload = function() {
            if (xhr.status === 200) {
                const count = xhr.responseText;
                cartBadge.textContent = count;
                if (parseInt(count) > 0) {
                    cartBadge.style.display = 'flex';
                } else {
                    cartBadge.style.display = 'none';
                }
            }
        };
        
        xhr.onerror = function() {
            console.error('Failed to update cart badge');
        };
        
        xhr.send();
    }
}

// Update cart badge when page loads
document.addEventListener('DOMContentLoaded', updateCartBadge);

</script>


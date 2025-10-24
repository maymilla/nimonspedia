

function handleLogout() {
    console.log("User logged out");
}

// seller
function toggleSellerDropdown() {
    const dropdown = document.getElementById('sellerDropdown');
    dropdown.classList.toggle('active');
}

function closeSellerDropdown() {
    const dropdown = document.getElementById('sellerDropdown');
    dropdown.classList.remove('active');
}

document.addEventListener('click', function(event) {
    const sellerMenu = document.querySelector('.seller-nav-menu');
    if (sellerMenu && !sellerMenu.contains(event.target)) {
        closeSellerDropdown();
    }
});

// buyer 
function toggleBuyerDropdown() {
    const dropdown = document.getElementById('buyerDropdown');
    dropdown.classList.toggle('active');
}

function closeBuyerDropdown() {
    const dropdown = document.getElementById('buyerDropdown');
    dropdown.classList.remove('active');
}

document.addEventListener('click', function(event) {
    const userMenu = document.querySelector('.user-menu');
    if (userMenu && !userMenu.contains(event.target)) {
        closeBuyerDropdown();
    }
});


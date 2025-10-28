
document.addEventListener('DOMContentLoaded', function() {
    const logoutBtn = document.getElementById('logoutBtn');

    if (logoutBtn) {
        logoutBtn.addEventListener('click', function() {
            // Kirim request logout tapi tidak menunggu response
            navigator.sendBeacon('/logout');

            // Langsung redirect ke login
            window.location.href = '/login';
        });
    }
});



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
    console.log('Toggling buyer dropdown');
    const dropdown = document.getElementById('buyerDropdown');
    console.log(dropdown);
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
        console.log('Clicked outside user menu, closing dropdown');
    } else {
        console.log('Clicked inside user menu');
    }
});


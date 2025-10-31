<?php
$isLoggedIn = isset($_SESSION['user_id']);
$isBuyer = $isLoggedIn && $_SESSION['role'] === 'BUYER';

$cleanDescription = clean_richtext($product['description'] ?? '');
$imagePath = !empty($product['main_image_path']) ? '/public/upload/' . $product['main_image_path'] : '/public/assets/no-image.png';
$storeLogo = !empty($product['store_logo_path']) ? '/public/upload/' . $product['store_logo_path'] : '/public/assets/store-default.png';
?>

<div class="product-detail-page">
  <div class="product-detail-container">

    <!-- Product Image -->
    <div class="product-detail-left">
      <div class="product-main-image">
        <img src="<?= escape($imagePath) ?>" alt="<?= escape($product['product_name']) ?>" />
      </div>
    </div>

    <!-- Product Info-->
    <div class="product-detail-middle">
      
      <!-- Product Name -->
      <h1 class="product-detail-title"><?= escape($product['product_name']) ?></h1>
      
      <!-- Product Price -->
      <div class="product-detail-price">
        <?= formatCurrency($product['price']) ?>
      </div>
      
      <!-- Category Only -->
      <?php if (!empty($product['category_name'])): ?>
      <div class="product-detail-meta">
        <span class="meta-item">
          <i class="fas fa-tag"></i>
          Kategori: <strong><?= escape($product['category_name']) ?></strong>
        </span>
      </div>
      <?php endif; ?>

      <!-- Product Description -->
      <div class="product-detail-description">
        <h3>Deskripsi Produk</h3>
        <div class="description-content">
          <?= $cleanDescription ?: '<p class="text-muted">Tidak ada deskripsi.</p>' ?>
        </div>
      </div>

      <!-- Store Info Box -->
      <div class="product-detail-store-info-box">
        <div class="product-detail-store-header">
          <div class="product-detail-store-logo">
            <img src="<?= escape($storeLogo) ?>" alt="<?= escape($product['store_name']) ?>" />
          </div>
          <div class="product-detail-store-details">
            <h4 class="product-detail-store-name"><?= escape($product['store_name']) ?></h4>
            <?php if (!empty($product['store_description'])): ?>
            <p class="product-detail-store-desc"><?= escape($product['store_description']) ?></p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Action Panel -->
    <div class="product-detail-right">
      <h3 class="product-detail-action-title">Atur jumlah dan catatan</h3>
      
      <!-- Stock Info -->
      <div class="product-detail-stock">
        <i class="fas fa-box"></i>
        Stok: <strong><?= (int)$product['stock'] ?></strong>
      </div>

      <?php if ($isBuyer): ?>
        <?php if ($product['stock'] > 0): ?>
        <form action="/api/shoppingcart/add" method="POST" id="add-to-cart-form">
          <input type="hidden" name="product_id" value="<?= (int)$product['product_id'] ?>" />
          <input type="hidden" name="quantity" id="quantity-input" value="1" />
          <input type="hidden" id="product-price" value="<?= (int)$product['price'] ?>" />
          
          <div class="add-to-cart-section">
            <!-- Quantity Selector -->
            <div class="quantity-selector">
              <label>Jumlah:</label>
              <div class="qty-controls">
                <button class="qty-btn" id="qty-minus" type="button">
                  <i class="fas fa-minus"></i>
                </button>
                <input type="number" class="qty-input" id="qty-display" value="1" min="1" max="<?= (int)$product['stock'] ?>" />
                <button class="qty-btn" id="qty-plus" type="button">
                  <i class="fas fa-plus"></i>
                </button>
              </div>
            </div>

            <!-- Subtotal -->
            <div class="product-detail-subtotal">
              <span class="product-detail-subtotal-label">Subtotal</span>
              <span class="product-detail-subtotal-price" id="subtotal-price"><?= formatCurrency($product['price']) ?></span>
            </div>

            <!-- Add to Cart Button -->
            <button class="btn btn-add-to-cart" type="submit">
              <i class="fas fa-shopping-cart"></i>
              + Keranjang
            </button>
          </div>
        </form>
        <?php else: ?>
        <div class="out-of-stock-notice">
          <i class="fas fa-exclamation-circle"></i>
          Produk ini sedang habis
        </div>
        <?php endif; ?>
      <?php else: ?>
        <div class="login-prompt">
          <i class="fas fa-info-circle"></i>
          <span>Silakan <a href="/login?redirect=<?= urlencode('/products/' . $product['product_id']) ?>">login</a> sebagai buyer untuk menambahkan produk ke keranjang.</span>
        </div>
      <?php endif; ?>
    </div>

  </div>
</div>

    </div>
  </div>
</div>

<?php if ($isBuyer && $product['stock'] > 0): ?>
<script>
(function() {
  'use strict';
  
  // Quantity controls and subtotal
  const maxStock = <?= (int)$product['stock'] ?>;
  const productPrice = parseInt(document.getElementById('product-price').value);
  let quantity = 1;

  const qtyDisplay = document.getElementById('qty-display');
  const qtyInput = document.getElementById('quantity-input');
  const qtyMinus = document.getElementById('qty-minus');
  const qtyPlus = document.getElementById('qty-plus');
  const subtotalElement = document.getElementById('subtotal-price');

  // Format currency
  function formatCurrency(amount) {
    return 'Rp' + amount.toLocaleString('id-ID');
  }

  // Update subtotal
  function updateSubtotal() {
    const subtotal = productPrice * quantity;
    subtotalElement.textContent = formatCurrency(subtotal);
  }

  // Update button states
  function updateButtons() {
    qtyMinus.disabled = quantity <= 1;
    qtyPlus.disabled = quantity >= maxStock;
  }

  // Decrease quantity
  qtyMinus.addEventListener('click', function() {
    if (quantity > 1) {
      quantity--;
      qtyDisplay.value = quantity;
      qtyInput.value = quantity;
      updateButtons();
      updateSubtotal();
    }
  });

  // Increase quantity
  qtyPlus.addEventListener('click', function() {
    if (quantity < maxStock) {
      quantity++;
      qtyDisplay.value = quantity;
      qtyInput.value = quantity;
      updateButtons();
      updateSubtotal();
    }
  });

  // Handle manual input
  qtyDisplay.addEventListener('input', function() {
    let value = parseInt(qtyDisplay.value);
    
    // Validate input
    if (isNaN(value) || value < 1) {
      value = 1;
    } else if (value > maxStock) {
      value = maxStock;
    }
    
    quantity = value;
    qtyDisplay.value = quantity;
    qtyInput.value = quantity;
    updateButtons();
    updateSubtotal();
  });

  // Handle blur (when user leaves the input)
  qtyDisplay.addEventListener('blur', function() {
    if (qtyDisplay.value === '' || isNaN(parseInt(qtyDisplay.value))) {
      quantity = 1;
      qtyDisplay.value = quantity;
      qtyInput.value = quantity;
      updateButtons();
      updateSubtotal();
    }
  });

  // Initialize button states
  updateButtons();
  updateSubtotal();

  // Update cart badge on page load
  updateCartBadge();

  // Update cart badge count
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
})();
</script>
<?php endif; ?>

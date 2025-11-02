<?php
$isEmpty = empty($checkoutGroups);
include __DIR__ . '/../modal/topup-balance.php';
requireBuyer();
?>

<div class="shopping-cart-page">
  <div class="shopping-cart-container">
    <h1 class="shopping-cart-title">Checkout</h1>

    <?php if ($isEmpty): ?>
      <div class="shopping-cart-empty">
        <i class="fas fa-shopping-bag"></i>
        <p>Tidak ada produk untuk checkout</p>
        <a href="/shoppingcart" class="btn-primary">Kembali ke Keranjang</a>
      </div>

    <?php else: ?>
      <div class="shopping-cart-content">
        <div class="shopping-cart-items">
          
          <!-- Shipping Address Section -->
          <div class="checkout-address-section">
            <h3><i class="fas fa-map-marker-alt"></i> Alamat Pengiriman</h3>
            <div class="checkout-address-box">
              <p class="address-name"><strong><?php echo escape($userName); ?></strong></p>
              <p class="address-text"><?php echo escape($shippingAddress); ?></p>
              <a href="/profile" class="address-change-link">
                <i class="fas fa-edit"></i> Ubah Alamat
              </a>
            </div>
          </div>

          <!-- Products Section -->
          <?php foreach ($checkoutGroups as $group): ?>
            <div class="shopping-cart-store-group" data-store-id="<?php echo $group['store_id']; ?>">
              <div class="shopping-cart-store-header">
                <div class="shopping-cart-store-info">
                  <?php if (!empty($group['store_logo_path'])): ?>
                    <?php
                    $imgPath = '/public/assets/images/stores/' . $group['store_logo_path'];
                    ?>
                    <img src="<?php echo escape($imgPath); ?>" alt="<?php echo escape($group['store_name']); ?>" class="shopping-cart-store-logo">
                  <?php else: ?>
                    <div class="shopping-cart-store-logo" style="background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600;">
                      <?php echo strtoupper(substr($group['store_name'], 0, 1)); ?>
                    </div>
                  <?php endif; ?>
                  <span class="shopping-cart-store-name"><?php echo escape($group['store_name']); ?></span>
                </div>
                <div class="shopping-cart-store-total">
                  <span class="store-total-value"><?php echo formatCurrency($group['total']); ?></span>
                </div>
              </div>

              <div class="checkout-items-list">
                <?php foreach ($group['items'] as $item): ?>
                <div class="checkout-item">
                  <div class="checkout-item-image">
                    <?php 
                    $imgPath = !empty($item['main_image_path']) ? '/public/assets/images/products/' . $item['main_image_path'] : '/public/assets/images/tes.jpg';
                    ?>
                    <img src="<?= escape($imgPath) ?>" alt="<?= escape($item['product_name']) ?>">
                  </div>

                  <div class="checkout-item-info">
                    <h4 class="checkout-item-name"><?= escape($item['product_name']) ?></h4>
                  </div>
                  <div class="checkout-item-subtotal">
                    <span class="subtotal-value"><?= $item['quantity'] ?> x <?= formatCurrency($item['price']) ?></span>
                  </div>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>

        </div>

        <!-- Summary Panel -->
        <div class="shopping-cart-summary">
          <h3 class="shopping-cart-summary-title">Ringkasan Belanja</h3>

          <!-- Balance Info -->
          <div class="checkout-balance-section">
            <div class="balance-item">
              <span>Balance Saat Ini</span>
              <span class="balance-current"><?php echo formatCurrency($currentBalance); ?></span>
            </div>
            <div class="balance-item">
              <span>Total Harga (<?php echo $totalQuantity; ?> barang)</span>
              <span class="balance-deduct">-<?php echo formatCurrency($grandTotal); ?></span>
            </div>
            <div class="balance-divider"></div>
            <div class="balance-item balance-after">
              <span>Balance Setelah Checkout</span>
              <span class="<?php echo $isBalanceSufficient ? 'balance-sufficient' : 'balance-insufficient'; ?>">
                <?php echo formatCurrency($balanceAfterCheckout); ?>
              </span>
            </div>

            <?php if (!$isBalanceSufficient): ?>
              <div class="balance-warning">
                <span>Balance tidak mencukupi. Silakan top-up terlebih dahulu.</span>
              </div>
              <a href="#" class="btn-topup" onclick="openTopupModal(); return false;">
                <i class="fas fa-wallet"></i> Top-up Balance
              </a>
            <?php endif; ?>
          </div>

          <div class="shopping-cart-summary-divider"></div>

          <div class="shopping-cart-summary-total">
            <span>Total Tagihan</span>
            <span><?php echo formatCurrency($grandTotal); ?></span>
          </div>

          <button 
            class="shopping-cart-checkout-btn" 
            id="checkout-btn"
            <?php echo !$isBalanceSufficient ? 'disabled' : ''; ?>
          >
            Bayar Sekarang
          </button>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Loading Overlay -->
<div class="shopping-cart-loading" id="checkout-loading" style="display: none;">
  <div class="shopping-cart-loading-spinner"></div>
</div>

<!-- Confirmation Modal -->
<div class="shopping-cart-modal" id="confirm-modal" style="display: none;">
  <div class="shopping-cart-modal-content">
    <h3>Konfirmasi Pembayaran</h3>
    <p>Apakah Anda yakin ingin melanjutkan pembayaran?</p>
    <div class="checkout-confirm-details">
      <div class="confirm-item">
        <span>Total Harga (<?php echo $totalQuantity; ?> barang)</span>
        <span><strong>-<?php echo formatCurrency($grandTotal); ?></strong></span>
      </div>
      <div class="confirm-item">
        <span>Balance Setelah Checkout</span>
        <span><strong><?php echo formatCurrency($balanceAfterCheckout); ?></strong></span>
      </div>
    </div>
    <p class="checkout-note">Order akan dikirim ke seller untuk menunggu konfirmasi.</p>
    <div class="shopping-cart-modal-actions">
      <button class="modal-btn btn-secondary" id="cancel-checkout">Batal</button>
      <button class="modal-btn btn-primary" id="confirm-checkout">Ya, Bayar Sekarang</button>
    </div>
  </div>
</div>

<script>
(function() {
  'use strict';

  const checkoutBtn = document.getElementById('checkout-btn');
  const confirmModal = document.getElementById('confirm-modal');
  const cancelCheckoutBtn = document.getElementById('cancel-checkout');
  const confirmCheckoutBtn = document.getElementById('confirm-checkout');
  const loading = document.getElementById('checkout-loading');

  // Show loading
  function showLoading() {
    loading.style.display = 'flex';
  }

  // Hide loading
  function hideLoading() {
    loading.style.display = 'none';
  }

  // Show confirmation modal
  if (checkoutBtn) {
    checkoutBtn.addEventListener('click', function() {
      if (!checkoutBtn.disabled) {
        confirmModal.style.display = 'flex';
      }
    });
  }

  // Cancel checkout
  cancelCheckoutBtn.addEventListener('click', function() {
    confirmModal.style.display = 'none';
  });

  // Close modal on outside click
  confirmModal.addEventListener('click', function(e) {
    if (e.target === confirmModal) {
      confirmModal.style.display = 'none';
    }
  });

  // Process checkout
  confirmCheckoutBtn.addEventListener('click', function() {
    confirmModal.style.display = 'none';
    showLoading();

    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/checkout', true);
    xhr.setRequestHeader('Content-Type', 'application/json');

    xhr.onload = function() {
      hideLoading();
      
      if (xhr.status === 200) {
        const response = JSON.parse(xhr.responseText);
        
        if (response.success) {
          // Redirect to order history with success message
          window.location.href = '/orderhistory?success=' + encodeURIComponent(response.message);
        } else {
          alert('Error: ' + response.message);
        }
      } else {
        alert('Terjadi kesalahan. Silakan coba lagi.');
      }
    };

    xhr.onerror = function() {
      hideLoading();
      alert('Terjadi kesalahan jaringan. Silakan coba lagi.');
    };

    xhr.send(JSON.stringify({}));
  });

})();
</script>

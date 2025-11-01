<?php
$isEmpty = empty($cartGroups);
?>

<div class="shopping-cart-page">
  <div class="shopping-cart-container">
    <h1 class="shopping-cart-title">Keranjang</h1>

    <?php if ($isEmpty): ?>
      <div class="shopping-cart-empty">
        <i class="fas fa-shopping-cart"></i>
        <h2>Wah, keranjang belanjamu kosong</h2>
        <p>Yuk, isi dengan barang-barang impianmu!</p>
        <a href="/discover" class="btn btn-primary">Mulai Belanja</a>
      </div>

    <?php else: ?>
      <div class="shopping-cart-content">
        <div class="shopping-cart-items">
          <div class="shopping-cart-actions">
            <div class="shopping-cart-select-all-top">
              <input type="checkbox" id="select-all-checkbox">
              <label for="select-all-checkbox">Pilih Semua (<span id="total-item-types">0</span>)</label>
            </div>
            <button class="btn-delete-selected" id="delete-selected-btn" style="display: none;">
              <i class="fas fa-trash"></i>
              Hapus
            </button>
          </div>

          <?php foreach ($cartGroups as $group): ?>
          <div class="shopping-cart-store-group" data-store-id="<?= $group['store_id'] ?>">
            <div class="shopping-cart-store-header">
              <div class="shopping-cart-store-info">
                <input type="checkbox" class="shopping-cart-store-checkbox" data-store-id="<?= $group['store_id'] ?>">
                <?php if (!empty($group['store_logo_path'])): ?>
                  <img src="/public/upload/<?= escape($group['store_logo_path']) ?>" alt="<?= escape($group['store_name']) ?>" class="shopping-cart-store-logo">
                <?php endif; ?>
                <h3 class="shopping-cart-store-name"><?= escape($group['store_name']) ?></h3>
              </div>
              <div class="shopping-cart-store-total" data-store-id="<?= $group['store_id'] ?>">
                <span class="store-total-value">Rp0</span>
              </div>
            </div>

            <div class="shopping-cart-items-list">
              <?php foreach ($group['items'] as $item): ?>
              <div class="shopping-cart-item" data-cart-id="<?= $item['cart_item_id'] ?>" data-product-id="<?= $item['product_id'] ?>" data-price="<?= $item['price'] ?>" data-max-stock="<?= $item['stock'] ?>">
                <div>
                  <div class="shopping-cart-item-checkbox-wrapper">
                    <input type="checkbox" class="shopping-cart-item-checkbox" data-cart-id="<?= $item['cart_item_id'] ?>" <?= isset($item['is_selected']) && $item['is_selected'] ? 'checked' : '' ?>>
                  </div>

                  <div class="shopping-cart-item-image">
                    <?php 
                    $imgPath = !empty($item['main_image_path']) ? '/public/upload/' . $item['main_image_path'] : '/public/assets/no-image.png';
                    ?>
                    <img src="<?= escape($imgPath) ?>" alt="<?= escape($item['product_name']) ?>">
                  </div>

                  <div class="shopping-cart-item-info">
                    <h4 class="shopping-cart-item-name"><?= escape($item['product_name']) ?></h4>
                    <p class="shopping-cart-item-price"><?= formatCurrency($item['price']) ?></p>
                    <p class="shopping-cart-item-stock">Stok: <?= $item['stock'] ?></p>
                  </div>

                  <div class="shopping-cart-item-subtotal">
                    <span class="subtotal-value"><?= formatCurrency($item['subtotal']) ?></span>
                  </div>
                </div>

                <div>
                  <div class="shopping-cart-item-actions">
                    <button class="shopping-cart-item-delete" title="Hapus">
                      <i class="fas fa-trash"></i>
                    </button>

                    <div class="shopping-cart-item-quantity">
                      <button class="shopping-cart-qty-btn qty-minus" data-action="decrease">
                        <i class="fas fa-minus"></i>
                      </button>
                      <input type="number" class="shopping-cart-qty-input" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>">
                      <button class="shopping-cart-qty-btn qty-plus" data-action="increase">
                        <i class="fas fa-plus"></i>
                      </button>
                      <div class="shopping-cart-item-loading" style="display: none;">
                        <i class="fas fa-spinner fa-spin"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <div class="shopping-cart-summary">
          <h3 class="shopping-cart-summary-title">Ringkasan Belanja</h3>

          <div class="shopping-cart-summary-item">
            <span>Total Item Dipilih:</span>
            <span id="summary-total-items">0</span>
          </div>

          <div class="shopping-cart-summary-total">
            <span>Total Harga</span>
            <span id="summary-grand-total">Rp0</span>
          </div>

          <button class="btn btn-primary shopping-cart-checkout-btn" id="checkout-btn" disabled>
            Beli (<span id="summary-checkout-count">0</span>)
          </button>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="shopping-cart-loading" id="cart-loading" style="display: none;">
  <div class="shopping-cart-loading-spinner"></div>
</div>

<div class="shopping-cart-modal" id="delete-modal" style="display: none;">
  <div class="shopping-cart-modal-content">
    <h3>Hapus Produk</h3>
    <p>Apakah Anda yakin ingin menghapus produk ini dari keranjang?</p>
    <div class="shopping-cart-modal-actions">
      <button class="btn btn-secondary" id="cancel-delete">Batal</button>
      <button class="btn btn-danger" id="confirm-delete">Hapus</button>
    </div>
  </div>
</div>

<script>
(function() {
  'use strict';

  const cartItems = document.querySelectorAll('.shopping-cart-item');
  const loading = document.getElementById('cart-loading');
  const deleteModal = document.getElementById('delete-modal');
  const confirmDeleteBtn = document.getElementById('confirm-delete');
  const cancelDeleteBtn = document.getElementById('cancel-delete');
  let itemToDelete = null;

  // Debounce utility function
  function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
      const later = function() {
        clearTimeout(timeout);
        func(...args);
      };
      clearTimeout(timeout);
      timeout = setTimeout(later, wait);
    };
  }
  
  // Update grand total and item count (based on selected items)
  function updateSummary() {
    let grandTotal = 0;
    let totalSelectedItems = 0;
    let totalSelectedQuantity = 0;

    // Calculate total item types (all items in cart)
    const totalItemTypes = document.querySelectorAll('.shopping-cart-item').length;

    // Calculate totals per store and update store headers
    document.querySelectorAll('.shopping-cart-store-group').forEach(function(storeGroup) {
      const storeId = storeGroup.getAttribute('data-store-id');
      let storeTotal = 0;

      storeGroup.querySelectorAll('.shopping-cart-item').forEach(function(item) {
        const checkbox = item.querySelector('.shopping-cart-item-checkbox');
        
        if (checkbox && checkbox.checked) {
          const price = parseInt(item.getAttribute('data-price'));
          const quantity = parseInt(item.querySelector('.shopping-cart-qty-input').value);
          const subtotal = price * quantity;
          
          storeTotal += subtotal;
          grandTotal += subtotal;
          totalSelectedItems++;
          totalSelectedQuantity += quantity;
        }
      });

      // Update store total in header
      const storeTotalElement = storeGroup.querySelector('.shopping-cart-store-total[data-store-id="' + storeId + '"] .store-total-value');
      if (storeTotalElement) {
        storeTotalElement.textContent = formatCurrency(storeTotal);
      }
    });

    // Update "Pilih Semua (jenis)" count
    const totalItemTypesSpan = document.getElementById('total-item-types');
    if (totalItemTypesSpan) {
      totalItemTypesSpan.textContent = totalItemTypes;
    }

    // Update summary panel
    document.getElementById('summary-total-items').textContent = totalSelectedItems;
    document.getElementById('summary-grand-total').textContent = formatCurrency(grandTotal);
    
    const checkoutCountSpan = document.getElementById('summary-checkout-count');
    if (checkoutCountSpan) {
      checkoutCountSpan.textContent = totalSelectedQuantity;
    }

    // Enable/disable checkout button
    const checkoutBtn = document.getElementById('checkout-btn');
    if (checkoutBtn) {
      checkoutBtn.disabled = totalSelectedItems === 0;
    }

    // Show/hide delete selected button
    const deleteSelectedBtn = document.getElementById('delete-selected-btn');
    if (deleteSelectedBtn) {
      deleteSelectedBtn.style.display = totalSelectedItems > 0 ? 'flex' : 'none';
    }

    // Update cart badge
    updateCartBadge();
  }

  // Format currency
  function formatCurrency(amount) {
    return 'Rp' + amount.toLocaleString('id-ID');
  }

  // Show loading on specific item
  function showItemLoading(itemElement) {
    const loadingIndicator = itemElement.querySelector('.shopping-cart-item-loading');
    const qtyButtons = itemElement.querySelectorAll('.shopping-cart-qty-btn');
    
    if (loadingIndicator) {
      loadingIndicator.style.display = 'flex';
    }
    
    qtyButtons.forEach(function(btn) {
      btn.disabled = true;
      btn.style.opacity = '0.5';
    });
  }

  // Hide loading on specific item
  function hideItemLoading(itemElement) {
    const loadingIndicator = itemElement.querySelector('.shopping-cart-item-loading');
    const qtyButtons = itemElement.querySelectorAll('.shopping-cart-qty-btn');
    
    if (loadingIndicator) {
      loadingIndicator.style.display = 'none';
    }
    
    qtyButtons.forEach(function(btn) {
      btn.disabled = false;
      btn.style.opacity = '1';
    });
  }

  // Show full loading overlay (for delete action)
  function showLoading() {
    loading.style.display = 'flex';
  }

  // Hide full loading overlay
  function hideLoading() {
    loading.style.display = 'none';
  }

  // Update quantity via AJAX
  function updateQuantity(cartId, productId, quantity, itemElement) {
    showItemLoading(itemElement);

    const xhr = new XMLHttpRequest();
    xhr.open('PUT', '/api/shoppingcart/' + cartId, true);
    xhr.setRequestHeader('Content-Type', 'application/json');

    xhr.onload = function() {
      hideItemLoading(itemElement);
      
      if (xhr.status === 200) {
        const response = JSON.parse(xhr.responseText);
        
        if (response.success) {
          // Update subtotal
          const subtotalElement = itemElement.querySelector('.subtotal-value');
          subtotalElement.textContent = response.formatted_subtotal;
          
          // Update summary
          updateSummary();
        } else {
          alert(response.message);
          // Revert quantity
          const qtyInput = itemElement.querySelector('.shopping-cart-qty-input');
          qtyInput.value = qtyInput.getAttribute('data-prev-value');
        }
      }
    };

    xhr.onerror = function() {
      hideItemLoading(itemElement);
      alert('Terjadi kesalahan jaringan');
      // Revert quantity
      const qtyInput = itemElement.querySelector('.shopping-cart-qty-input');
      qtyInput.value = qtyInput.getAttribute('data-prev-value');
    };

    xhr.send(JSON.stringify({
      product_id: productId,
      quantity: quantity
    }));
  }

  // Delete item via AJAX
  function deleteItem(cartId, itemElement) {
    showLoading();

    const xhr = new XMLHttpRequest();
    xhr.open('DELETE', '/api/shoppingcart/' + cartId, true);

    xhr.onload = function() {
      hideLoading();
      
      if (xhr.status === 200) {
        const response = JSON.parse(xhr.responseText);
        
        if (response.success) {
          // Remove item from DOM
          const storeGroup = itemElement.closest('.shopping-cart-store-group');
          itemElement.remove();

          // Check if store group is empty
          const remainingItems = storeGroup.querySelectorAll('.shopping-cart-item').length;
          if (remainingItems === 0) {
            storeGroup.remove();
          }

          // Update summary
          updateSummary();
        } else {
          alert(response.message);
        }
      }
    };

    xhr.onerror = function() {
      hideLoading();
      alert('Terjadi kesalahan jaringan');
    };

    xhr.send();
  }

  // Handle quantity buttons and manual input
  cartItems.forEach(function(item) {
    const qtyInput = item.querySelector('.shopping-cart-qty-input');
    const qtyMinus = item.querySelector('.qty-minus');
    const qtyPlus = item.querySelector('.qty-plus');
    const deleteBtn = item.querySelector('.shopping-cart-item-delete');
    const checkbox = item.querySelector('.shopping-cart-item-checkbox');
    const maxStock = parseInt(item.getAttribute('data-max-stock'));
    const cartId = item.getAttribute('data-cart-id');
    const productId = item.getAttribute('data-product-id');

    // Store previous value
    qtyInput.setAttribute('data-prev-value', qtyInput.value);

    // Debounced update function for manual input
    const debouncedUpdate = debounce(function(value) {
      const prevValue = parseInt(qtyInput.getAttribute('data-prev-value'));
      
      if (value !== prevValue) {
        qtyInput.setAttribute('data-prev-value', value);
        updateQuantity(cartId, productId, value, item);
      }
    }, 500);

    // Decrease quantity
    qtyMinus.addEventListener('click', function() {
      const currentQty = parseInt(qtyInput.value);
      if (currentQty > 1) {
        qtyInput.setAttribute('data-prev-value', currentQty);
        qtyInput.value = currentQty - 1;
        updateQuantity(cartId, productId, currentQty - 1, item);
      }
    });

    // Increase quantity
    qtyPlus.addEventListener('click', function() {
      const currentQty = parseInt(qtyInput.value);
      if (currentQty < maxStock) {
        qtyInput.setAttribute('data-prev-value', currentQty);
        qtyInput.value = currentQty + 1;
        updateQuantity(cartId, productId, currentQty + 1, item);
      } else {
        alert('Stok tidak mencukupi. Stok tersedia: ' + maxStock);
      }
    });

    // Validate on blur (fallback for empty/invalid values)
    qtyInput.addEventListener('blur', function() {
      let value = parseInt(qtyInput.value);
      const prevValue = parseInt(qtyInput.getAttribute('data-prev-value'));
      
      if (isNaN(value) || value < 1) {
        qtyInput.value = prevValue;
        return;
      }
      
      if (value > maxStock) {
        alert('Stok tidak mencukupi. Stok tersedia: ' + maxStock);
        qtyInput.value = prevValue;
        return;
      }
      
      if (value !== prevValue) {
        qtyInput.setAttribute('data-prev-value', value);
        updateQuantity(cartId, productId, value, item);
      }
    });

    // Manual input with debounce
    qtyInput.addEventListener('input', function() {
      if (qtyInput.value === '' || qtyInput.value === '0') {
        return;
      }
      
      let value = parseInt(qtyInput.value);
      
      if (isNaN(value) || value < 1) {
        return;
      }
      
      if (value > maxStock) {
        qtyInput.value = maxStock;
        value = maxStock;
      }
      
      debouncedUpdate(value);
    });

    // Handle Enter key
    qtyInput.addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        qtyInput.blur();
      }
    });

    // Checkbox change event
    if (checkbox) {
      checkbox.addEventListener('change', function() {
        // Save checkbox state to database
        saveCheckboxState(cartId, checkbox.checked);
        
        updateSummary();
        updateStoreCheckbox(item.closest('.shopping-cart-store-group'));
        updateSelectAllCheckbox();
      });
    }

    // Delete item
    deleteBtn.addEventListener('click', function() {
      itemToDelete = { cartId: cartId, element: item };
      deleteModal.style.display = 'flex';
    });
  });

  // Modal handlers
  confirmDeleteBtn.addEventListener('click', function() {
    if (itemToDelete) {
      deleteItem(itemToDelete.cartId, itemToDelete.element);
      deleteModal.style.display = 'none';
      itemToDelete = null;
    }
  });

  cancelDeleteBtn.addEventListener('click', function() {
    deleteModal.style.display = 'none';
    itemToDelete = null;
  });

  // Close modal on outside click
  deleteModal.addEventListener('click', function(e) {
    if (e.target === deleteModal) {
      deleteModal.style.display = 'none';
      itemToDelete = null;
    }
  });

  // Update cart badge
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
      
      xhr.send();
    }
  }

  // Save checkbox state to database
  function saveCheckboxState(cartId, isSelected) {
    const xhr = new XMLHttpRequest();
    xhr.open('PATCH', '/api/shoppingcart/' + cartId + '/selection', true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    
    xhr.onload = function() {
      if (xhr.status === 200) {
        const response = JSON.parse(xhr.responseText);
        console.log('Checkbox state saved:', cartId, isSelected, response);
      }
    };
    xhr.send(JSON.stringify({ is_selected: Boolean(isSelected) }));
  }

  // Save all checkbox states
  function saveAllCheckboxStates(isSelected) {
    const xhr = new XMLHttpRequest();
    xhr.open('PATCH', '/api/shoppingcart/selection/all', true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.send(JSON.stringify({ is_selected: Boolean(isSelected) }));
  }

  // Store checkbox handlers
  document.querySelectorAll('.shopping-cart-store-checkbox').forEach(function(storeCheckbox) {
    storeCheckbox.addEventListener('change', function() {
      const storeId = storeCheckbox.getAttribute('data-store-id');
      const storeGroup = document.querySelector('.shopping-cart-store-group[data-store-id="' + storeId + '"]');
      const itemCheckboxes = storeGroup.querySelectorAll('.shopping-cart-item-checkbox');
      
      itemCheckboxes.forEach(function(checkbox) {
        checkbox.checked = storeCheckbox.checked;
        // Save each item's state
        const cartId = checkbox.getAttribute('data-cart-id');
        saveCheckboxState(cartId, storeCheckbox.checked);
      });
      
      updateSummary();
      updateSelectAllCheckbox();
    });
  });

  // Update store checkbox based on items
  function updateStoreCheckbox(storeGroup) {
    const storeCheckbox = storeGroup.querySelector('.shopping-cart-store-checkbox');
    const itemCheckboxes = storeGroup.querySelectorAll('.shopping-cart-item-checkbox');
    const checkedCount = storeGroup.querySelectorAll('.shopping-cart-item-checkbox:checked').length;
    
    if (checkedCount === 0) {
      storeCheckbox.checked = false;
      storeCheckbox.indeterminate = false;
    } else if (checkedCount === itemCheckboxes.length) {
      storeCheckbox.checked = true;
      storeCheckbox.indeterminate = false;
    } else {
      storeCheckbox.checked = false;
      storeCheckbox.indeterminate = true;
    }
  }

  // Select All functionality
  const selectAllCheckbox = document.getElementById('select-all-checkbox');
  if (selectAllCheckbox) {
    selectAllCheckbox.addEventListener('change', function() {
      const allCheckboxes = document.querySelectorAll('.shopping-cart-item-checkbox, .shopping-cart-store-checkbox');
      
      allCheckboxes.forEach(function(checkbox) {
        checkbox.checked = selectAllCheckbox.checked;
        checkbox.indeterminate = false;
      });
      
      // Save all checkbox states to database
      saveAllCheckboxStates(selectAllCheckbox.checked);
      
      updateSummary();
    });
  }

  // Update select all checkbox state
  function updateSelectAllCheckbox() {
    const allItemCheckboxes = document.querySelectorAll('.shopping-cart-item-checkbox');
    const checkedCount = document.querySelectorAll('.shopping-cart-item-checkbox:checked').length;
    
    if (checkedCount === 0) {
      selectAllCheckbox.checked = false;
      selectAllCheckbox.indeterminate = false;
    } else if (checkedCount === allItemCheckboxes.length) {
      selectAllCheckbox.checked = true;
      selectAllCheckbox.indeterminate = false;
    } else {
      selectAllCheckbox.checked = false;
      selectAllCheckbox.indeterminate = true;
    }
  }

  // Initialize summary and checkbox states on page load
  updateSummary();
  
  // Update store checkboxes based on loaded state
  document.querySelectorAll('.shopping-cart-store-group').forEach(function(storeGroup) {
    updateStoreCheckbox(storeGroup);
  });
  
  // Update select all checkbox based on loaded state
  updateSelectAllCheckbox();

  // Delete selected items button
  const deleteSelectedBtn = document.getElementById('delete-selected-btn');
  if (deleteSelectedBtn) {
    deleteSelectedBtn.addEventListener('click', function() {
      const selectedCheckboxes = document.querySelectorAll('.shopping-cart-item-checkbox:checked');
      const count = selectedCheckboxes.length;
      
      if (confirm('Hapus ' + count + ' item yang dipilih?')) {
        showLoading();
        
        let deletedCount = 0;
        const toDelete = Array.from(selectedCheckboxes);
        
        toDelete.forEach(function(checkbox) {
          const item = checkbox.closest('.shopping-cart-item');
          const cartId = item.getAttribute('data-cart-id');
          
          const xhr = new XMLHttpRequest();
          xhr.open('DELETE', '/api/shoppingcart/' + cartId, true);
          
          xhr.onload = function() {
            deletedCount++;
            
            if (xhr.status === 200) {
              const response = JSON.parse(xhr.responseText);
              
              if (response.success) {
                const storeGroup = item.closest('.shopping-cart-store-group');
                item.remove();
                
                const remainingItems = storeGroup.querySelectorAll('.shopping-cart-item').length;
                if (remainingItems === 0) {
                  storeGroup.remove();
                }
              }
            }
            
            // If all deletions are done
            if (deletedCount === toDelete.length) {
              hideLoading();
              updateSummary();
              
              const remainingItems = document.querySelectorAll('.shopping-cart-item').length;
              if (remainingItems === 0) {
                window.location.reload();
              }
            }
          };
          
          xhr.send();
        });
      }
    });
  }

  // Checkout button
  const checkoutBtn = document.getElementById('checkout-btn');
  if (checkoutBtn) {
    checkoutBtn.addEventListener('click', function() {
      // TODO: Implement checkout functionality
      alert('Fitur checkout akan segera hadir!');
    });
  }

})();
</script>

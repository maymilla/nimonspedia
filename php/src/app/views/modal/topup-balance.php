<!-- Top-up Balance Modal -->
<div class="modal-overlay" id="topup-modal" style="display: none;">
  <div class="modal-container">
    <div class="modal-header">
      <h3><i class="fas fa-wallet"></i> Top-up Balance</h3>
      <button class="modal-close" id="close-topup-modal">
        <i class="fas fa-times"></i>
      </button>
    </div>

    <div class="modal-body">
      <div class="topup-current-balance">
        <span>Balance Saat Ini:</span>
        <span class="balance-value"><?php echo formatCurrency($currentBalance ?? 0); ?></span>
      </div>

      <div class="form-group">
        <label for="topup-amount">Jumlah Top-up</label>
        <div class="input-group">
          <span class="input-prefix">Rp</span>
          <input 
            type="number" 
            id="topup-amount" 
            class="form-control" 
            placeholder="0"
            min="10000"
            step="1000"
          >
        </div>
        <small class="form-text">Minimum top-up Rp10.000</small>
      </div>

      <div class="topup-quick-amounts">
        <button type="button" class="quick-amount-btn" data-amount="50000">Rp50.000</button>
        <button type="button" class="quick-amount-btn" data-amount="100000">Rp100.000</button>
        <button type="button" class="quick-amount-btn" data-amount="200000">Rp200.000</button>
        <button type="button" class="quick-amount-btn" data-amount="500000">Rp500.000</button>
        <button type="button" class="quick-amount-btn" data-amount="1000000">Rp1.000.000</button>
      </div>

      <div class="topup-preview" id="topup-preview" style="display: none;">
        <div class="preview-item">
          <span>Balance Saat Ini:</span>
          <span id="preview-current">Rp0</span>
        </div>
        <div class="preview-item">
          <span>Jumlah Top-up:</span>
          <span id="preview-amount" class="text-primary">+Rp0</span>
        </div>
        <div class="preview-divider"></div>
        <div class="preview-item preview-total">
          <span>Balance Setelah Top-up:</span>
          <span id="preview-total">Rp0</span>
        </div>
      </div>
    </div>

    <div class="modal-footer">
      <button type="button" class="btn-secondary" id="cancel-topup">Batal</button>
      <button type="button" class="btn-primary" id="confirm-topup" disabled>Top-up Sekarang</button>
    </div>
  </div>
</div>

<script>
(function() {
  'use strict';

  // Prevent multiple initialization
  if (window.topupModalInitialized) {
    return;
  }
  window.topupModalInitialized = true;

  const topupModal = document.getElementById('topup-modal');
  const closeModalBtn = document.getElementById('close-topup-modal');
  const cancelBtn = document.getElementById('cancel-topup');
  const confirmBtn = document.getElementById('confirm-topup');
  const amountInput = document.getElementById('topup-amount');
  const quickAmountBtns = document.querySelectorAll('.quick-amount-btn');
  const preview = document.getElementById('topup-preview');
  let currentBalance = <?php echo $currentBalance ?? 0; ?>;
  let isProcessing = false; // Flag to prevent double submission

  // Fetch current balance from API
  function fetchCurrentBalance(callback) {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', '/api/balance', true);
    
    xhr.onload = function() {
      if (xhr.status === 200) {
        const response = JSON.parse(xhr.responseText);
        currentBalance = response.balance;
        
        // Update display in modal
        const balanceValueElement = document.querySelector('.topup-current-balance .balance-value');
        if (balanceValueElement) {
          balanceValueElement.textContent = formatCurrency(currentBalance);
        }
        
        if (callback) callback();
      }
    };
    
    xhr.onerror = function() {
      console.error('Failed to fetch balance');
      if (callback) callback();
    };
    
    xhr.send();
  }

  // Open modal
  window.openTopupModal = function() {
    topupModal.style.display = 'flex';
    amountInput.value = '';
    preview.style.display = 'none';
    confirmBtn.disabled = true;
    isProcessing = false; // Reset processing flag when opening modal
    confirmBtn.innerHTML = 'Top-up Sekarang'; // Reset button text
    
    // Fetch fresh balance when modal opens
    fetchCurrentBalance();
  };

  // Format currency
  function formatCurrency(amount) {
    return 'Rp' + amount.toLocaleString('id-ID');
  }

  // Close modal
  function closeModal() {
    topupModal.style.display = 'none';
    amountInput.value = '';
    preview.style.display = 'none';
    confirmBtn.disabled = true;
    isProcessing = false; // Reset processing flag when closing modal
    confirmBtn.innerHTML = 'Top-up Sekarang'; // Reset button text
  }

  closeModalBtn.addEventListener('click', closeModal);
  cancelBtn.addEventListener('click', closeModal);

  // Close on outside click
  topupModal.addEventListener('click', function(e) {
    if (e.target === topupModal) {
      closeModal();
    }
  });

  // Update preview
  function updatePreview(amount) {
    if (amount >= 10000) {
      const newBalance = currentBalance + amount;
      
      document.getElementById('preview-current').textContent = formatCurrency(currentBalance);
      document.getElementById('preview-amount').textContent = '+' + formatCurrency(amount);
      document.getElementById('preview-total').textContent = formatCurrency(newBalance);
      
      preview.style.display = 'block';
      confirmBtn.disabled = false;
    } else {
      preview.style.display = 'none';
      confirmBtn.disabled = true;
    }
  }

  // Handle amount input
  amountInput.addEventListener('input', function() {
    const amount = parseInt(amountInput.value) || 0;
    updatePreview(amount);
  });

  // Handle quick amount buttons
  quickAmountBtns.forEach(function(btn) {
    btn.addEventListener('click', function() {
      const amount = parseInt(btn.getAttribute('data-amount'));
      amountInput.value = amount;
      updatePreview(amount);
      
      // Visual feedback
      quickAmountBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
    });
  });

  // Handle confirm top-up
  confirmBtn.addEventListener('click', function handleTopup() {
    // Prevent double submission
    if (isProcessing) {
      return;
    }
    
    const amount = parseInt(amountInput.value) || 0;
    
    if (amount < 10000) {
      alert('Minimum top-up adalah Rp10.000');
      return;
    }

    isProcessing = true;
    confirmBtn.disabled = true;
    confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/api/topup', true);
    xhr.setRequestHeader('Content-Type', 'application/json');

    xhr.onload = function() {
      if (xhr.status === 200) {
        const response = JSON.parse(xhr.responseText);
        
        if (response.success) {
          alert('Top-up berhasil! Balance Anda sekarang: ' + formatCurrency(response.newBalance));
          closeModal();
          
          window.location.reload();
        } else {
          alert('Error: ' + response.message);
          isProcessing = false;
          confirmBtn.disabled = false;
          confirmBtn.innerHTML = 'Top-up Sekarang';
        }
      } else {
        alert('Terjadi kesalahan. Silakan coba lagi.');
        isProcessing = false;
        confirmBtn.disabled = false;
        confirmBtn.innerHTML = 'Top-up Sekarang';
      }
    };

    xhr.onerror = function() {
      alert('Terjadi kesalahan jaringan. Silakan coba lagi.');
      isProcessing = false;
      confirmBtn.disabled = false;
      confirmBtn.innerHTML = 'Top-up Sekarang';
    };

    xhr.send(JSON.stringify({ amount: amount }));
  });

})();
</script>

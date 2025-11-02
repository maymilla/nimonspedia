<?php
    requireSeller();
?>
<div class="order-mgmt-page">
    <div class="order-mgmt-container">
        <h1 class="order-mgmt-title">Kelola Pesanan - <?= htmlspecialchars($storeName) ?></h1>

        <!-- Search Bar -->
        <div class="order-mgmt-search-bar">
            <form method="GET" action="/ordermanagement" class="order-mgmt-search-form">
                <input type="hidden" name="status" value="<?= htmlspecialchars($status) ?>">
                <input type="hidden" name="per_page" value="<?= htmlspecialchars($perPage) ?>">
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Cari Order ID atau Nama Buyer..." 
                    value="<?= htmlspecialchars($search ?? '') ?>"
                    class="order-mgmt-search-input"
                >
                <button type="submit" class="btn btn-primary order-mgmt-search-btn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    Cari
                </button>
                <?php if ($search): ?>
                    <a href="/ordermanagement?status=<?= htmlspecialchars($status) ?>&per_page=<?= htmlspecialchars($perPage) ?>" 
                       class="btn btn-outline order-mgmt-clear-btn">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Filter Tabs -->
        <div class="order-mgmt-filters">
            <a href="/ordermanagement?per_page=<?= $perPage ?><?= $search ? '&search=' . urlencode($search) : '' ?>" 
               class="order-mgmt-filter <?= $status === 'all' ? 'active' : '' ?>">
                Semua (<?= $statusCounts['all'] ?>)
            </a>
            <a href="/ordermanagement?status=waiting_approval&per_page=<?= $perPage ?><?= $search ? '&search=' . urlencode($search) : '' ?>" 
               class="order-mgmt-filter <?= $status === 'waiting_approval' ? 'active' : '' ?>">
                Menunggu Approval (<?= $statusCounts['waiting_approval'] ?>)
            </a>
            <a href="/ordermanagement?status=approved&per_page=<?= $perPage ?><?= $search ? '&search=' . urlencode($search) : '' ?>" 
               class="order-mgmt-filter <?= $status === 'approved' ? 'active' : '' ?>">
                Disetujui (<?= $statusCounts['approved'] ?>)
            </a>
            <a href="/ordermanagement?status=on_delivery&per_page=<?= $perPage ?><?= $search ? '&search=' . urlencode($search) : '' ?>" 
               class="order-mgmt-filter <?= $status === 'on_delivery' ? 'active' : '' ?>">
                Sedang Dikirim (<?= $statusCounts['on_delivery'] ?>)
            </a>
            <a href="/ordermanagement?status=received&per_page=<?= $perPage ?><?= $search ? '&search=' . urlencode($search) : '' ?>" 
               class="order-mgmt-filter <?= $status === 'received' ? 'active' : '' ?>">
                Diterima (<?= $statusCounts['received'] ?>)
            </a>
            <a href="/ordermanagement?status=rejected&per_page=<?= $perPage ?><?= $search ? '&search=' . urlencode($search) : '' ?>" 
               class="order-mgmt-filter <?= $status === 'rejected' ? 'active' : '' ?>">
                Ditolak (<?= $statusCounts['rejected'] ?>)
            </a>
        </div>

        <!-- Per Page Selector -->
        <div class="order-mgmt-controls">
            <div class="order-mgmt-per-page">
                <label for="perPage">Tampilkan:</label>
                <select id="perPage" class="order-mgmt-select" onchange="changePerPage(this.value)">
                    <option value="4" <?= $perPage == 4 ? 'selected' : '' ?>>4 per halaman</option>
                    <option value="8" <?= $perPage == 8 ? 'selected' : '' ?>>8 per halaman</option>
                    <option value="12" <?= $perPage == 12 ? 'selected' : '' ?>>12 per halaman</option>
                    <option value="20" <?= $perPage == 20 ? 'selected' : '' ?>>20 per halaman</option>
                </select>
            </div>
            <div class="order-mgmt-results-info">
                Menampilkan <?= count($orders) ?> dari <?= $totalOrders ?> pesanan
            </div>
        </div>

        <!-- Orders Table -->
        <?php if (empty($orders)): ?>
            <div class="order-mgmt-empty">
                <div class="empty-state-icon">
                    <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="20" y="30" width="80" height="70" rx="8" fill="#E8E8E8"/>
                        <rect x="30" y="40" width="60" height="8" rx="4" fill="#D0D0D0"/>
                        <rect x="30" y="55" width="45" height="6" rx="3" fill="#D0D0D0"/>
                        <rect x="30" y="68" width="50" height="6" rx="3" fill="#D0D0D0"/>
                        <path d="M45 25 L60 10 L75 25" stroke="#B0B0B0" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                    </svg>
                </div>
                <h3 class="empty-state-title">
                    <?php if ($search): ?>
                        Tidak ada pesanan ditemukan<br>dengan kata kunci "<?= htmlspecialchars($search) ?>"
                    <?php else: ?>
                        Belum ada pesanan<?php if ($status !== 'all'): ?><br>dengan status ini<?php endif; ?>
                    <?php endif; ?>
                </h3>
                <p class="empty-state-subtitle">
                    <?php if ($search): ?>
                        Coba kata kunci lain atau reset pencarian.
                    <?php else: ?>
                        Pesanan akan muncul di sini ketika ada pembeli yang melakukan pemesanan.
                    <?php endif; ?>
                </p>
                <?php if ($search): ?>
                    <a href="/ordermanagement?status=<?= htmlspecialchars($status) ?>&per_page=<?= $perPage ?>" 
                       class="btn btn-primary empty-state-btn">Reset Pencarian</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="order-mgmt-table-container">
                <table class="order-mgmt-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Tanggal</th>
                            <th>Buyer</th>
                            <th>Produk</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td class="order-mgmt-id">#<?= htmlspecialchars($order['order_id']) ?></td>
                                <td class="order-mgmt-date">
                                    <?= date('d M Y', strtotime($order['created_at'])) ?><br>
                                    <span class="order-mgmt-time"><?= date('H:i', strtotime($order['created_at'])) ?></span>
                                </td>
                                <td class="order-mgmt-buyer">
                                    <div class="buyer-info">
                                        <span class="buyer-name"><?= htmlspecialchars($order['buyer_name']) ?></span>
                                        <span class="buyer-email"><?= htmlspecialchars($order['buyer_email']) ?></span>
                                    </div>
                                </td>
                                <td class="order-mgmt-products">
                                    <div class="products-preview">
                                        <?php 
                                        $displayedItems = array_slice($order['items'], 0, 2);
                                        foreach ($displayedItems as $item): 
                                        ?>
                                            <div class="product-preview-item">
                                                <img src="<?= htmlspecialchars($item['main_image_path']) ?>" 
                                                     alt="<?= htmlspecialchars($item['product_name']) ?>">
                                                <span><?= htmlspecialchars($item['product_name']) ?> (x<?= $item['quantity'] ?>)</span>
                                            </div>
                                        <?php endforeach; ?>
                                        <?php if (count($order['items']) > 2): ?>
                                            <span class="more-products">+<?= count($order['items']) - 2 ?> produk lainnya</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="order-mgmt-total">
                                    Rp<?= number_format($order['total_price'], 0, ',', '.') ?>
                                </td>
                                <td class="order-mgmt-status">
                                    <span class="order-mgmt-status-badge order-mgmt-status-<?= $order['status'] ?>">
                                        <?php
                                        $statusLabels = [
                                            'waiting_approval' => 'Menunggu',
                                            'approved' => 'Disetujui',
                                            'on_delivery' => 'Dikirim',
                                            'received' => 'Diterima',
                                            'rejected' => 'Ditolak'
                                        ];
                                        echo $statusLabels[$order['status']] ?? $order['status'];
                                        ?>
                                    </span>
                                </td>
                                <td class="order-mgmt-actions">
                                    <button class="btn btn-sm btn-outline" onclick="showOrderDetail(<?= $order['order_id'] ?>)">
                                        Detail
                                    </button>
                                    <?php if ($order['status'] === 'waiting_approval'): ?>
                                        <button class="btn btn-sm btn-success" onclick="approveOrder(<?= $order['order_id'] ?>)">
                                            Approve
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="showRejectModal(<?= $order['order_id'] ?>)">
                                            Reject
                                        </button>
                                    <?php elseif ($order['status'] === 'approved'): ?>
                                        <button class="btn btn-sm btn-primary" onclick="showDeliveryModal(<?= $order['order_id'] ?>)">
                                            Kirim
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="order-mgmt-pagination">
                    <div class="pagination-info">
                        Halaman <?= $currentPage ?> dari <?= $totalPages ?>
                    </div>
                    <div class="pagination-controls">
                        <?php if ($currentPage > 1): ?>
                            <a href="?page=<?= $currentPage - 1 ?>&status=<?= htmlspecialchars($status) ?>&per_page=<?= $perPage ?><?= $search ? '&search=' . urlencode($search) : '' ?>" 
                               class="btn btn-outline btn-sm">
                                ← Sebelumnya
                            </a>
                        <?php endif; ?>

                        <?php
                        $startPage = max(1, $currentPage - 2);
                        $endPage = min($totalPages, $currentPage + 2);
                        
                        for ($i = $startPage; $i <= $endPage; $i++): 
                        ?>
                            <a href="?page=<?= $i ?>&status=<?= htmlspecialchars($status) ?>&per_page=<?= $perPage ?><?= $search ? '&search=' . urlencode($search) : '' ?>" 
                               class="btn <?= $i === $currentPage ? 'btn-primary' : 'btn-outline' ?> btn-sm">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <a href="?page=<?= $currentPage + 1 ?>&status=<?= htmlspecialchars($status) ?>&per_page=<?= $perPage ?><?= $search ? '&search=' . urlencode($search) : '' ?>" 
                               class="btn btn-outline btn-sm">
                                Selanjutnya →
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Order Detail Modal -->
<div id="orderDetailModal" class="modal-overlay" style="display: none;">
    <div class="modal-container order-detail-modal">
        <div class="modal-header">
            <h2>Detail Pesanan</h2>
            <button class="modal-close" onclick="closeOrderDetail()">&times;</button>
        </div>
        <div class="modal-body" id="orderDetailContent">
            <!-- Content will be loaded via AJAX -->
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="modal-overlay" style="display: none;">
    <div class="modal-container reject-modal">
        <div class="modal-header">
            <h2>Tolak Pesanan</h2>
            <button class="modal-close" onclick="closeRejectModal()">&times;</button>
        </div>
        <div class="modal-body">
            <p>Masukkan alasan penolakan pesanan:</p>
            <textarea 
                id="rejectReason" 
                class="reject-reason-input" 
                placeholder="Contoh: Stok habis, produk rusak, dll."
                rows="4"
            ></textarea>
            <div class="modal-actions">
                <button class="btn btn-outline" onclick="closeRejectModal()">Batal</button>
                <button class="btn btn-danger" onclick="confirmReject()">Tolak Pesanan</button>
            </div>
        </div>
    </div>
</div>

<!-- Delivery Modal -->
<div id="deliveryModal" class="modal-overlay" style="display: none;">
    <div class="modal-container delivery-modal">
        <div class="modal-header">
            <h2>Kirim Barang</h2>
            <button class="modal-close" onclick="closeDeliveryModal()">&times;</button>
        </div>
        <div class="modal-body">
            <p>Tentukan estimasi waktu pengiriman:</p>
            <label class="delivery-label">Pilih Tanggal & Waktu Estimasi Tiba:</label>
            <input 
                type="datetime-local" 
                id="deliveryTime" 
                class="delivery-time-input"
                min="<?= date('Y-m-d\TH:i') ?>"
            >
            <div class="modal-actions">
                <button class="btn btn-outline" onclick="closeDeliveryModal()">Batal</button>
                <button class="btn btn-primary" onclick="confirmDelivery()">Kirim Barang</button>
            </div>
        </div>
    </div>
</div>

<!-- Approve Confirmation Modal -->
<div id="approveModal" class="modal-overlay" style="display: none;">
    <div class="modal-container confirm-modal">
        <div class="modal-header">
            <h2>Konfirmasi Approve</h2>
            <button class="modal-close" onclick="closeApproveModal()">&times;</button>
        </div>
        <div class="modal-body">
            <p>Apakah Anda yakin ingin menyetujui pesanan ini?</p>
            <p class="confirm-note">Setelah disetujui, Anda perlu mengatur waktu pengiriman.</p>
            <div class="modal-actions">
                <button class="btn btn-outline" onclick="closeApproveModal()">Batal</button>
                <button class="btn btn-success" onclick="confirmApprove()">Ya, Setujui</button>
            </div>
        </div>
    </div>
</div>

<script>
let currentOrderId = null;
let searchDebounceTimer = null;

// debounce 500ms
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('.order-mgmt-search-input');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            clearTimeout(searchDebounceTimer);
            searchDebounceTimer = setTimeout(function() {
                const form = e.target.closest('form');
                form.submit();
            }, 500);
        });
    }
});

function changePerPage(value) {
    const urlParams = new URLSearchParams(window.location.search);
    urlParams.set('per_page', value);
    urlParams.set('page', '1'); // Reset to first page
    window.location.search = urlParams.toString();
}

function showOrderDetail(orderId) {
    const modal = document.getElementById('orderDetailModal');
    const content = document.getElementById('orderDetailContent');
    
    content.innerHTML = '<div class="loading">Memuat...</div>';
    modal.style.display = 'flex';

    const xhr = new XMLHttpRequest();
    xhr.open('GET', '/api/ordermanagement/detail?id=' + orderId, true);
    xhr.onload = function() {
        if (xhr.status === 200) {
            const response = JSON.parse(xhr.responseText);
            if (response.success) {
                renderOrderDetail(response.order);
            } else {
                content.innerHTML = '<div class="error">Gagal memuat detail pesanan</div>';
            }
        } else {
            content.innerHTML = '<div class="error">Terjadi kesalahan</div>';
        }
    };
    xhr.send();
}

function renderOrderDetail(order) {
    const content = document.getElementById('orderDetailContent');
    
    const statusLabels = {
        'waiting_approval': 'Menunggu Approval',
        'approved': 'Disetujui',
        'on_delivery': 'Sedang Dikirim',
        'received': 'Diterima',
        'rejected': 'Ditolak'
    };

    let html = `
        <div class="order-detail-section">
            <h3>Informasi Pesanan</h3>
            <div class="order-detail-info">
                <div class="order-detail-row">
                    <span class="label">Order ID:</span>
                    <span class="value">#${order.order_id}</span>
                </div>
                <div class="order-detail-row">
                    <span class="label">Tanggal Pemesanan:</span>
                    <span class="value">${new Date(order.created_at).toLocaleString('id-ID', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    })}</span>
                </div>
                ${order.confirmed_at ? `
                <div class="order-detail-row">
                    <span class="label">Tanggal Dikonfirmasi:</span>
                    <span class="value">${new Date(order.confirmed_at).toLocaleString('id-ID')}</span>
                </div>
                ` : ''}
                ${order.received_at ? `
                <div class="order-detail-row">
                    <span class="label">Tanggal Diterima:</span>
                    <span class="value">${new Date(order.received_at).toLocaleString('id-ID')}</span>
                </div>
                ` : ''}
                <div class="order-detail-row">
                    <span class="label">Status:</span>
                    <span class="value">
                        <span class="order-mgmt-status-badge order-mgmt-status-${order.status}">
                            ${statusLabels[order.status] || order.status}
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="order-detail-section">
            <h3>Informasi Buyer</h3>
            <div class="order-detail-info">
                <div class="order-detail-row">
                    <span class="label">Nama:</span>
                    <span class="value">${order.buyer_name}</span>
                </div>
            </div>
        </div>

        <div class="order-detail-section">
            <h3>Alamat Pengiriman</h3>
            <p class="order-detail-address">${order.shipping_address}</p>
        </div>

        ${order.delivery_time ? `
            <div class="order-detail-section">
                <h3>Estimasi Pengiriman</h3>
                <p>${new Date(order.delivery_time).toLocaleString('id-ID')}</p>
            </div>
        ` : ''}

        ${order.status === 'rejected' && order.reject_reason ? `
            <div class="order-detail-section">
                <div class="order-mgmt-reject">
                    <strong>Alasan Penolakan:</strong>
                    <p>${order.reject_reason}</p>
                </div>
            </div>
        ` : ''}

        <div class="order-detail-section">
            <h3>Produk</h3>
            <div class="order-detail-items">
    `;

    order.items.forEach(item => {
        html += `
            <div class="order-detail-item">
                <img src="${item.main_image_path}" alt="${item.product_name}">
                <div class="order-detail-item-info">
                    <span class="name">${item.product_name}</span>
                    <span class="qty">x${item.quantity}</span>
                </div>
                <div class="order-detail-item-price">
                    <span class="unit">Rp${item.price_at_order.toLocaleString('id-ID')}</span>
                    <span class="subtotal">Rp${item.subtotal.toLocaleString('id-ID')}</span>
                </div>
            </div>
        `;
    });

    html += `
            </div>
        </div>

        <div class="order-detail-section order-detail-summary">
            <div class="order-detail-row">
                <span class="label">Total Pesanan:</span>
                <span class="value total">Rp${order.total_price.toLocaleString('id-ID')}</span>
            </div>
        </div>
    `;

    content.innerHTML = html;
}

function closeOrderDetail() {
    document.getElementById('orderDetailModal').style.display = 'none';
}

function approveOrder(orderId) {
    currentOrderId = orderId;
    document.getElementById('approveModal').style.display = 'flex';
}

function closeApproveModal() {
    currentOrderId = null;
    document.getElementById('approveModal').style.display = 'none';
}

function confirmApprove() {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/api/ordermanagement/approve', true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.onload = function() {
        if (xhr.status === 200) {
            const response = JSON.parse(xhr.responseText);
            if (response.success && response.redirect) {
                window.location.href = response.redirect;
            } else {
                alert('Gagal menyetujui pesanan: ' + (response.message || 'Unknown error'));
            }
        } else {
            alert('Terjadi kesalahan saat menghubungi server');
        }
        closeApproveModal();
    };
    xhr.send(JSON.stringify({ order_id: currentOrderId }));
}

function showRejectModal(orderId) {
    currentOrderId = orderId;
    document.getElementById('rejectReason').value = '';
    document.getElementById('rejectModal').style.display = 'flex';
}

function closeRejectModal() {
    currentOrderId = null;
    document.getElementById('rejectModal').style.display = 'none';
}

function confirmReject() {
    const reason = document.getElementById('rejectReason').value.trim();
    if (!reason) {
        alert('Alasan penolakan harus diisi!');
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/api/ordermanagement/reject', true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.onload = function() {
        if (xhr.status === 200) {
            const response = JSON.parse(xhr.responseText);
            if (response.success && response.redirect) {
                window.location.href = response.redirect;
            } else {
                alert('Gagal menolak pesanan: ' + (response.message || 'Unknown error'));
            }
        } else {
            alert('Terjadi kesalahan saat menghubungi server');
        }
        closeRejectModal();
    };
    xhr.send(JSON.stringify({ 
        order_id: currentOrderId, 
        reject_reason: reason 
    }));
}

function showDeliveryModal(orderId) {
    currentOrderId = orderId;
    document.getElementById('deliveryTime').value = '';
    document.getElementById('deliveryModal').style.display = 'flex';
}

function closeDeliveryModal() {
    currentOrderId = null;
    document.getElementById('deliveryModal').style.display = 'none';
}

function confirmDelivery() {
    const deliveryTime = document.getElementById('deliveryTime').value;
    if (!deliveryTime) {
        alert('Estimasi waktu pengiriman harus diisi!');
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/api/ordermanagement/setdelivery', true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.onload = function() {
        if (xhr.status === 200) {
            const response = JSON.parse(xhr.responseText);
            if (response.success && response.redirect) {
                window.location.href = response.redirect;
            } else {
                alert('Gagal mengirim barang: ' + (response.message || 'Unknown error'));
            }
        } else {
            alert('Terjadi kesalahan saat menghubungi server');
        }
        closeDeliveryModal();
    };
    xhr.send(JSON.stringify({ 
        order_id: currentOrderId, 
        delivery_time: deliveryTime 
    }));
}

// Close modals when clicking outside
document.getElementById('orderDetailModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeOrderDetail();
    }
});

document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRejectModal();
    }
});

document.getElementById('deliveryModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeliveryModal();
    }
});

document.getElementById('approveModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeApproveModal();
    }
});
</script>

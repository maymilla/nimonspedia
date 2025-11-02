<?php
    requireBuyer();
?>
<div class="order-history-page">
    <div class="order-history-container">
        <h1 class="order-history-title">Riwayat Pesanan</h1>

        <?php if (isset($_GET['success'])): ?>
            <div class="order-history-notification">
                <?= htmlspecialchars($_GET['success']) ?>
            </div>
        <?php endif; ?>

            <!-- Filter Tabs -->
            <div class="order-history-filters">
                <a href="/orderhistory?status=all" 
                   class="order-history-filter <?= $status === 'all' ? 'active' : '' ?>">
                    Semua (<?= $statusCounts['all'] ?>)
                </a>
                <a href="/orderhistory?status=waiting_approval" 
                   class="order-history-filter <?= $status === 'waiting_approval' ? 'active' : '' ?>">
                    Menunggu Approval (<?= $statusCounts['waiting_approval'] ?>)
                </a>
                <a href="/orderhistory?status=approved" 
                   class="order-history-filter <?= $status === 'approved' ? 'active' : '' ?>">
                    Disetujui (<?= $statusCounts['approved'] ?>)
                </a>
                <a href="/orderhistory?status=on_delivery" 
                   class="order-history-filter <?= $status === 'on_delivery' ? 'active' : '' ?>">
                    Sedang Dikirim (<?= $statusCounts['on_delivery'] ?>)
                </a>
                <a href="/orderhistory?status=received" 
                   class="order-history-filter <?= $status === 'received' ? 'active' : '' ?>">
                    Diterima (<?= $statusCounts['received'] ?>)
                </a>
                <a href="/orderhistory?status=rejected" 
                   class="order-history-filter <?= $status === 'rejected' ? 'active' : '' ?>">
                    Ditolak (<?= $statusCounts['rejected'] ?>)
                </a>
            </div>

            <!-- Orders List -->
            <?php if (empty($orders)): ?>
                <div class="order-history-empty">
                    <div class="empty-state-icon">
                        <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="20" y="30" width="80" height="70" rx="8" fill="#E8E8E8"/>
                            <rect x="30" y="40" width="60" height="8" rx="4" fill="#D0D0D0"/>
                            <rect x="30" y="55" width="45" height="6" rx="3" fill="#D0D0D0"/>
                            <rect x="30" y="68" width="50" height="6" rx="3" fill="#D0D0D0"/>
                            <path d="M45 25 L60 10 L75 25" stroke="#B0B0B0" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                        </svg>
                    </div>
                    <h3 class="empty-state-title">Oops, nggak ada transaksi<br>yang sesuai filter</h3>
                    <p class="empty-state-subtitle">Coba reset atau ubah filter kamu, ya.</p>
                    <a href="/orderhistory?status=all" class="btn btn-primary empty-state-btn">Reset Filter</a>
                </div>
            <?php else: ?>
                <div class="order-history-list">
                    <?php foreach ($orders as $order): ?>
                        <div class="order-history-card">
                            <!-- Order Header -->
                            <div class="order-history-header">
                                <div class="order-history-store">
                                    <?php if ($order['store_logo_url']): ?>
                                        <img src="<?= htmlspecialchars($order['store_logo_url']) ?>" 
                                             alt="<?= htmlspecialchars($order['store_name']) ?>"
                                             class="order-history-store-logo">
                                    <?php endif; ?>
                                    <a href="/store/<?= htmlspecialchars($order['store_id']) ?>" class="order-history-store-name">
                                        <?= htmlspecialchars($order['store_name']) ?>
                                    </a>
                                </div>
                                <span class="order-history-status-badge order-history-status-<?= $order['status'] ?>">
                                    <?php
                                    $statusLabels = [
                                        'waiting_approval' => 'Menunggu Approval',
                                        'approved' => 'Disetujui',
                                        'on_delivery' => 'Sedang Dikirim',
                                        'received' => 'Diterima',
                                        'rejected' => 'Ditolak'
                                    ];
                                    echo $statusLabels[$order['status']] ?? $order['status'];
                                    ?>
                                </span>
                            </div>

                            <!-- Order Info -->
                            <div class="order-history-info">
                                <div class="order-history-meta">
                                    <span class="order-history-id">Order #<?= htmlspecialchars($order['order_id']) ?></span>
                                    <span class="order-history-date">
                                        <?= date('d M Y, H:i', strtotime($order['created_at'])) ?>
                                    </span>
                                </div>
                            </div>

                            <!-- Order Items -->
                            <div class="order-history-items">
                                <?php 
                                $items = $order['items'] ?? [];
                                if (empty($items)): ?>
                                    <div class="order-history-item">
                                        <span style="color: var(--text-secondary); font-style: italic;">Tidak ada produk di pesanan ini</span>
                                    </div>
                                <?php else:
                                $displayedItems = array_slice($items, 0, 3);
                                foreach ($displayedItems as $item): 
                                ?>
                                    <div class="order-history-item">
                                        <img src="<?= htmlspecialchars($item['image_url'] ?? '/public/assets/images/tes.jpg') ?>" 
                                             alt="<?= htmlspecialchars($item['product_name']) ?>"
                                             class="order-history-item-image">
                                        <div class="order-history-item-info">
                                            <span class="order-history-item-name"><?= htmlspecialchars($item['product_name']) ?></span>
                                            <span class="order-history-item-qty">x<?= $item['quantity'] ?></span>
                                        </div>
                                        <span class="order-history-item-price">
                                            Rp<?= number_format($item['subtotal'], 0, ',', '.') ?>
                                        </span>
                                    </div>
                                <?php endforeach; 
                                if (count($items) > 3): ?>
                                    <div class="order-history-more-items">
                                        +<?= count($items) - 3 ?> produk lainnya
                                    </div>
                                <?php endif;
                                endif; // end if empty items ?>
                            </div>

                            <!-- Order Footer -->
                            <div class="order-history-footer">
                                <div class="order-history-total">
                                    <span class="order-history-total-label">Total Belanja:</span>
                                    <span class="order-history-total-amount">
                                        Rp<?= number_format($order['total_price'], 0, ',', '.') ?>
                                    </span>
                                </div>
                                <div class="order-history-actions">
                                    <?php if ($order['needs_confirmation']): ?>
                                        <button class="btn btn-primary btn-sm" 
                                                onclick="confirmDelivery(<?= $order['order_id'] ?>)">
                                            Konfirmasi Terima
                                        </button>
                                    <?php endif; ?>
                                    <button class="btn btn-outline btn-sm" 
                                            onclick="showOrderDetail(<?= $order['order_id'] ?>)">
                                        Lihat Detail
                                    </button>
                                </div>
                            </div>

                            <!-- Delivery Warning -->
                            <?php if ($order['needs_confirmation']): ?>
                                <div class="order-history-warning">
                                    <i class="icon-warning"></i> Pesanan sudah melewati estimasi pengiriman. Mohon konfirmasi penerimaan.
                                </div>
                            <?php endif; ?>

                            <!-- Rejection Info -->
                            <?php if ($order['status'] === 'rejected' && $order['reject_reason']): ?>
                                <div class="order-history-reject">
                                    <strong>Alasan Penolakan:</strong>
                                    <p><?= htmlspecialchars($order['reject_reason']) ?></p>
                                    <p class="order-history-refund">
                                        <i class="icon-refund"></i> Refund: Rp<?= number_format($order['total_price'], 0, ',', '.') ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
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
            <!-- Content will be loaded via JavaScript -->
        </div>
    </div>
</div>

<script>
function showOrderDetail(orderId) {
    const modal = document.getElementById('orderDetailModal');
    const content = document.getElementById('orderDetailContent');
    
    content.innerHTML = '<div class="loading">Memuat...</div>';
    modal.style.display = 'flex';

    const xhr = new XMLHttpRequest();
    xhr.open('GET', '/api/orderhistory/detail?id=' + orderId, true);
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
                    <span class="value">${new Date(order.confirmed_at).toLocaleString('id-ID', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    })}</span>
                </div>
                ` : ''}
                ${order.received_at ? `
                <div class="order-detail-row">
                    <span class="label">Tanggal Diterima:</span>
                    <span class="value">${new Date(order.received_at).toLocaleString('id-ID', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    })}</span>
                </div>
                ` : ''}
                <div class="order-detail-row">
                    <span class="label">Status:</span>
                    <span class="value">
                        <span class="order-history-status-badge order-history-status-${order.status}">
                            ${statusLabels[order.status] || order.status}
                        </span>
                    </span>
                </div>
                <div class="order-detail-row">
                    <span class="label">Toko:</span>
                    <span class="value">${order.store_name}</span>
                </div>
            </div>
        </div>

        <div class="order-detail-section">
            <h3>Alamat Pengiriman</h3>
            <p class="order-detail-address">${order.shipping_address}</p>
        </div>

        ${order.status === 'on_delivery' && order.delivery_time ? `
            <div class="order-detail-section">
                <h3>Estimasi Pengiriman</h3>
                <p>${new Date(order.delivery_time).toLocaleString('id-ID')}</p>
                ${order.needs_confirmation ? `
                    <div class="order-history-warning">
                        <i class="icon-warning"></i> Pesanan sudah melewati estimasi pengiriman
                    </div>
                ` : ''}
            </div>
        ` : ''}

        ${order.status === 'rejected' && order.reject_reason ? `
            <div class="order-detail-section">
                <div class="order-history-reject">
                    <strong>Alasan Penolakan:</strong>
                    <p>${order.reject_reason}</p>
                    <p class="order-history-refund">
                        <i class="icon-refund"></i> Refund: Rp${order.total_price.toLocaleString('id-ID')}
                    </p>
                </div>
            </div>
        ` : ''}

        <div class="order-detail-section">
            <h3>Produk</h3>
            <div class="order-detail-items">
    `;

    order.items.forEach(item => {
        const imageUrl = item.image_url || '/public/assets/images/tes.jpg';
        html += `
            <div class="order-detail-item">
                <img src="${imageUrl}" alt="${item.product_name}">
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
                <span class="label">Total Belanja:</span>
                <span class="value total">Rp${order.total_price.toLocaleString('id-ID')}</span>
            </div>
        </div>
    `;

    if (order.needs_confirmation) {
        html += `
            <div class="order-detail-actions">
                <button class="btn btn-primary" onclick="confirmDeliveryFromDetail(${order.order_id})">
                    Konfirmasi Terima
                </button>
            </div>
        `;
    }

    content.innerHTML = html;
}

function closeOrderDetail() {
    document.getElementById('orderDetailModal').style.display = 'none';
}

function confirmDelivery(orderId) {
    if (!confirm('Apakah Anda yakin sudah menerima pesanan ini?')) {
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/api/orderhistory/confirm', true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.onload = function() {
        if (xhr.status === 200) {
            const response = JSON.parse(xhr.responseText);
            if (response.success) {
                alert('Pesanan berhasil dikonfirmasi!');
                location.reload();
            } else {
                alert('Gagal mengonfirmasi pesanan: ' + response.message);
            }
        } else {
            alert('Terjadi kesalahan');
        }
    };
    xhr.send(JSON.stringify({ order_id: orderId }));
}

function confirmDeliveryFromDetail(orderId) {
    confirmDelivery(orderId);
}

// Close modal when clicking outside
document.getElementById('orderDetailModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeOrderDetail();
    }
});
</script>

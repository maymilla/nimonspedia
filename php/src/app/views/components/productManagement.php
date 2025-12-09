<?php
    requireSeller();
?>
<div class="pm-container">
    <div class="pm-container-title">
        Product Management
    </div>
    <div class="pm-container-2">
        <div class="pm-content-header">
            <form action="" method="GET" class="pm-search-bar">
                <button type="submit" class="pm-button-search-product">
                    <img class="pm-img-search-product" src="/public/assets/images/icons/search-icon.png" alt="Search"/>
                </button>
                <input type="text" class="pm-search-input" placeholder="Search products..." value="<?= htmlspecialchars($keyword) ?>"/>
            </form>
            <span class="pm-label-sort"> Sort By </span>
            <button class="pm-button-sort" id="pm-button-sort" onclick="toggleDropdownSort()"><?= $sortby ?></button>
            <div class="pm-dropdown-sort" id="pm-dropdown-sort">
                <div class="pm-dropdown-sort-item">Default</div>
                <div class="pm-dropdown-sort-item">Nama A-Z</div>
                <div class="pm-dropdown-sort-item">Nama Z-A</div>
                <div class="pm-dropdown-sort-item">Harga Termurah</div>
                <div class="pm-dropdown-sort-item">Harga Termahal</div>
                <div class="pm-dropdown-sort-item">Stok Terendah</div>
                <div class="pm-dropdown-sort-item">Stok Tertinggi</div>
            </div>
            <span class="pm-label-filter"> Filter By </span>
            <button class="pm-button-filter" id="pm-button-filter" onclick="toggleDropdownFilter()"><?= $filterby ?></button>
            <div class="pm-dropdown-filter" id="pm-dropdown-filter">
                <div class="pm-dropdown-filter-item">Default</div>
                <div class="pm-dropdown-filter-item">Electronics</div>
                <div class="pm-dropdown-filter-item">Fashion</div>
                <div class="pm-dropdown-filter-item">Home & Garden</div>
                <div class="pm-dropdown-filter-item">Sports & Outdoors</div>
                <div class="pm-dropdown-filter-item">Books</div>
                <div class="pm-dropdown-filter-item">Toys & Games</div>
                <div class="pm-dropdown-filter-item">Health & Beauty</div>
                <div class="pm-dropdown-filter-item">Food & Beverages</div>
                <div class="pm-dropdown-filter-item">Automotive</div>
                <div class="pm-dropdown-filter-item">Art & Crafts</div>
            </div>
            <a href="/seller/products/create" class="pm-button-add-product">Add Product</a>
        </div>
        <div class="pm-table-wrapper">
            <table class="pm-content-table" id="pm-table">
                <thead>
                    <tr>
                        <th>Thumbnail</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="pm-table-body">
                    <?php
                    // Loop data ke tabel
                    foreach ($products as $item) {
                        $priceFormatted = "Rp" . number_format($item['price'], 0, ',', '.');
                        $productId = $item['product_id'];
                        switch ($item['stock']) {
                            case ($item['stock'] > 10):
                                $status = "<span class='pm-status-in-stock'>Tersedia</span>";
                                break;
                            case ($item['stock'] > 0):
                                $status = "<span class='pm-status-low-stock'>Stok Menipis</span>";
                                break;
                            default:
                                $status = "<span class='pm-status-out-of-stock'>Stok Habis</span>";
                                break;
                        }
                        echo "<tr>";
                        echo "<td><img src='/public/assets/images/products/{$item['main_image_path']}' alt='thumb' width='60' height='60'></td>";
                        echo "<td>{$item['product_name']}</td>";
                        echo "<td>{$item['category_name']}</td>";
                        echo "<td>{$priceFormatted}</td>";
                        echo "<td>{$item['stock']}</td>";
                        echo "<td>{$status}</td>";
                        echo "<td class='pm-actions'>
                            <form action='/seller/products/{$productId}/edit' method='GET' class='pm-button-edit'>
                                <button type='submit' class='pm-action-btn pm-action-edit'>Ubah</button>
                            </form>
                            <button type='button' class='pm-action-btn pm-action-auction' onclick='openAuctionModal({$productId}, &quot;{$item['product_name']}&quot;, {$item['price']})'>Lelang</button>
                            <form action='/productmanagement/delete' method='POST' class='pm-button-delete pm-delete-form'>
                                <input type='hidden' name='product_id' value='{$productId}'/>
                                <button type='button' class='pm-action-btn pm-action-delete pm-delete-trigger'>Hapus</button>
                            </form>
                            </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <div class="pm-pagination">
            <!-- kosongan, diisi pake JS -->
        </div>
    </div>
</div>

<!-- Auction List Section -->
<div class="pm-container" style="margin-top: 40px;">
    <div class="pm-container-title">
        Daftar Barang Lelang
    </div>
    <div class="pm-container-2">
        <div class="pm-content-header">
            <form action="" method="GET" class="pm-search-bar">
                <button type="submit" class="pm-button-search-product">
                    <img class="pm-img-search-product" src="/public/assets/images/icons/search-icon.png" alt="Search"/>
                </button>
                <input type="text" name="auction_keyword" class="pm-search-input al-search-input" placeholder="Cari nama produk lelang..." value="<?= htmlspecialchars($auctionKeyword) ?>"/>
                <input type="hidden" name="keyword" value="<?= htmlspecialchars($keyword) ?>"/>
                <input type="hidden" name="sortby" value="<?= htmlspecialchars($sortby) ?>"/>
                <input type="hidden" name="filterby" value="<?= htmlspecialchars($filterby) ?>"/>
                <input type="hidden" name="page" value="<?= htmlspecialchars($page) ?>"/>
            </form>
            <span class="pm-label-sort"> Sort By </span>
            <button class="pm-button-sort" id="al-button-sort" onclick="toggleAuctionDropdownSort()"><?= $auctionSortBy ?></button>
            <div class="pm-dropdown-sort" id="al-dropdown-sort">
                <div class="al-dropdown-sort-item">Start Time Terbaru</div>
                <div class="al-dropdown-sort-item">Start Time Terlama</div>
                <div class="al-dropdown-sort-item">Starting Price Terendah</div>
                <div class="al-dropdown-sort-item">Starting Price Tertinggi</div>
                <div class="al-dropdown-sort-item">Current Price Terendah</div>
                <div class="al-dropdown-sort-item">Current Price Tertinggi</div>
            </div>
            <span class="pm-label-filter"> Filter By </span>
            <button class="pm-button-filter" id="al-button-filter" onclick="toggleAuctionDropdownFilter()"><?= $auctionFilterBy ?></button>
            <div class="pm-dropdown-filter" id="al-dropdown-filter">
                <div class="al-dropdown-filter-item">All</div>
                <div class="al-dropdown-filter-item">Scheduled</div>
                <div class="al-dropdown-filter-item">Active</div>
                <div class="al-dropdown-filter-item">Ended</div>
                <div class="al-dropdown-filter-item">Cancelled</div>
            </div>
        </div>
        <div class="pm-table-wrapper">
            <table class="pm-content-table" id="al-table">
                <thead>
                    <tr>
                        <th>Thumbnail</th>
                        <th>Nama Barang</th>
                        <th>Starting Price</th>
                        <th>Current Price</th>
                        <th>Start Time</th>
                        <th>Status</th>
                        <th>Winner</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (empty($auctions)) {
                        echo "<tr><td colspan='7' style='text-align:center; padding: 40px;'>Belum ada lelang</td></tr>";
                    }
                    foreach ($auctions as $auction) {
                        $startingPriceFormatted = "Rp " . number_format($auction['starting_price'], 0, ',', '.');
                        $currentPriceFormatted = "Rp " . number_format($auction['current_price'], 0, ',', '.');
                        $startTimeFormatted = date('d M Y H:i', strtotime($auction['start_time']));
                        $winnerName = $auction['winner_name'] ?? '-';
                        
                        // Status badge styling
                        $statusBadgeClass = '';
                        $statusLabel = ucfirst($auction['status']);
                        switch ($auction['status']) {
                            case 'scheduled':
                                $statusBadgeClass = 'al-status-scheduled';
                                $statusLabel = 'Dijadwalkan';
                                break;
                            case 'active':
                                $statusBadgeClass = 'al-status-active';
                                $statusLabel = 'Aktif';
                                break;
                            case 'ended':
                                $statusBadgeClass = 'al-status-ended';
                                $statusLabel = 'Selesai';
                                break;
                            case 'cancelled':
                                $statusBadgeClass = 'al-status-cancelled';
                                $statusLabel = 'Dibatalkan';
                                break;
                        }
                        
                        echo "<tr>";
                        echo "<td><img src='/public/assets/images/products/{$auction['main_image_path']}' alt='thumb' width='60' height='60'></td>";
                        echo "<td>{$auction['product_name']}</td>";
                        echo "<td>{$startingPriceFormatted}</td>";
                        echo "<td>{$currentPriceFormatted}</td>";
                        echo "<td>{$startTimeFormatted}</td>";
                        echo "<td><span class='{$statusBadgeClass}'>{$statusLabel}</span></td>";
                        echo "<td>{$winnerName}</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <div class="al-pagination">
            <!-- kosongan, diisi pake JS -->
        </div>
    </div>
</div>

<!-- Modal Delete -->
 <div class="pm-modal-bg" id="pm-modal-bg"> 
<div id="pm-confirmModal" class="pm-modal-content">
<h3>Konfirmasi Hapus</h3>
<p>Apakah kamu yakin ingin menghapus produk ini?</p>
<div class="modal-actions">
    <button id="pm-cancelBtn" >Batal</button>
    <button id="pm-confirmBtn" >Hapus</button>
</div>
</div>
</div>

<!-- Modal Auction -->
<div class="pm-auction-modal-bg" id="pm-auction-modal-bg">
    <div class="pm-auction-modal-content">
        <div class="pm-auction-modal-header">
            <h3>Buat Lelang Produk</h3>
            <div class="pm-auction-product-info">
                <p class="pm-auction-product-name" id="pm-auction-product-name">Nama Produk</p>
                <p class="pm-auction-product-price" id="pm-auction-product-price">Rp 0</p>
            </div>
        </div>
        <form id="pm-auction-form" action="/productmanagement/auction/create" method="POST">
            <input type="hidden" id="pm-auction-product-id" name="product_id" value=""/>
            
            <div class="pm-auction-form-group">
                <label for="pm-start-time">Jam Mulai Lelang</label>
                <input type="datetime-local" id="pm-start-time" name="start_time" required>
            </div>

            <div class="pm-auction-form-group">
                <label for="pm-quantity">Kuantitas</label>
                <input type="number" id="pm-quantity" name="quantity" min="1" required>
            </div>

            <div class="pm-auction-form-group">
                <label for="pm-min-increment">Minimum Increment (Rp)</label>
                <input type="number" id="pm-min-increment" name="min_increment" min="1" required>
            </div>

            <div class="pm-auction-form-group">
                <label for="pm-starting-price">Harga Awal (Rp)</label>
                <input type="number" id="pm-starting-price" name="starting_price" min="1" required>
            </div>

            <div class="pm-auction-modal-actions">
                <button type="button" onclick="closeAuctionModal()">Batal</button>
                <button type="submit">Buat Lelang</button>
            </div>
        </form>
    </div>
</div>
<script>

    const productCount = <?php echo ($productCount); ?>;
    const currentPage = <?php echo ($page); ?>;
    let sortBy = "<?php echo ($sortby); ?>";
    let filterBy = "<?php echo ($filterby); ?>";
    let keyword = "<?php echo htmlspecialchars($keyword); ?>";
    const limit = 5;
    const totalPages = Math.ceil(productCount / limit);

    // Preserve auction state
    const currentAuctionPageParam = <?php echo ($auctionPage); ?>;
    const auctionSortByParam = "<?php echo htmlspecialchars($auctionSortBy); ?>";
    const auctionFilterByParam = "<?php echo htmlspecialchars($auctionFilterBy); ?>";
    const auctionKeywordParam = "<?php echo htmlspecialchars($auctionKeyword); ?>";

    // pagination 
    const paginationContainer = document.querySelector('.pm-pagination');
    const prevPage = currentPage - 1;
    const nextPage = currentPage + 1;
    const prevPrevPage = currentPage - 2;
    const nextNextPage = currentPage + 2;

    console.log("Total Pages:", totalPages);

    // to the prev
    const previousButton = document.createElement('a');
    previousButton.classList.add('pm-pagination-button-nav');
    previousButton.textContent = '<<<';
    previousButton.href = `?page=${Math.max(prevPage, 1)}&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}&keyword=${encodeURIComponent(keyword)}&auction_page=${currentAuctionPageParam}&auction_sortby=${encodeURIComponent(auctionSortByParam)}&auction_filterby=${encodeURIComponent(auctionFilterByParam)}&auction_keyword=${encodeURIComponent(auctionKeywordParam)}`;
    paginationContainer.appendChild(previousButton);

    // first
    if (currentPage !== 1) {
        const firstPageButton = document.createElement('a');
        firstPageButton.classList.add('pm-pagination-button');
        firstPageButton.textContent = '1';
        firstPageButton.href = `?page=1&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}&keyword=${encodeURIComponent(keyword)}&auction_page=${currentAuctionPageParam}&auction_sortby=${encodeURIComponent(auctionSortByParam)}&auction_filterby=${encodeURIComponent(auctionFilterByParam)}&auction_keyword=${encodeURIComponent(auctionKeywordParam)}`;
        paginationContainer.appendChild(firstPageButton);
    }    

    // prev prev
    if (prevPrevPage === 2) {
        const prevPrevPageButton = document.createElement('a');
        prevPrevPageButton.classList.add('pm-pagination-button');
        prevPrevPageButton.textContent = prevPrevPage;
        prevPrevPageButton.href = `?page=${prevPrevPage}&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}&keyword=${encodeURIComponent(keyword)}&auction_page=${currentAuctionPageParam}&auction_sortby=${encodeURIComponent(auctionSortByParam)}&auction_filterby=${encodeURIComponent(auctionFilterByParam)}&auction_keyword=${encodeURIComponent(auctionKeywordParam)}`;
        paginationContainer.appendChild(prevPrevPageButton);
    } else if (prevPrevPage > 2) {
        const dotsBefore = document.createElement('span');
        dotsBefore.classList.add('pm-pagination-dots');
        dotsBefore.textContent = '...';
        paginationContainer.appendChild(dotsBefore);
    }

    // prev
    if (prevPage - 1 >= 1) {
        const prevPageButton = document.createElement('a');
        prevPageButton.classList.add('pm-pagination-button');
        prevPageButton.textContent = prevPage;
        prevPageButton.href = `?page=${prevPage}&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}&keyword=${encodeURIComponent(keyword)}&auction_page=${currentAuctionPageParam}&auction_sortby=${encodeURIComponent(auctionSortByParam)}&auction_filterby=${encodeURIComponent(auctionFilterByParam)}&auction_keyword=${encodeURIComponent(auctionKeywordParam)}`;
        paginationContainer.appendChild(prevPageButton);
    }

    // current
    const currentPageButton = document.createElement('a');
    currentPageButton.classList.add('pm-pagination-button', 'active');
    currentPageButton.textContent = currentPage;
    paginationContainer.appendChild(currentPageButton);



    // next
    if (nextPage + 1 <= totalPages) {
        const nextPageButton = document.createElement('a');
        nextPageButton.classList.add('pm-pagination-button');
        nextPageButton.textContent = nextPage;
        nextPageButton.href = `?page=${nextPage}&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}&keyword=${encodeURIComponent(keyword)}&auction_page=${currentAuctionPageParam}&auction_sortby=${encodeURIComponent(auctionSortByParam)}&auction_filterby=${encodeURIComponent(auctionFilterByParam)}&auction_keyword=${encodeURIComponent(auctionKeywordParam)}`;
        paginationContainer.appendChild(nextPageButton);
    }


    // next next
    if (nextNextPage === totalPages - 1) {
        const nextNextPageButton = document.createElement('a');
        nextNextPageButton.classList.add('pm-pagination-button');
        nextNextPageButton.textContent = nextNextPage;
        nextNextPageButton.href = `?page=${nextNextPage}&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}&keyword=${encodeURIComponent(keyword)}&auction_page=${currentAuctionPageParam}&auction_sortby=${encodeURIComponent(auctionSortByParam)}&auction_filterby=${encodeURIComponent(auctionFilterByParam)}&auction_keyword=${encodeURIComponent(auctionKeywordParam)}`;
        paginationContainer.appendChild(nextNextPageButton);
    } else if (nextNextPage < totalPages - 1) {
        const dotsAfter = document.createElement('span');
        dotsAfter.classList.add('pm-pagination-dots');
        dotsAfter.textContent = '...';
        paginationContainer.appendChild(dotsAfter);
    }
    
    // last 
    if (currentPage !== totalPages) {
        const lastPageButton = document.createElement('a');
        lastPageButton.classList.add('pm-pagination-button');
        lastPageButton.textContent = totalPages;
        lastPageButton.href = `?page=${totalPages}&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}&keyword=${encodeURIComponent(keyword)}&auction_page=${currentAuctionPageParam}&auction_sortby=${encodeURIComponent(auctionSortByParam)}&auction_filterby=${encodeURIComponent(auctionFilterByParam)}&auction_keyword=${encodeURIComponent(auctionKeywordParam)}`;
        paginationContainer.appendChild(lastPageButton);
    }    

    // to the next 
    const nextButton = document.createElement('a');
    nextButton.classList.add('pm-pagination-button-nav');
    nextButton.textContent = '>>>';
    nextButton.href = `?page=${Math.min(nextPage, totalPages)}&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}&keyword=${encodeURIComponent(keyword)}&auction_page=${currentAuctionPageParam}&auction_sortby=${encodeURIComponent(auctionSortByParam)}&auction_filterby=${encodeURIComponent(auctionFilterByParam)}&auction_keyword=${encodeURIComponent(auctionKeywordParam)}`;
    paginationContainer.appendChild(nextButton);

    // dropdown sort dan filter
    const dropdownSort = document.getElementById('pm-dropdown-sort'); 
    const buttonSort = document.getElementById('pm-button-sort');
    const dropdownFilter = document.getElementById('pm-dropdown-filter'); 
    const buttonFilter = document.getElementById('pm-button-filter');

    function toggleDropdownSort() {
        dropdownSort.classList.toggle('active');
        // console.log("Toggled");
    }

    function closeDropdownSort() {
        dropdownSort.classList.remove('active');
    }
    
    function toggleDropdownFilter() {
        dropdownFilter.classList.toggle('active');
        // console.log("Toggled");
    }

    function closeDropdownFilter() {
        dropdownFilter.classList.remove('active');
    }

    document.addEventListener('click', function(event) {

        
        if (event.target !== buttonSort) {
            closeDropdownSort();
        }

        if (event.target !== buttonFilter) {
            closeDropdownFilter();
        }

        if (event.target.classList.contains('pm-dropdown-sort-item')) {
            buttonSort.textContent = event.target.textContent;
            sortBy = event.target.textContent;
            closeDropdownSort();
            loadPage(1);
        }

        if (event.target.classList.contains('pm-dropdown-filter-item')) {
            buttonFilter.textContent = event.target.textContent;
            filterBy = event.target.textContent;
            closeDropdownFilter();
            loadPage(1);
        }

        console.log("Sort By:", sortBy);
        console.log("Filter By:", filterBy);
    })

    // live search ajax 
    const searchInput = document.querySelector('.pm-search-input');
    const tableBody = document.querySelector('#pm-table tbody');

    let debounceTimer;
    searchInput.addEventListener('keyup', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            keyword = searchInput.value;
            const url = `/productmanagement/search?page=1&keyword=${encodeURIComponent(keyword)}&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}`;

            // AJAX request instead of page reload
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update table body
                        tableBody.innerHTML = data.html;
                        
                        // Re-attach delete button event listeners
                        reattachDeleteListeners();
                        
                        // Update pagination
                        updatePagination(data.total, data.currentPage);
                    }
                })
                .catch(error => {
                    console.error('Search error:', error);
                });
        }, 500);
    });

    function reattachDeleteListeners() {
        const deleteButtons = document.querySelectorAll('.pm-delete-trigger');
        deleteButtons.forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                activeDeleteForm = btn.closest('form');
                pmConfirmModal.style.display = 'flex';
            });
        });
    }

    function updatePagination(total, currentPageNum) {
        const totalPagesNew = Math.ceil(total / limit);
        const paginationContainer = document.querySelector('.pm-pagination');
        paginationContainer.innerHTML = '';

        const prevPage = currentPageNum - 1;
        const nextPage = currentPageNum + 1;
        const prevPrevPage = currentPageNum - 2;
        const nextNextPage = currentPageNum + 2;

        // Previous button
        const previousButton = document.createElement('a');
        previousButton.classList.add('pm-pagination-button-nav');
        previousButton.textContent = '<<<';
        previousButton.href = '#';
        previousButton.onclick = (e) => {
            e.preventDefault();
            loadPage(Math.max(prevPage, 1));
        };
        paginationContainer.appendChild(previousButton);

        // First page
        if (currentPageNum !== 1) {
            const firstPageButton = document.createElement('a');
            firstPageButton.classList.add('pm-pagination-button');
            firstPageButton.textContent = '1';
            firstPageButton.href = '#';
            firstPageButton.onclick = (e) => {
                e.preventDefault();
                loadPage(1);
            };
            paginationContainer.appendChild(firstPageButton);
        }

        // Prev prev page or dots
        if (prevPrevPage === 2) {
            const prevPrevPageButton = document.createElement('a');
            prevPrevPageButton.classList.add('pm-pagination-button');
            prevPrevPageButton.textContent = prevPrevPage;
            prevPrevPageButton.href = '#';
            prevPrevPageButton.onclick = (e) => {
                e.preventDefault();
                loadPage(prevPrevPage);
            };
            paginationContainer.appendChild(prevPrevPageButton);
        } else if (prevPrevPage > 2) {
            const dotsBefore = document.createElement('span');
            dotsBefore.classList.add('pm-pagination-dots');
            dotsBefore.textContent = '...';
            paginationContainer.appendChild(dotsBefore);
        }

        // Prev page
        if (prevPage > 0 && prevPage !== 1) {
            const prevPageButton = document.createElement('a');
            prevPageButton.classList.add('pm-pagination-button');
            prevPageButton.textContent = prevPage;
            prevPageButton.href = '#';
            prevPageButton.onclick = (e) => {
                e.preventDefault();
                loadPage(prevPage);
            };
            paginationContainer.appendChild(prevPageButton);
        }

        // Current page
        const currentPageButton = document.createElement('a');
        currentPageButton.classList.add('pm-pagination-button', 'active');
        currentPageButton.textContent = currentPageNum;
        currentPageButton.href = '#';
        paginationContainer.appendChild(currentPageButton);

        // Next page
        if (nextPage <= totalPagesNew && nextPage !== totalPagesNew) {
            const nextPageButton = document.createElement('a');
            nextPageButton.classList.add('pm-pagination-button');
            nextPageButton.textContent = nextPage;
            nextPageButton.href = '#';
            nextPageButton.onclick = (e) => {
                e.preventDefault();
                loadPage(nextPage);
            };
            paginationContainer.appendChild(nextPageButton);
        }

        // Next next page or dots
        if (nextNextPage === totalPagesNew - 1) {
            const nextNextPageButton = document.createElement('a');
            nextNextPageButton.classList.add('pm-pagination-button');
            nextNextPageButton.textContent = nextNextPage;
            nextNextPageButton.href = '#';
            nextNextPageButton.onclick = (e) => {
                e.preventDefault();
                loadPage(nextNextPage);
            };
            paginationContainer.appendChild(nextNextPageButton);
        } else if (nextNextPage < totalPagesNew - 1) {
            const dotsAfter = document.createElement('span');
            dotsAfter.classList.add('pm-pagination-dots');
            dotsAfter.textContent = '...';
            paginationContainer.appendChild(dotsAfter);
        }

        // Last page
        if (currentPageNum !== totalPagesNew) {
            const lastPageButton = document.createElement('a');
            lastPageButton.classList.add('pm-pagination-button');
            lastPageButton.textContent = totalPagesNew;
            lastPageButton.href = '#';
            lastPageButton.onclick = (e) => {
                e.preventDefault();
                loadPage(totalPagesNew);
            };
            paginationContainer.appendChild(lastPageButton);
        }

        // Next button
        const nextButton = document.createElement('a');
        nextButton.classList.add('pm-pagination-button-nav');
        nextButton.textContent = '>>>';
        nextButton.href = '#';
        nextButton.onclick = (e) => {
            e.preventDefault();
            loadPage(Math.min(nextPage, totalPagesNew));
        };
        paginationContainer.appendChild(nextButton);
    }

    function loadPage(pageNum) {
        const url = `/productmanagement/search?page=${pageNum}&keyword=${encodeURIComponent(keyword)}&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}`;
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    tableBody.innerHTML = data.html;
                    reattachDeleteListeners();
                    updatePagination(data.total, data.currentPage);
                }
            })
            .catch(error => {
                console.error('Load page error:', error);
            });
    }


    // MODAL delete handling for multiple rows
    const pmConfirmModal = document.getElementById('pm-modal-bg');
    const pmCancelBtn = document.getElementById('pm-cancelBtn');
    const pmConfirmBtn = document.getElementById('pm-confirmBtn');
    const deleteButtons = document.querySelectorAll('.pm-delete-trigger');
    let activeDeleteForm = null;

    deleteButtons.forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            activeDeleteForm = btn.closest('form');
            pmConfirmModal.style.display = 'flex';
        });
    });

    pmCancelBtn.addEventListener('click', function() {
        pmConfirmModal.style.display = 'none';
        activeDeleteForm = null;
    });

    pmConfirmBtn.addEventListener('click', function() {
        if (activeDeleteForm) {
            activeDeleteForm.submit();
            activeDeleteForm = null;
        }
    });

    window.addEventListener('click', (event) => {
        if (event.target === pmConfirmModal) {
            pmConfirmModal.style.display = 'none';
            activeDeleteForm = null;
        }
    });

    // AUCTION MODAL
    const auctionModalBg = document.getElementById('pm-auction-modal-bg');
    const auctionForm = document.getElementById('pm-auction-form');
    const auctionProductIdInput = document.getElementById('pm-auction-product-id');

    function openAuctionModal(productId, productName, productPrice) {
        auctionProductIdInput.value = productId;
        document.getElementById('pm-auction-product-name').textContent = productName;
        document.getElementById('pm-auction-product-price').textContent = 'Rp ' + productPrice.toLocaleString('id-ID');
        auctionModalBg.style.display = 'flex';
    }

    function closeAuctionModal() {
        auctionModalBg.style.display = 'none';
        auctionForm.reset();
    }

    window.addEventListener('click', (event) => {
        if (event.target === auctionModalBg) {
            closeAuctionModal();
        }
    });

    // ====== AUCTION LIST SECTION ======
    const auctionCount = <?php echo ($auctionCount); ?>;
    const currentAuctionPage = <?php echo ($auctionPage); ?>;
    let auctionSortBy = "<?php echo ($auctionSortBy); ?>";
    let auctionFilterBy = "<?php echo ($auctionFilterBy); ?>";
    let auctionKeyword = "<?php echo htmlspecialchars($auctionKeyword); ?>";
    const auctionLimit = 5;
    const auctionTotalPages = Math.ceil(auctionCount / auctionLimit);

    // Auction table search
    const auctionSearchInput = document.querySelector('.al-search-input');
    const auctionTableBody = document.querySelector('#al-table tbody');

    let auctionDebounceTimer;
    if (auctionSearchInput) {
        auctionSearchInput.addEventListener('keyup', function () {
            clearTimeout(auctionDebounceTimer);
            auctionDebounceTimer = setTimeout(() => {
                auctionKeyword = auctionSearchInput.value;
                const url = `/productmanagement/auctions/search?page=1&keyword=${encodeURIComponent(auctionKeyword)}&sortby=${encodeURIComponent(auctionSortBy)}&filterby=${encodeURIComponent(auctionFilterBy)}`;

                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            auctionTableBody.innerHTML = data.html;
                            updateAuctionPagination(data.total, data.currentPage);
                        }
                    })
                    .catch(error => {
                        console.error('Auction search error:', error);
                    });
            }, 500);
        });
    }

    function updateAuctionPagination(total, currentPageNum) {
        const totalPagesNew = Math.ceil(total / auctionLimit);
        const alPaginationContainer = document.querySelector('.al-pagination');
        alPaginationContainer.innerHTML = '';

        const alPrevPage = currentPageNum - 1;
        const alNextPage = currentPageNum + 1;
        const alPrevPrevPage = currentPageNum - 2;
        const alNextNextPage = currentPageNum + 2;

        // Previous button
        const alPreviousButton = document.createElement('a');
        alPreviousButton.classList.add('pm-pagination-button-nav');
        alPreviousButton.textContent = '<<<';
        alPreviousButton.href = '#';
        alPreviousButton.onclick = (e) => {
            e.preventDefault();
            loadAuctionPage(Math.max(alPrevPage, 1));
        };
        alPaginationContainer.appendChild(alPreviousButton);

        // First page
        if (currentPageNum !== 1) {
            const alFirstPageButton = document.createElement('a');
            alFirstPageButton.classList.add('pm-pagination-button');
            alFirstPageButton.textContent = '1';
            alFirstPageButton.href = '#';
            alFirstPageButton.onclick = (e) => {
                e.preventDefault();
                loadAuctionPage(1);
            };
            alPaginationContainer.appendChild(alFirstPageButton);
        }

        // Prev prev page or dots
        if (alPrevPrevPage === 2) {
            const alPrevPrevPageButton = document.createElement('a');
            alPrevPrevPageButton.classList.add('pm-pagination-button');
            alPrevPrevPageButton.textContent = alPrevPrevPage;
            alPrevPrevPageButton.href = '#';
            alPrevPrevPageButton.onclick = (e) => {
                e.preventDefault();
                loadAuctionPage(alPrevPrevPage);
            };
            alPaginationContainer.appendChild(alPrevPrevPageButton);
        } else if (alPrevPrevPage > 2) {
            const dotsBefore = document.createElement('span');
            dotsBefore.classList.add('pm-pagination-dots');
            dotsBefore.textContent = '...';
            alPaginationContainer.appendChild(dotsBefore);
        }

        // Prev page
        if (alPrevPage > 0 && alPrevPage !== 1) {
            const alPrevPageButton = document.createElement('a');
            alPrevPageButton.classList.add('pm-pagination-button');
            alPrevPageButton.textContent = alPrevPage;
            alPrevPageButton.href = '#';
            alPrevPageButton.onclick = (e) => {
                e.preventDefault();
                loadAuctionPage(alPrevPage);
            };
            alPaginationContainer.appendChild(alPrevPageButton);
        }

        // Current page
        const alCurrentPageButton = document.createElement('a');
        alCurrentPageButton.classList.add('pm-pagination-button', 'active');
        alCurrentPageButton.textContent = currentPageNum;
        alCurrentPageButton.href = '#';
        alPaginationContainer.appendChild(alCurrentPageButton);

        // Next page
        if (alNextPage <= totalPagesNew && alNextPage !== totalPagesNew) {
            const alNextPageButton = document.createElement('a');
            alNextPageButton.classList.add('pm-pagination-button');
            alNextPageButton.textContent = alNextPage;
            alNextPageButton.href = '#';
            alNextPageButton.onclick = (e) => {
                e.preventDefault();
                loadAuctionPage(alNextPage);
            };
            alPaginationContainer.appendChild(alNextPageButton);
        }

        // Next next page or dots
        if (alNextNextPage === totalPagesNew - 1) {
            const alNextNextPageButton = document.createElement('a');
            alNextNextPageButton.classList.add('pm-pagination-button');
            alNextNextPageButton.textContent = alNextNextPage;
            alNextNextPageButton.href = '#';
            alNextNextPageButton.onclick = (e) => {
                e.preventDefault();
                loadAuctionPage(alNextNextPage);
            };
            alPaginationContainer.appendChild(alNextNextPageButton);
        } else if (alNextNextPage < totalPagesNew - 1) {
            const dotsAfter = document.createElement('span');
            dotsAfter.classList.add('pm-pagination-dots');
            dotsAfter.textContent = '...';
            alPaginationContainer.appendChild(dotsAfter);
        }

        // Last page
        if (currentPageNum !== totalPagesNew) {
            const alLastPageButton = document.createElement('a');
            alLastPageButton.classList.add('pm-pagination-button');
            alLastPageButton.textContent = totalPagesNew;
            alLastPageButton.href = '#';
            alLastPageButton.onclick = (e) => {
                e.preventDefault();
                loadAuctionPage(totalPagesNew);
            };
            alPaginationContainer.appendChild(alLastPageButton);
        }

        // Next button
        const alNextButton = document.createElement('a');
        alNextButton.classList.add('pm-pagination-button-nav');
        alNextButton.textContent = '>>>';
        alNextButton.href = '#';
        alNextButton.onclick = (e) => {
            e.preventDefault();
            loadAuctionPage(Math.min(alNextPage, totalPagesNew));
        };
        alPaginationContainer.appendChild(alNextButton);
    }

    function loadAuctionPage(pageNum) {
        const url = `/productmanagement/auctions/search?page=${pageNum}&keyword=${encodeURIComponent(auctionKeyword)}&sortby=${encodeURIComponent(auctionSortBy)}&filterby=${encodeURIComponent(auctionFilterBy)}`;
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    auctionTableBody.innerHTML = data.html;
                    updateAuctionPagination(data.total, data.currentPage);
                }
            })
            .catch(error => {
                console.error('Load auction page error:', error);
            });
    }

    // Auction sort/filter dropdowns
    const alButtonSort = document.getElementById('al-button-sort');
    const alDropdownSort = document.getElementById('al-dropdown-sort');
    const alButtonFilter = document.getElementById('al-button-filter');
    const alDropdownFilter = document.getElementById('al-dropdown-filter');

    function toggleAuctionDropdownSort() {
        alDropdownSort.classList.toggle('active');
        alDropdownFilter.classList.remove('active');
    }

    function toggleAuctionDropdownFilter() {
        alDropdownFilter.classList.toggle('active');
        alDropdownSort.classList.remove('active');
    }

    function closeAuctionDropdownSort() {
        alDropdownSort.classList.remove('active');
    }

    function closeAuctionDropdownFilter() {
        alDropdownFilter.classList.remove('active');
    }

    window.addEventListener('click', function (event) {
        if (!event.target.matches('#al-button-sort')) {
            closeAuctionDropdownSort();
        }
        if (!event.target.matches('#al-button-filter')) {
            closeAuctionDropdownFilter();
        }
    });

    document.addEventListener('click', function (event) {
        if (event.target.classList.contains('al-dropdown-sort-item')) {
            alButtonSort.textContent = event.target.textContent;
            auctionSortBy = event.target.textContent;
            closeAuctionDropdownSort();
            loadAuctionPage(1);
        }

        if (event.target.classList.contains('al-dropdown-filter-item')) {
            alButtonFilter.textContent = event.target.textContent;
            auctionFilterBy = event.target.textContent;
            closeAuctionDropdownFilter();
            loadAuctionPage(1);
        }
    });


</script>

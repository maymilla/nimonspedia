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

<!-- Modal -->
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
<script>

    const productCount = <?php echo ($productCount); ?>;
    const currentPage = <?php echo ($page); ?>;
    let sortBy = "<?php echo ($sortby); ?>";
    let filterBy = "<?php echo ($filterby); ?>";
    const limit = 5;
    const totalPages = Math.ceil(productCount / limit);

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
    previousButton.href = `?page=${Math.max(prevPage, 1)}&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}`;
    paginationContainer.appendChild(previousButton);

    // first
    if (currentPage !== 1) {
        const firstPageButton = document.createElement('a');
        firstPageButton.classList.add('pm-pagination-button');
        firstPageButton.textContent = '1';
        firstPageButton.href = `?page=1&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}`;
        paginationContainer.appendChild(firstPageButton);
    }    

    // prev prev
    if (prevPrevPage === 2) {
        const prevPrevPageButton = document.createElement('a');
        prevPrevPageButton.classList.add('pm-pagination-button');
        prevPrevPageButton.textContent = prevPrevPage;
        prevPrevPageButton.href = `?page=${prevPrevPage}&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}`;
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
        prevPageButton.href = `?page=${prevPage}&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}`;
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
        nextPageButton.href = `?page=${nextPage}&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}`;
        paginationContainer.appendChild(nextPageButton);
    }


    // next next
    if (nextNextPage === totalPages - 1) {
        const nextNextPageButton = document.createElement('a');
        nextNextPageButton.classList.add('pm-pagination-button');
        nextNextPageButton.textContent = nextNextPage;
        nextNextPageButton.href = `?page=${nextNextPage}&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}`;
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
        lastPageButton.href = `?page=${totalPages}&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}`;
        paginationContainer.appendChild(lastPageButton);
    }    

    // to the next 
    const nextButton = document.createElement('a');
    nextButton.classList.add('pm-pagination-button-nav');
    nextButton.textContent = '>>>';
    nextButton.href = `?page=${Math.min(nextPage, totalPages)}&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}`;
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
            // console.log("Sort By:", sortBy);
            closeDropdownSort();

            window.location.href = `?page=1&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}`;
        }

        if (event.target.classList.contains('pm-dropdown-filter-item')) {
            buttonFilter.textContent = event.target.textContent;
            filterBy = event.target.textContent;
            console.log("Filter By:", filterBy);
            closeDropdownFilter();

            window.location.href = `?page=1&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}`;
        }

        console.log("Sort By:", sortBy);
        console.log("Filter By:", filterBy);
    })

    // live search ajax 
    const searchInput = document.querySelector('.pm-search-input');
    // const title = document.querySelector('.pm-container-title');
    const tableBody = document.getElementById('pm-table-body');

    // console.log("table body:", tableBody);

    let debounceTimer;
    searchInput.addEventListener('keyup', function () {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        const keyword = encodeURIComponent(searchInput.value);
        const url = `/productmanagement?keyword=${keyword}&sortby=${encodeURIComponent(sortBy)}&filterby=${encodeURIComponent(filterBy)}`;

        // ini akan memuat ulang seluruh page dari server
        window.location.href = url;
    }, 500);
    });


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


</script>
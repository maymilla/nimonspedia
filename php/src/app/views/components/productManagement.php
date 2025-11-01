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
                    <img class="pm-img-search-product" src="/public/assets/search-icon.png" alt="Search"/>
                </button>
                <input type="text" class="pm-search-input" placeholder="Search products..."/>
            </form>
            <span class="pm-label-sort"> Sort By </span>
            <button class="pm-button-sort" id="pm-button-sort" onclick="toggleDropdownSort()">Default</button>
            <div class="pm-dropdown-sort" id="pm-dropdown-sort">
                <div class="pm-dropdown-sort-item">Default</div>
                <div class="pm-dropdown-sort-item">Nama</div>
                <div class="pm-dropdown-sort-item">Harga</div>
                <div class="pm-dropdown-sort-item">Stok</div>
            </div>
            <a href="/seller/products/create" class="pm-button-add-product">Add Product</a>
        </div>
        <table class="pm-content-table">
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
            <tbody>
                <?php
                // Loop data ke tabel
                foreach ($products as $item) {
                    echo "<tr>";
                    // echo "<td><img src='{$item[0]}' alt='thumb' width='60' height='60'></td>";
                    echo "<td><img src={$item['main_image_path']} alt='thumb' width='60' height='60'></td>";
                    echo "<td>{$item['product_name']}</td>";
                    echo "<td>{$item['category_name']}</td>";
                    echo "<td>{$item['price']}</td>";
                    echo "<td>{$item['stock']}</td>";
                    echo "<td>Tersedia</td>";
                    echo "<td>
                        <form action='/seller/products/{$item['product_id']}/edit' method='GET' class='pm-button-edit'>
                            <input type='image' src='/public/assets/edit-icon.png' alt='Edit' width='20' height='20'/>
                        </form>
                        <form action='/seller/products/delete/{$item['product_id']}' method='POST' class='pm-button-delete' style=''>
                            <input type='image' src='/public/assets/delete-icon.png' alt='Delete' width='20' height='20'/>
                        </form>
                        </td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
        <div class="pm-pagination">
            <!-- kosongan, diisi pake JS -->
        </div>
    </div>
</div>

<script>

    const dropdown = document.getElementById('pm-dropdown-sort'); 
    const buttonSort = document.getElementById('pm-button-sort');
    const productCount = <?php echo ($productCount); ?>;
    const currentPage = <?php echo ($page); ?>;
    const sortBy = "Default";
    const filterBy = "Default";
    const limit = 5;
    const totalPages = Math.ceil(productCount / limit);

    // pagination 
    const paginationContainer = document.querySelector('.pm-pagination');
    const prevPage = currentPage - 1;
    const nextPage = currentPage + 1;
    const prevPrevPage = currentPage - 2;
    const nextNextPage = currentPage + 2;

    // console.log("Total Pages:", totalPages);

    // to the prev
    const previousButton = document.createElement('a');
    previousButton.classList.add('pm-pagination-button-nav');
    previousButton.textContent = '<<<';
    previousButton.href = `?page=${prevPage}&sortby=${sortBy}&filterby=${filterBy}`;
    paginationContainer.appendChild(previousButton);

    // first
    if (currentPage !== 1) {
        const firstPageButton = document.createElement('a');
        firstPageButton.classList.add('pm-pagination-button');
        firstPageButton.textContent = '1';
        firstPageButton.href = `?page=1&sortby=${sortBy}&filterby=${filterBy}`;
        paginationContainer.appendChild(firstPageButton);
    }    

    // prev prev
    if (prevPrevPage === 2) {
        const prevPrevPageButton = document.createElement('a');
        prevPrevPageButton.classList.add('pm-pagination-button');
        prevPrevPageButton.textContent = prevPrevPage;
        prevPrevPageButton.href = `?page=${prevPrevPage}&sortby=${sortBy}&filterby=${filterBy}`;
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
        prevPageButton.href = `?page=${prevPage }&sortby=${sortBy}&filterby=${filterBy}`;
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
        nextPageButton.href = `?page=${nextPage}&sortby=${sortBy}&filterby=${filterBy}`;
        paginationContainer.appendChild(nextPageButton);
    }


    // next next
    if (nextNextPage === totalPages - 1) {
        const nextNextPageButton = document.createElement('a');
        nextNextPageButton.classList.add('pm-pagination-button');
        nextNextPageButton.textContent = nextNextPage;
        nextNextPageButton.href = `?page=${nextNextPage}&sortby=${sortBy}&filterby=${filterBy}`;
        paginationContainer.appendChild(nextNextPageButton);
    } else if (nextNextPage < totalPages - 1) {
        const dotsAfter = document.createElement('span');
        dotsAfter.classList.add('pm-pagination-dots');
        dotsAfter.textContent = '...';
        paginationContainer.appendChild(dotsAfter);
    }
    
    // to the next
    if (currentPage !== totalPages) {
        const lastPageButton = document.createElement('a');
        lastPageButton.classList.add('pm-pagination-button');
        lastPageButton.textContent = totalPages;
        lastPageButton.href = `?page=${totalPages}&sortby=${sortBy}&filterby=${filterBy}`;
        paginationContainer.appendChild(lastPageButton);
    }    

    // last
    const nextButton = document.createElement('a');
    nextButton.classList.add('pm-pagination-button-nav');
    nextButton.textContent = '>>>';
    nextButton.href = `?page=${nextPage}&sortby=${sortBy}&filterby=${filterBy}`;
    paginationContainer.appendChild(nextButton);

    
    function toggleDropdownSort() {
        dropdown.classList.toggle('active');
        // console.log("Toggled");
    }

    function closeDropdownSort() {
        dropdown.classList.remove('active');
    }

    document.addEventListener('click', function(event) {

        if (event.target !== buttonSort) {
            closeDropdownSort();
        }

        if (event.target.classList.contains('pm-dropdown-sort-item')) {
            buttonSort.textContent = event.target.textContent;
            sortBy = event.target.textContent;
            // console.log("Sort By:", sortBy);
            closeDropdownSort();
        }
    })


</script>
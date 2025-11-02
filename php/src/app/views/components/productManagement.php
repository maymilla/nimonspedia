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
                    echo "<td><img src='/public/assets/images/products/{$item['main_image_path']}' alt='thumb' width='60' height='60'></td>";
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
    </div>
</div>

<script>
    
    function toggleDropdownSort() {
        const dropdown = document.getElementById('pm-dropdown-sort');
        dropdown.classList.toggle('active');
        console.log("Toggled");
    }

    function closeDropdownSort() {
        const dropdown = document.getElementById('pm-dropdown-sort');
        dropdown.classList.remove('active');
    }

    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('pm-dropdown-sort');
        const buttonSort = document.getElementById('pm-button-sort');

        if (dropdown && !dropdown.contains(event.target) && event.target !== buttonSort) {
            closeDropdownSort();
        }
    })


</script>
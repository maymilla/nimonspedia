<div class="pm-container">
    <div class="pm-container-2">
        <div class="pm-content-header">
            <form action="" method="GET" class="pm-search-form">
                <input type="text" class="pm-search-bar" placeholder="Search products..."/>
                <button class="pm-button-search-product">Search</button>
            </form>
            <button class="pm-button-filter">Filter By</button>
            <button class="pm-button-add-product">Add Product</button>
        </div>
        <table class="pm-content-table">
            <thead>
                <tr>
                    <th>Thumbnail</th>
                    <th>Nama</th>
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
                    echo "<td><img src='{$item[0]}' alt='thumb' width='60' height='60'></td>";
                    echo "<td>{$item[1]}</td>";
                    echo "<td>{$item[2]}</td>";
                    echo "<td>{$item[3]}</td>";
                    echo "<td>{$item[4]}</td>";
                    echo "<td>{$item[5]}</td>";
                    echo "<td>
                            <button class='pm-button-edit'>Edit</button>
                            <button class='pm-button-delete'>Hapus</button>
                        </td>";
                    echo "</tr>";
                }
                ?>
        </tbody>
        </table>
    </div>
</div>
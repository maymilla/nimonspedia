<?php
// Loop data ke tabel
foreach ($products as $item) {
    $priceFormatted = "Rp" . number_format($item['price'], 0, ',', '.');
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
    // echo "<td><img src='{$item[0]}' alt='thumb' width='60' height='60'></td>";
    echo "<td><img src={$item['main_image_path']} alt='thumb' width='60' height='60'></td>";
    echo "<td>{$item['product_name']}</td>";
    echo "<td>{$item['category_name']}</td>";
    echo "<td>{$priceFormatted}</td>";
    echo "<td>{$item['stock']}</td>";
    echo "<td>{$status}</td>";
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

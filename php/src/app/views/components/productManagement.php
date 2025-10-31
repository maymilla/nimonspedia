<div class="pm-container">
    <div class="pm-container-2">
        <div class="pm-content-header">header</div>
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
            // Dummy data: array of array
            $products = [
                ["/public/assets/defaut-avatar.webp", "Kopi Arabika Gayo", "Minuman", "Rp 75.000", 25, "Tersedia"],
                ["/public/assets/defaut-avatar.webp", "Teh Hijau Premium", "Minuman", "Rp 50.000", 12, "Tersedia"],
                ["/public/assets/defaut-avatar.webp", "Cokelat Hitam 80%", "Makanan", "Rp 40.000", 8, "Hampir Habis"],
                ["/public/assets/defaut-avatar.webp", "Madu Hutan Asli", "Kesehatan", "Rp 120.000", 0, "Stok Habis"],
                ["/public/assets/defaut-avatar.webp", "Minyak Zaitun Extra Virgin", "Bahan Dapur", "Rp 90.000", 17, "Tersedia"]
            ];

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
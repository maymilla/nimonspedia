<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Nama Toko – Discover Products</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="store-header">
    <div class="store-left">
        <img src="logo-toko.png" alt="Logo Toko" class="store-logo" />
        <div class="store-info">
        <h1>Nama Toko</h1>
        <div class="store-info">
            <p>Trusted Seller • Bergabung sejak 2023</p>
            <p>Deskripsi singkat toko blabla menyediakan produk berkualitas dengan pelayanan terbaik.</p>
        </div>
        </div>
    </div>

    <div class="store-right">
        <div class="rating-section">
          <div class="rating-value">⭐ 4.9</div>
          <div class="rating-text">Rating & Ulasan</div>
        </div>
    </div>
    </div>

  <div class="filterBar">
    <input type="search" name="q" placeholder="Cari dalam toko ini…">
    <select name="sort">
      <option value="newest">Terbaru</option>
      <option value="price_low">Harga: Rendah ke Tinggi</option>
      <option value="price_high">Harga: Tinggi ke Rendah</option>
    </select>
  </div>

  <div class="product-container">
    <div class="product-list">
      <?php
        // dummy data
        $products = [
          ['image' => 'tes.jpg', 'name' => 'Sepatu Sneakers', 'price' => 349000, 'rating' => '4.5', 'sold' => '150', 'store' => 'Toko Sepatu Mantap'],
          ['image' => 'tes.jpg', 'name' => 'Tas Kulit Premium', 'price' => 499000, 'rating' => '4.7', 'sold' => '200', 'store' => 'Toko Tas Kulit'],
          ['image' => 'tes.jpg', 'name' => 'Jam Tangan Elegan', 'price' => 599000, 'rating' => '4.8', 'sold' => '300', 'store' => 'Toko Jam Tangan'],
          ['image' => 'tes.jpg', 'name' => 'Kacamata Hitam Stylish', 'price' => 199000, 'rating' => '4.3', 'sold' => '120', 'store' => 'Toko Kacamata Keren'],
          ['image' => 'tes.jpg', 'name' => 'Topi Baseball', 'price' => 99000, 'rating' => '4.2', 'sold' => '80', 'store' => 'Toko Topi Gaul'],
          ['image' => 'tes.jpg', 'name' => 'Headphone Wireless', 'price' => 299000, 'rating' => '4.6', 'sold' => '250', 'store' => 'AudioPro Store'],
          ['image' => 'tes.jpg', 'name' => 'Smartwatch Modern', 'price' => 699000, 'rating' => '4.9', 'sold' => '400', 'store' => 'TechZone'],
          ['image' => 'tes.jpg', 'name' => 'Backpack Outdoor', 'price' => 259000, 'rating' => '4.5', 'sold' => '180', 'store' => 'Adventure Gear'],
          ['image' => 'tes.jpg', 'name' => 'Kemeja Casual Pria', 'price' => 149000, 'rating' => '4.4', 'sold' => '220', 'store' => 'Fashion Hub'],
          ['image' => 'tes.jpg', 'name' => 'Dress Summer Wanita', 'price' => 249000, 'rating' => '4.7', 'sold' => '320', 'store' => 'Style Studio'],
          ['image' => 'tes.jpg', 'name' => 'Sepatu Sneakers', 'price' => 349000, 'rating' => '4.5', 'sold' => '150', 'store' => 'Toko Sepatu Mantap'],
          ['image' => 'tes.jpg', 'name' => 'Tas Kulit Premium', 'price' => 499000, 'rating' => '4.7', 'sold' => '200', 'store' => 'Toko Tas Kulit'],
          ['image' => 'tes.jpg', 'name' => 'Jam Tangan Elegan', 'price' => 599000, 'rating' => '4.8', 'sold' => '300', 'store' => 'Toko Jam Tangan'],
          ['image' => 'tes.jpg', 'name' => 'Kacamata Hitam Stylish', 'price' => 199000, 'rating' => '4.3', 'sold' => '120', 'store' => 'Toko Kacamata Keren'],
          ['image' => 'tes.jpg', 'name' => 'Topi Baseball', 'price' => 99000, 'rating' => '4.2', 'sold' => '80', 'store' => 'Toko Topi Gaul'],
          ['image' => 'tes.jpg', 'name' => 'Headphone Wireless', 'price' => 299000, 'rating' => '4.6', 'sold' => '250', 'store' => 'AudioPro Store'],
          ['image' => 'tes.jpg', 'name' => 'Smartwatch Modern', 'price' => 699000, 'rating' => '4.9', 'sold' => '400', 'store' => 'TechZone'],
          ['image' => 'tes.jpg', 'name' => 'Backpack Outdoor', 'price' => 259000, 'rating' => '4.5', 'sold' => '180', 'store' => 'Adventure Gear'],
          ['image' => 'tes.jpg', 'name' => 'Kemeja Casual Pria', 'price' => 149000, 'rating' => '4.4', 'sold' => '220', 'store' => 'Fashion Hub'],
          ['image' => 'tes.jpg', 'name' => 'Dress Summer Wanita', 'price' => 249000, 'rating' => '4.7', 'sold' => '320', 'store' => 'Style Studio'],
          ['image' => 'tes.jpg', 'name' => 'Sepatu Sneakers', 'price' => 349000, 'rating' => '4.5', 'sold' => '150', 'store' => 'Toko Sepatu Mantap'],
          ['image' => 'tes.jpg', 'name' => 'Tas Kulit Premium', 'price' => 499000, 'rating' => '4.7', 'sold' => '200', 'store' => 'Toko Tas Kulit'],
          ['image' => 'tes.jpg', 'name' => 'Jam Tangan Elegan', 'price' => 599000, 'rating' => '4.8', 'sold' => '300', 'store' => 'Toko Jam Tangan'],
          ['image' => 'tes.jpg', 'name' => 'Kacamata Hitam Stylish', 'price' => 199000, 'rating' => '4.3', 'sold' => '120', 'store' => 'Toko Kacamata Keren'],
          ['image' => 'tes.jpg', 'name' => 'Topi Baseball', 'price' => 99000, 'rating' => '4.2', 'sold' => '80', 'store' => 'Toko Topi Gaul'],
          ['image' => 'tes.jpg', 'name' => 'Headphone Wireless', 'price' => 299000, 'rating' => '4.6', 'sold' => '250', 'store' => 'AudioPro Store'],
          ['image' => 'tes.jpg', 'name' => 'Smartwatch Modern', 'price' => 699000, 'rating' => '4.9', 'sold' => '400', 'store' => 'TechZone'],
          ['image' => 'tes.jpg', 'name' => 'Backpack Outdoor', 'price' => 259000, 'rating' => '4.5', 'sold' => '180', 'store' => 'Adventure Gear'],
          ['image' => 'tes.jpg', 'name' => 'Kemeja Casual Pria', 'price' => 149000, 'rating' => '4.4', 'sold' => '220', 'store' => 'Fashion Hub'],
          ['image' => 'tes.jpg', 'name' => 'Dress Summer Wanita', 'price' => 249000, 'rating' => '4.7', 'sold' => '320', 'store' => 'Style Studio'],
        ];

        $perPage = 18;
        $totalProducts = count($products);
        $totalPages = ceil($totalProducts / $perPage);
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $page = max(1, min($totalPages, $page));
        $start = ($page - 1) * $perPage;

        $pagedProducts = array_slice($products, $start, $perPage);

        foreach ($pagedProducts as $p) {
          $image = $p['image'];
          $name = $p['name'];
          $price = $p['price'];
          $rating = $p['rating'];
          $sold = $p['sold'];
          $store = $p['store'];

          include '../components/productCard.php';
        }
      ?>
    </div>
  </div>

  <div class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
      <button onclick="window.location.href='?page=<?= $i ?>'" class="<?= $i == $page ? 'active' : '' ?>">
        <?= $i ?>
      </button>
    <?php endfor; ?>
  </div>

</body>
</html>

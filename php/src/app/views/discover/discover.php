<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Produk</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Teachers:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">
</head>
<body>
  <div class="product-container">
  <div> Ini navbar </div>
  <div> Ini search bar </div>
  <div class="section-header">
    <h2>Discover Products</h2>
  <div class="product-list">
    <?php
    // Dummy data produk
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
    ];

    // BARU DICEK DI LOKAL
    $perPage = 15;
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

  <div class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
      <button onclick="window.location.href='?page=<?= $i ?>'" class="<?= $i == $page ? 'active' : '' ?>">
        <?= $i ?>
      </button>
    <?php endfor; ?>
  </div>

</body>
</html>

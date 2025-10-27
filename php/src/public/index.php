<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Produk</title>
  <link rel="stylesheet" href="/css/styles.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Teachers:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">
</head>
<body>
  <div class="product-container">
    <div class="product-list">
      <?php
      $products = [
          ['image' => '/assets/images/tes.jpg', 'name' => 'Sepatu Sneakers', 'price' => 349000, 'rating' => '4.5', 'sold' => '150', 'store' => 'Toko Sepatu Mantap'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Tas Kulit Premium', 'price' => 499000, 'rating' => '4.7', 'sold' => '200', 'store' => 'Toko Tas Kulit'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Jam Tangan Elegan', 'price' => 599000, 'rating' => '4.8', 'sold' => '300', 'store' => 'Toko Jam Tangan'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Kacamata Hitam Stylish', 'price' => 199000, 'rating' => '4.3', 'sold' => '120', 'store' => 'Toko Kacamata Keren'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Topi Baseball', 'price' => 99000, 'rating' => '4.2', 'sold' => '80', 'store' => 'Toko Topi Gaul'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Sepatu Sneakers', 'price' => 349000, 'rating' => '4.5', 'sold' => '150', 'store' => 'Toko Sepatu Mantap'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Tas Kulit Premium', 'price' => 499000, 'rating' => '4.7', 'sold' => '200', 'store' => 'Toko Tas Kulit'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Jam Tangan Elegan', 'price' => 599000, 'rating' => '4.8', 'sold' => '300', 'store' => 'Toko Jam Tangan'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Kacamata Hitam Stylish', 'price' => 199000, 'rating' => '4.3', 'sold' => '120', 'store' => 'Toko Kacamata Keren'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Topi Baseball', 'price' => 99000, 'rating' => '4.2', 'sold' => '80', 'store' => 'Toko Topi Gaul'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Sepatu Sneakers', 'price' => 349000, 'rating' => '4.5', 'sold' => '150', 'store' => 'Toko Sepatu Mantap'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Tas Kulit Premium', 'price' => 499000, 'rating' => '4.7', 'sold' => '200', 'store' => 'Toko Tas Kulit'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Jam Tangan Elegan', 'price' => 599000, 'rating' => '4.8', 'sold' => '300', 'store' => 'Toko Jam Tangan'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Kacamata Hitam Stylish', 'price' => 199000, 'rating' => '4.3', 'sold' => '120', 'store' => 'Toko Kacamata Keren'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Topi Baseball', 'price' => 99000, 'rating' => '4.2', 'sold' => '80', 'store' => 'Toko Topi Gaul'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Sepatu Sneakers', 'price' => 349000, 'rating' => '4.5', 'sold' => '150', 'store' => 'Toko Sepatu Mantap'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Tas Kulit Premium', 'price' => 499000, 'rating' => '4.7', 'sold' => '200', 'store' => 'Toko Tas Kulit'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Jam Tangan Elegan', 'price' => 599000, 'rating' => '4.8', 'sold' => '300', 'store' => 'Toko Jam Tangan'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Kacamata Hitam Stylish', 'price' => 199000, 'rating' => '4.3', 'sold' => '120', 'store' => 'Toko Kacamata Keren'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Topi Baseball', 'price' => 99000, 'rating' => '4.2', 'sold' => '80', 'store' => 'Toko Topi Gaul'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Sepatu Sneakers', 'price' => 349000, 'rating' => '4.5', 'sold' => '150', 'store' => 'Toko Sepatu Mantap'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Tas Kulit Premium', 'price' => 499000, 'rating' => '4.7', 'sold' => '200', 'store' => 'Toko Tas Kulit'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Jam Tangan Elegan', 'price' => 599000, 'rating' => '4.8', 'sold' => '300', 'store' => 'Toko Jam Tangan'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Kacamata Hitam Stylish', 'price' => 199000, 'rating' => '4.3', 'sold' => '120', 'store' => 'Toko Kacamata Keren'],
          ['image' => '/assets/images/tes.jpg', 'name' => 'Topi Baseball', 'price' => 99000, 'rating' => '4.2', 'sold' => '80', 'store' => 'Toko Topi Gaul'],
      ];

      foreach ($products as $p) {
          $image = $p['image'];
          $name = $p['name'];
          $price = $p['price'];
          $rating = $p['rating'];
          $sold = $p['sold'];
          $store = $p['store'];

          include '../app/views/components/productCard.php';
      }    
      ?>
    </div>
  </div>

</body>
</html>
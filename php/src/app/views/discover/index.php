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
    

    // BARU DICEK DI LOKAL
    $perPage = 15;
    $totalProducts = count($products);
    $totalPages = ceil($totalProducts / $perPage);
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $page = max(1, min($totalPages, $page));
    $start = ($page - 1) * $perPage;

    $pagedProducts = array_slice($products, $start, $perPage);

    foreach ($pagedProducts as $p) {
      $image = htmlspecialchars($p['main_image_path']);
      $name = htmlspecialchars($p['product_name']);
      $price = htmlspecialchars($p['price']);
      $stock = htmlspecialchars($p['stock']);
      $store = htmlspecialchars($p['store_id']);
      $rating = '4.5'; // Placeholder rating
      $sold = '100';  // Placeholder sold count

      include(__DIR__ . '/../components/productCard.php');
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

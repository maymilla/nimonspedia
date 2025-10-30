<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($title ?? 'Store') ?></title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="store-header">
    <div class="store-left">
        <img src="logo-toko.png" alt="Logo Toko" class="store-logo" />
        <div class="store-info">
        <h1><?= htmlspecialchars($store['store_name'] ?? "Nama Toko") ?></h1>
        <div class="store-info">
            <p>Trusted Seller • Bergabung sejak 2023</p>
            <p><?= htmlspecialchars($store['store_description'] ?? 'Deskripsi singkat toko...') ?></p>
        </div>
        </div>
    </div>

    <div class="store-right">
        <div class="rating-section">
          <div class="rating-value">⭐ <?= htmlspecialchars($store['rating'] ?? '0') ?></div>
          <div class="rating-text">Rating</div>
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

        $perPage = 18;
        $totalProducts = count($products);
        $totalPages = ceil($totalProducts / $perPage);
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $page = max(1, min($totalPages, $page));
        $start = ($page - 1) * $perPage;

        $pagedProducts = array_slice($products, $start, $perPage);

        foreach ($pagedProducts as $p) {
          $image = htmlspecialchars($p['main_image_path'] ?? '');
          $name = htmlspecialchars($p['product_name'] ?? '' );
          $price = htmlspecialchars($p['price']?? '');
          $stock = htmlspecialchars($p['stock']?? '');
          $store = htmlspecialchars($p['store_id']?? '');
          $rating = '4.5'; // Placeholder rating
          $sold = '100';  // Placeholder sold count

          include(__DIR__ . '/../components/productCard.php');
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

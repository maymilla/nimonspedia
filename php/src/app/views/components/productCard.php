<?php
  $imagePath = '../../../' . ($image ?? 'public/assets/images/tes.jpg');
  $absolutePath = $_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($image ?? '', '/');

  if (empty($image) || !file_exists($absolutePath)) {
      $imagePath = '../../../public/assets/images/tes.jpg';
  }
?>
<a href="/products/<?= htmlspecialchars($id ?? '') ?>">
  <div class="product-card <?= $stock == 0 ? 'out-of-stock' : '' ?>">
    <img src="<?php echo $imagePath; ?>" class="product-image <?= $stock == 0 ? 'out-of-stock' : '' ?>" loading="lazy">
    <?php if ($stock == 0): ?>
      <div class="stock-overlay badge">Habis</div>
    <?php endif; ?>
    <h3 class="product-name"><?php echo $name; ?></h3>
    <span class="product-category">
      <?php echo htmlspecialchars($category ?? 'Tidak ada kategori'); ?>
    </span>
    <p class="product-price">Rp <?php echo number_format($price, 0, ',', '.'); ?></p>
    <?php if ($stock > 0): ?>
      <p class="product-stock">Tersedia <?= $stock ?> pcs</p>
    <?php endif; ?>
    <a href="/store/<?= htmlspecialchars($storeId ?? '') ?>">
      <p class="product-store"><?php echo htmlspecialchars($storeName ?? ''); ?></p>
    </a>
  </div>
</a>

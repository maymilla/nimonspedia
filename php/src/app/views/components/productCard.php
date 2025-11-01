<?php
  $imagePath = '../../../' . ($image ?? 'public/assets/images/tes.jpg');
  $absolutePath = $_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($image ?? '', '/');

  if (empty($image) || !file_exists($absolutePath)) {
      $imagePath = '../../../public/assets/images/tes.jpg';
  }
?>
<div class="product-card">
  <img src="<?php echo $imagePath; ?>" class="product-image">
  <h3 class="product-name"><?php echo $name; ?></h3>
  <span class="product-category">
    <?php echo htmlspecialchars($category ?? 'Tidak ada kategori'); ?>
  </span>
  <p class="product-price">Rp <?php echo number_format($price, 0, ',', '.'); ?></p>
  <p class="product-detail "> Tersedia <?php echo $stock; ?> pcs </p>
  <p class="product-store"> <?php echo $store; ?> </p>
</div>

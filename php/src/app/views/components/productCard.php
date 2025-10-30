<div class="product-card">
  <img src="<?php echo $image ?? '../../../public/assets/images/tes.jpg'; ?>" class="product-image">
  <h3 class="product-name"><?php echo $name; ?></h3>
  <span class="product-category">
    <?php echo htmlspecialchars($category ?? 'Tidak ada kategori'); ?>
  </span>
  <p class="product-price">Rp <?php echo number_format($price, 0, ',', '.'); ?></p>
  <p class="product-detail "> Tersedia <?php echo $stock; ?> pcs </p>
  <p class="product-store"> <?php echo $store; ?> </p>
</div>

<div class="product-card">
  <img src="/assets/images/<?php echo $image; ?>" alt="<?php echo $name; ?>" class="product-image">
  <h3 class="product-name"><?php echo $name; ?></h3>
  <p class="product-price">Rp <?php echo number_format($price, 0, ',', '.'); ?></p>
  <p class="product-detail "> ⭐ <?php echo $rating; ?> - <?php echo $sold; ?> terjual </p>
  <p class="product-store"> <?php echo $store; ?> </p>
</div>

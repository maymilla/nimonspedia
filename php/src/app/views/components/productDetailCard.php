<div class="product-detail-card">
  <div class="image-section">
    <img id="mainImage" class="main-image" src="<?php echo $product['images'][0]; ?>" alt="Gambar Produk">

    <div class="thumbnail-container">
      <?php foreach ($product['images'] as $i => $img): ?>
        <img 
          src="<?php echo $img; ?>" 
          class="thumbnail <?php echo $i === 0 ? 'selected' : ''; ?>" 
          onclick="changeImage(this)"
        >
      <?php endforeach; ?>
    </div>
  </div>
</div>

<div class="product-details">
  <div class="product-desc">
    <h2><?php echo $product["name"]; ?></h2>
    <p class="price">Rp <?php echo number_format($product["price"], 0, ',', '.'); ?></p>
    <h3>Deskripsi Produk</h3>
    <p><?php echo $product["description"]; ?></p>
  </div>

  <div class="seller-info">
    <h3>Penjual</h3>
    <p><strong><?php echo $product["seller"]; ?></strong> ⭐ <?php echo $product["rating"]; ?></p>
    <p>Dikirim dari: <strong><?php echo $product["location"]; ?></strong></p>
  </div>
</div>


<script>
  function changeImage(element) {
    document.getElementById("mainImage").src = element.src;
    document.querySelectorAll(".thumbnail").forEach(img => img.classList.remove("selected"));
    element.classList.add("selected");
  }

  function openTab(evt, tabName) {
    // sembunyikan semua tab
    document.querySelectorAll(".tab-content").forEach(tab => tab.classList.remove("active"));
    document.querySelectorAll(".tab").forEach(btn => btn.classList.remove("active"));
    // tampilkan tab yang diklik
    document.getElementById(tabName).classList.add("active");
    evt.currentTarget.classList.add("active");
  }
</script>

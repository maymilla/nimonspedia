<?php
$product_id = $product_id ?? null;  
if (!$product_id || !isset($product)) {
    header('Location: /seller/products');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Produk</title>
<style>

</style>
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
</head>
<body>

<div class="container-input-product">
  <h2>Edit Produk</h2>

  <?php if (!empty($errors)): ?>
    <div style="color:red;">
      <ul>
        <?php foreach($errors as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php elseif (!empty($success)): ?>
    <div style="color:green;">Produk berhasil diperbarui ✅</div>
  <?php endif; ?>

  <form id="productForm" method="POST" enctype="multipart/form-data" action="/seller/products/<?= htmlspecialchars($product_id) ?>">
    <input type="hidden" name="product_id" value="<?= htmlspecialchars($product_id) ?>">
    
    <label>Nama Produk</label>
    <input type="text" name="product_name" maxlength="200" value="<?= htmlspecialchars($product['product_name'] ?? '') ?>">

    <label>Deskripsi</label>
    <div id="editor" style="height:150px;"><?= $product['description'] ?? '' ?></div>
    <textarea name="description" id="hiddenDesc" style="display:none;"></textarea>

    <label>Kategori</label>
    <select name="category">
      <option value="">Pilih Kategori</option>
      <option value="1" <?= ($product['category'] ?? '') == '1' ? 'selected' : '' ?>>Elektronik</option>
      <option value="2" <?= ($product['category'] ?? '') == '2' ? 'selected' : '' ?>>Fashion</option>
      <option value="3" <?= ($product['category'] ?? '') == '3' ? 'selected' : '' ?>>Makanan</option>
    </select>

    <label>Harga</label>
    <input type="number" name="price" min="1000" value="<?= htmlspecialchars($product['price'] ?? '') ?>">

    <label>Stok</label>
    <input type="number" name="stock" min="0" value="<?= htmlspecialchars($product['stock'] ?? '') ?>">

    <label>Foto Produk</label>
    <input type="file" id="fotoInput" name="main_image_path" accept=".jpg,.jpeg,.png,.webp">
    <div class="preview" id="preview">
      <?php if (!empty($product['main_image_path'])): ?>
        <img src="<?= htmlspecialchars($product['main_image_path']) ?>" alt="Current product image">
      <?php endif; ?>
    </div>
    <button type="button" id="changePhoto">Ganti Foto</button>

    <div style="display:flex; gap:10px;">
      <button type="submit" class="save" id="saveBtn">Simpan Perubahan</button>
      <button type="button" class="cancel" onclick="window.location.href='product-management.php'">Batal</button>
    </div>
  </form>
</div>

<div id="toast" class="toast">Produk berhasil diperbarui</div>

<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
const form = document.getElementById('productForm');
const fotoInput = document.getElementById('fotoInput');
const preview = document.getElementById('preview');
const changePhoto = document.getElementById('changePhoto');
const saveBtn = document.getElementById('saveBtn');
const toast = document.getElementById('toast');

// init Quill
const quill = new Quill('#editor', { theme: 'snow' });

fotoInput.addEventListener('change', e => {
  const file = e.target.files[0];
  if (!file) return;
  if (file.size > 2 * 1024 * 1024) {
    alert("Ukuran foto maksimal 2MB");
    fotoInput.value = "";
    return;
  }
  const reader = new FileReader();
  reader.onload = () => {
    preview.innerHTML = `<img src="${reader.result}" alt="Preview">`;
    changePhoto.style.display = "inline-block";
  };
  reader.readAsDataURL(file);
});

changePhoto.addEventListener('click', () => {
  fotoInput.click();
});

form.addEventListener('submit', e => {
  e.preventDefault();
  const product_name = form.product_name.value.trim();
  const price = form.price.value;
  const stock = form.stock.value;
  const category = form.category.value;

  if (!product_name || product_name.length > 200) return alert("Nama produk wajib diisi (max 200)");
  if (category === "") return alert("Kategori wajib dipilih");
  if (price < 1000) return alert("Harga minimal 1000");
  if (stock < 0) return alert("Stok minimal 0");

  document.getElementById('hiddenDesc').value = quill.root.innerHTML;
  saveBtn.disabled = true;
  saveBtn.textContent = "Menyimpan perubahan...";

  form.submit()

});
</script>

</body>
</html>

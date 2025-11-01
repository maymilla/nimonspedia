<?php
$product_id = $product_id ?? null;
if (!$product_id || !isset($product)) {
    header('Location: /seller/products');
    exit;
}


// pastiin array agar gaada warning
$categories = $categories ?? [];
if (!is_array($categories)) $categories = [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Produk</title>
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
    <div style="color:green;">Produk berhasil diperbarui </div>
  <?php endif; ?>

  <form id="productForm" method="POST" enctype="multipart/form-data" action="/seller/products/<?= htmlspecialchars($product_id) ?>">
    <input type="hidden" name="product_id" value="<?= htmlspecialchars($product_id) ?>">

    <label>Nama Produk</label>
    <input type="text" name="product_name" maxlength="200" value="<?= htmlspecialchars($product['product_name'] ?? '') ?>">

    <label>Deskripsi</label>
    <div id="editor" style="height:200px;"></div>
    <textarea name="description" id="hiddenDesc" style="display:none;"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>

    <?php // debug sementara
      error_log("Current category: " . var_export($currentCategory, true));
    ?>
    <label>Kategori</label>
    <select name="category_id" id="categorySelect">
      <option value="">Pilih Kategori</option>
      <?php if (!empty($categories)): ?>
        <?php foreach ($categories as $c): 
          $cid = (string)($c['category_id'] ?? $c['id'] ?? '');
          $cname = $c['name'] ?? ($c['title'] ?? '');
          $sel = ($cid !== '' && $cid === $currentCategory) ? 'selected' : '';
        ?>
          <option value="<?= htmlspecialchars($cid) ?>" <?= $sel ?>><?= htmlspecialchars($cname) ?></option>
        <?php endforeach; ?>
      <?php else: ?>
        <option value="1" <?= $currentCategory === '1' ? 'selected' : '' ?>>Elektronik</option>
        <option value="2" <?= $currentCategory === '2' ? 'selected' : '' ?>>Fashion</option>
        <option value="3" <?= $currentCategory === '3' ? 'selected' : '' ?>>Makanan</option>
      <?php endif; ?>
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

    <div class="actions">
      <button type="submit" class="save" id="saveBtn">Simpan Perubahan</button>
      <button type="button" class="cancel" onclick="window.location.href='/seller/products'">Batal</button>
    </div>
  </form>
</div>

<div id="toast" class="toast">Produk berhasil diperbarui</div>

<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
(function () {
  const form = document.getElementById('productForm');
  const fotoInput = document.getElementById('fotoInput');
  const preview = document.getElementById('preview');
  const changePhoto = document.getElementById('changePhoto');
  const saveBtn = document.getElementById('saveBtn');
  const categorySelect = document.getElementById('categorySelect');
  const hiddenDesc = document.getElementById('hiddenDesc');

  // init Quill
  const quill = new Quill('#editor', { theme: 'snow' });

  // paste initial HTML description into Quill (safe way)
  try {
    const initialHtml = <?= json_encode($product['description'] ?? '') ?>;
    if (initialHtml) {
      quill.clipboard.dangerouslyPasteHTML(initialHtml);
    }
  } catch (err) {
    console.warn('Failed to set initial editor content', err);
  }

  // Image preview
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
    // client-side validation
    const product_name = (form.product_name.value || "").trim();
    const price = Number(form.price.value || 0);
    const stock = Number(form.stock.value || 0);
    const category = categorySelect ? categorySelect.value : "";

    if (!product_name || product_name.length > 200) {
      e.preventDefault();
      return alert("Nama produk wajib diisi (max 200)");
    }
    if (!category) {
      e.preventDefault();
      return alert("Kategori wajib dipilih");
    }
    if (price < 1000) {
      e.preventDefault();
      return alert("Harga minimal 1000");
    }
    if (stock < 0) {
      e.preventDefault();
      return alert("Stok minimal 0");
    }

    // set Quill content ke textarea
    hiddenDesc.value = quill.root.innerHTML || '';
    saveBtn.disabled = true;
    saveBtn.textContent = "Menyimpan perubahan...";

    form.submit()
  });
})();
</script>

</body>
</html>

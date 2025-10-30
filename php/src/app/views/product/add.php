<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $errors = $errors ?? [];

    $product_name = trim($_POST["product_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $category_id = $_POST["category_id"] ?? "";
    $price = $_POST["price"] ?? "";
    $stock = $_POST["stock"] ?? "";
    $main_image_path = $_FILES["main_image_path"] ?? null;

    if ($product_name === "" || $description === "" || $category_id === "" || $price === "" || $stock === "") {
        $errors[] = "Semua field wajib diisi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Produk</title>
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
  .preview img { max-width: 200px; display:block; margin-top:8px; }
</style>
</head>
<body>

<div class="container-input-product">
  <h2>Tambah Produk</h2>

  <?php if (!empty($errors)): ?>
    <div style="color:red;">
      <ul>
        <?php foreach($errors as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php elseif (!empty($success)): ?>
    <div style="color:green;">Produk berhasil ditambahkan</div>
  <?php endif; ?>

  <form id="productForm" method="POST" enctype="multipart/form-data" action="/seller/products/add">
    <label>Nama Produk</label>
    <input type="text" name="product_name" maxlength="200" value="<?= htmlspecialchars($_POST['product_name'] ?? '') ?>">

    <label>Deskripsi</label>
    <div id="editor" style="height:150px;"><?= $_POST['description'] ?? '' ?></div>
    <textarea name="description" id="hiddenDesc" style="display:none;"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>

    <label>Kategori</label>
    <select name="category_id" id="categorySelect">
      <option value="">Pilih Kategori</option>
      <?php
        if (!empty($categories) && is_array($categories)):
          foreach ($categories as $c):
            $sel = (string)($c['category_id'] ?? '') === (string)($_POST['category_id'] ?? '') ? 'selected' : '';
      ?>
        <option value="<?= htmlspecialchars($c['category_id']) ?>" <?= $sel ?>>
          <?= htmlspecialchars($c['name']) ?>
        </option>
      <?php
          endforeach;
        else:
      ?>
        <option value="">(Kategori tidak tersedia)</option>
      <?php endif; ?>
    </select>

    <label>Harga</label>
    <input type="number" name="price" min="1000" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>">

    <label>Stok</label>
    <input type="number" name="stock" min="0" value="<?= htmlspecialchars($_POST['stock'] ?? '') ?>">

    <label>Foto Produk</label>
    <input type="file" id="fotoInput" name="main_image_path" accept=".jpg,.jpeg,.png,.webp">
    <div class="preview" id="preview"></div>
    <button type="button" id="changePhoto" style="display:none;">Ganti Foto</button>

    <div style="display:flex; gap:10px; margin-top:12px;">
      <button type="submit" class="save" id="saveBtn">Simpan</button>
      <button type="button" class="cancel">Batal</button>
    </div>
  </form>
</div>

<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
const form = document.getElementById('productForm');
const fotoInput = document.getElementById('fotoInput');
const preview = document.getElementById('preview');
const changePhoto = document.getElementById('changePhoto');
const saveBtn = document.getElementById('saveBtn');
const categorySelect = document.querySelector("select[name='category_id']");

// init Quill
const quill = new Quill('#editor', { theme: 'snow' });

fotoInput.addEventListener('change', e => {
  const file = e.target.files[0];
  if (!file) return;
  if (file.size > 2 * 1024 * 1024) {
    alert("Ukuran foto maksimal 2MB");
    fotoInput.value = "";
    preview.innerHTML = "";
    changePhoto.style.display = "none";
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

  document.getElementById('hiddenDesc').value = quill.root.innerHTML;
  saveBtn.disabled = true;
  saveBtn.textContent = "Menyimpan...";

  form.submit();
});
</script>
</body>
</html>

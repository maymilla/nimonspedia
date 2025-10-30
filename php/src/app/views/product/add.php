<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $errors = [];

    $product_name = trim($_POST["product_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $category = $_POST["category"] ?? "";
    $price = $_POST["price"] ?? "";
    $stock = $_POST["stock"] ?? "";
    $main_image_path = $_FILES["main_image_path"] ?? null;

    if ($product_name === "" || $description === "" || $category === "" || $price === "" || $stock === "") {
        $errors[] = "Semua field wajib diisi.";
    }
    if (strlen($product_name) > 200) $errors[] = "Nama produk maksimal 200 karakter.";
    if (strlen($description) > 1000) $errors[] = "Deskripsi maksimal 1000 karakter.";
    if (!is_numeric($price) || $price < 1000) $errors[] = "Harga minimal 1000.";
    if (!is_numeric($stock) || $stock < 0) $errors[] = "Stok minimal 0.";

    if ($main_image_path && $main_image_path['error'] === 0) {
        $allowed = ["image/jpeg", "image/png", "image/jpg", "image/webp"];
        if (!in_array($main_image_path["type"], $allowed)) {
            $errors[] = "Tipe file tidak valid (hanya jpg, jpeg, png, webp).";
        }
        if ($main_image_path["size"] > 2 * 1024 * 1024) {
            $errors[] = "Ukuran foto maksimal 2MB.";
        }
    } else {
        $errors[] = "Foto wajib diunggah.";
    }

    if (empty($errors)) {
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Produk</title>
<style>

</style>
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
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
    <input type="text" name="product_name" maxlength="200">

    <label>Deskripsi</label>
    <div id="editor" style="height:150px;"></div>
    <textarea name="description" id="hiddenDesc" style="display:none;"></textarea>

    <label>Kategori</label>
    <select name="category">
      <option value="">Pilih Kategori</option>
        <?php foreach ($category as $c): ?>
          <option value="<?= $c['category_id'] ?>">
            <?= $c['name'] ?>
          </option>
        <?php endforeach; ?>
    </select>

    <input type="hidden" name="category_id" id="categoryInput" value="">

    <label>Harga</label>
    <input type="number" name="price" min="1000">

    <label>Stok</label>
    <input type="number" name="stock" min="0">

    <label>Foto Produk</label>
    <input type="file" id="fotoInput" name="main_image_path" accept=".jpg,.jpeg,.png,.webp">
    <div class="preview" id="preview"></div>
    <button type="button" id="changePhoto" style="display:none;">Ganti Foto</button>

    <div style="display:flex; gap:10px;">
      <button type="submit" class="save" id="saveBtn">Simpan</button>
      <button type="button" class="cancel">Batal</button>
    </div>
  </form>
</div>

<div id="toast" class="toast">Produk berhasil ditambahkan</div>

<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
const form = document.getElementById('productForm');
const fotoInput = document.getElementById('fotoInput');
const preview = document.getElementById('preview');
const changePhoto = document.getElementById('changePhoto');
const saveBtn = document.getElementById('saveBtn');
const toast = document.getElementById('toast');
const categorySelect = form.querySelector("select[name='category']");
const categoryInput = document.getElementById('categoryInput');

// init Quill
const quill = new Quill('#editor', { theme: 'snow' });


categorySelect.addEventListener("change", function () {
  categoryInput.value = this.value; 
});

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
  saveBtn.textContent = "Menyimpan...";

  form.submit();
});
</script>

</body>
</html>

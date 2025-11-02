<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $product_name = trim($_POST['product_name'] ?? '');
  $description  = trim($_POST['description'] ?? '');
  $category_id  = trim($_POST['category_id'] ?? '');
  $price        = $_POST['price'] ?? '';
  $stock        = $_POST['stock'] ?? '';
  $main_image_path = $_FILES['main_image_path'] ?? null;

  if ($product_name === '') {
    $errors[] = "Nama produk wajib diisi.";
  } elseif (strlen($product_name) > 200) {
    $errors[] = "Nama produk maksimal 200 karakter.";
  }

  if (strlen(strip_tags($description)) > 1000) {
    $errors[] = "Deskripsi maksimal 1000 karakter.";
  }

  if ($category_id === '') {
    $errors[] = "Kategori wajib dipilih.";
  }

  if (!is_numeric($price) || $price < 1000) {
    $errors[] = "Harga minimal 1000 dan harus berupa angka.";
  }

  if (!is_numeric($stock) || $stock < 0) {
    $errors[] = "Stok tidak boleh negatif dan harus berupa angka.";
  }

  if ($main_image_path && $main_image_path['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($main_image_path['error'] === UPLOAD_ERR_OK) {
      if ($main_image_path['size'] > 2 * 1024 * 1024) {
        $errors[] = "Ukuran foto maksimal 2MB.";
      }

      $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
      $finfo = finfo_open(FILEINFO_MIME_TYPE);
      $mime_type = finfo_file($finfo, $main_image_path['tmp_name']);
      finfo_close($finfo);

      if (!in_array($mime_type, $allowed_types)) {
        $errors[] = "Format foto harus JPG, JPEG, PNG, atau WEBP.";
      }
    } else {
      $errors[] = "Terjadi kesalahan saat upload foto.";
    }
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
    <div class="char-counter" id="charCounter">0 / 1000 karakter</div>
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
const charCounter = document.getElementById('charCounter');

// init Quill
const quill = new Quill('#editor', { theme: 'snow' });
function updateCharCounter() {
  const text = quill.getText();
  const length = text.trim().length;
  charCounter.textContent = `${length} / 1000 karakter`;
  
  if (length > 1000) {
    charCounter.classList.add('error');
    charCounter.classList.remove('warning');
  } else if (length > 900) {
    charCounter.classList.add('warning');
    charCounter.classList.remove('error');
  } else {
    charCounter.classList.remove('warning', 'error');
  }
}

quill.on('text-change', updateCharCounter);
updateCharCounter();

fotoInput.addEventListener('change', e => {
  const file = e.target.files[0];
  if (!file) return;
  if (e.target.files.length > 1) {
    alert("Hanya boleh upload 1 foto");
    fotoInput.value = "";
    preview.innerHTML = "";
    changePhoto.style.display = "none";
    return;
  }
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
  const description = quill.getText().trim();

  if (!product_name || product_name.length > 200) {
    e.preventDefault();
    return alert("Nama produk wajib diisi (max 200)");
  }
  if (description.length > 1000) {
    e.preventDefault();
    return alert("Deskripsi maksimal 1000 karakter");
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
  const file = fotoInput.files[0];
  if (file) {
    if (file.size > 2 * 1024 * 1024) {
      e.preventDefault();
      return alert("Ukuran foto maksimal 2MB");
    }
  }

  document.getElementById('hiddenDesc').value = quill.root.innerHTML;
  saveBtn.disabled = true;
  saveBtn.textContent = "Menyimpan...";

  form.submit();
});
</script>
</body>
</html>

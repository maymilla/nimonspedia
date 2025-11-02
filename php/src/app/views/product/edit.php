<?php
$product_id = $product_id ?? null;
if (!$product_id || !isset($product)) {
    header('Location: /seller/products');
    exit;
}

// pastiin array agar gaada warning
$categories = $categories ?? [];
if (!is_array($categories)) $categories = [];

$errors = $errors ?? [];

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

      // Check if temp file exists before validating
      if (isset($main_image_path['tmp_name']) && file_exists($main_image_path['tmp_name'])) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $main_image_path['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime_type, $allowed_types)) {
          $errors[] = "Format foto harus JPG, JPEG, PNG, atau WEBP.";
        }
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
<title>Edit Produk</title>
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
    <div class="char-counter" id="charCounter">0 / 1000 karakter</div>
    <textarea name="description" id="hiddenDesc" style="display:none;"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>

    <label>Kategori</label>
    <select name="category_id" id="categorySelect">
      <option value="">Pilih Kategori</option>
      <?php if (!empty($categories)): ?>
        <?php foreach ($categories as $c): 
          $cid = (int)($c['category_id'] ?? $c['id'] ?? '');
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
      <button type="button" class="cancel" onclick="window.location.href='/productmanagement'">Batal</button>
    </div>
  </form>
</div>

<div id="confirmModal" class="edit-modal">
  <div class="edit-modal-content">
    <h3>Konfirmasi Perubahan</h3>
    <p>Apakah kamu yakin ingin menyimpan perubahan produk ini?</p>
    <div class="edit-modal-actions">
      <button id="confirmYes" class="edit-btn-yes">Ya, Simpan</button>
      <button id="confirmNo" class="edit-btn-no">Batal</button>
    </div>
  </div>
</div>

<div id="loadingOverlay" class="edit-loading-overlay">
  <div class="edit-spinner"></div>
  <p>Menyimpan perubahan...</p>
</div>

<?php if(!empty($redirect_after)): ?>
<script>
  setTimeout(() => {
    window.location.href = '<?= $redirect_after ?>';
  }, <?= $redirect_delay ?? 1500 ?>);
</script>
<?php endif; ?>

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
  const charCounter = document.getElementById('charCounter');

  // init Quill
  const quill = new Quill('#editor', { theme: 'snow' });

  try {
    const initialHtml = <?= json_encode($product['description'] ?? '') ?>;
    if (initialHtml) {
      quill.clipboard.dangerouslyPasteHTML(initialHtml);
    }
  } catch (err) {
    console.warn('Failed to set initial editor content', err);
  }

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

  // Image preview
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
    e.preventDefault(); // cegah submit langsung

    // validasi client-side
    const product_name = (form.product_name.value || "").trim();
    const price = Number(form.price.value || 0);
    const stock = Number(form.stock.value || 0);
    const category = categorySelect ? categorySelect.value : "";
    const description = quill.getText().trim();

    if (!product_name || product_name.length > 200) {
      return alert("Nama produk wajib diisi (max 200)");
    }
    if (description.length > 1000) {
      return alert("Deskripsi maksimal 1000 karakter");
    }
    if (!category) {
      return alert("Kategori wajib dipilih");
    }
    if (price < 1000) {
      return alert("Harga minimal 1000");
    }
    if (stock < 0) {
      return alert("Stok minimal 0");
    }
    const file = fotoInput.files[0];
    if (file && file.size > 2 * 1024 * 1024) {
      return alert("Ukuran foto maksimal 2MB");
    }

    const modal = document.getElementById('confirmModal');
    modal.classList.add('show');

    const yesBtn = document.getElementById('confirmYes');
    const noBtn = document.getElementById('confirmNo');

    yesBtn.onclick = () => {
      modal.classList.remove('show');
      hiddenDesc.value = quill.root.innerHTML || '';
      const loadingOverlay = document.getElementById('loadingOverlay');
      loadingOverlay.classList.add('show');

      saveBtn.disabled = true;
      saveBtn.textContent = "Menyimpan...";

      setTimeout(() => {
        form.submit();
      }, 500);
    };

    noBtn.onclick = () => {
      modal.classList.remove('show');
    };
  });
  
})();
</script>

</body>
</html>

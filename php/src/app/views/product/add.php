<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $errors = [];

    $nama = trim($_POST["nama"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");
    $kategori = $_POST["kategori"] ?? "";
    $harga = $_POST["harga"] ?? "";
    $stok = $_POST["stok"] ?? "";
    $foto = $_FILES["foto"] ?? null;

    if ($nama === "" || $deskripsi === "" || $kategori === "" || $harga === "" || $stok === "") {
        $errors[] = "Semua field wajib diisi.";
    }
    if (strlen($nama) > 200) $errors[] = "Nama produk maksimal 200 karakter.";
    if (strlen($deskripsi) > 1000) $errors[] = "Deskripsi maksimal 1000 karakter.";
    if (!is_numeric($harga) || $harga < 1000) $errors[] = "Harga minimal 1000.";
    if (!is_numeric($stok) || $stok < 0) $errors[] = "Stok minimal 0.";

    if ($foto && $foto['error'] === 0) {
        $allowed = ["image/jpeg", "image/png", "image/jpg", "image/webp"];
        if (!in_array($foto["type"], $allowed)) {
            $errors[] = "Tipe file tidak valid (hanya jpg, jpeg, png, webp).";
        }
        if ($foto["size"] > 2 * 1024 * 1024) {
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
body {
  font-family: "Poppins", sans-serif;
  background: #f9f9f9;
  margin: 0;
  padding: 20px;
}

.container {
  max-width: 700px;
  background: #fff;
  margin: auto;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

h2 {
  margin-top: 0;
}

form {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

input[type="text"],
input[type="number"],
select,
textarea {
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 6px;
  font-size: 14px;
}

input[type="file"] {
  border: none;
}

button {
  padding: 10px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 15px;
}

button.save {
  background: #007bff;
  color: #fff;
}

button.cancel {
  background: #ccc;
}

button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.preview {
  margin-top: 10px;
  text-align: center;
}

.preview img {
  max-width: 200px;
  border-radius: 8px;
}

.toast {
  display: none;
  position: fixed;
  bottom: 30px;
  right: 30px;
  background: #4CAF50;
  color: white;
  padding: 15px 25px;
  border-radius: 6px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.2);
}

.toast.show {
  display: block;
}
</style>
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
</head>
<body>

<div class="container">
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
    <div style="color:green;">Produk berhasil ditambahkan ✅</div>
  <?php endif; ?>

  <form id="productForm" method="POST" enctype="multipart/form-data">
    <label>Nama Produk</label>
    <input type="text" name="nama" maxlength="200">

    <label>Deskripsi</label>
    <div id="editor" style="height:150px;"></div>
    <textarea name="deskripsi" id="hiddenDesc" style="display:none;"></textarea>

    <label>Kategori</label>
    <select name="kategori">
      <option value="">Pilih Kategori</option>
      <option value="1">Elektronik</option>
      <option value="2">Fashion</option>
      <option value="3">Makanan</option>
    </select>

    <label>Harga</label>
    <input type="number" name="harga" min="1000">

    <label>Stok</label>
    <input type="number" name="stok" min="0">

    <label>Foto Produk</label>
    <input type="file" id="fotoInput" name="foto" accept=".jpg,.jpeg,.png,.webp">
    <div class="preview" id="preview"></div>
    <button type="button" id="changePhoto" style="display:none;">Ganti Foto</button>

    <div style="display:flex; gap:10px;">
      <button type="submit" class="save" id="saveBtn">Simpan</button>
      <button type="button" class="cancel" onclick="window.location.href='product-management.php'">Batal</button>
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
  const nama = form.nama.value.trim();
  const harga = form.harga.value;
  const stok = form.stok.value;
  const kategori = form.kategori.value;

  if (!nama || nama.length > 200) return alert("Nama produk wajib diisi (max 200)");
  if (kategori === "") return alert("Kategori wajib dipilih");
  if (harga < 1000) return alert("Harga minimal 1000");
  if (stok < 0) return alert("Stok minimal 0");

  document.getElementById('hiddenDesc').value = quill.root.innerHTML;
  saveBtn.disabled = true;
  saveBtn.textContent = "Menyimpan...";

  setTimeout(() => {
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
    form.submit();
  }, 1000);
});
</script>

</body>
</html>

<?php
if (!function_exists('h')) {
    function h($s) {
        return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    }
}


$currentCategory = isset($currentCategory) ? (string)$currentCategory : (string)($_GET['category'] ?? '');

$store = (is_array($store) ? $store : []);
$store['store_name'] = $store['store_name'] ?? 'Nama Toko';
$store['store_description'] = $store['store_description'] ?? 'Deskripsi singkat toko...';

if (!isset($products)) {
    $products = [];
    for ($i = 1; $i <= 123; $i++) {
        $products[] = [
            'id' => $i,
            'product_name' => "Produk $i",
            'price' => rand(10000, 500000),
            'stock' => rand(0, 50),
            'store_name' => "Toko " . (($i % 6) + 1),
            'category_name' => ($i % 3 == 0) ? 'electronics' : (($i % 3 == 1) ? 'fashion' : 'home'),
            'main_image_path' => "/assets/images/p$i.jpg",
        ];
    }
}


function get_param($key, $default = null) {
    if (!isset($_GET[$key])) return $default;
    $v = $_GET[$key];
    if (is_string($v)) $v = trim($v);
    return $v === '' ? $default : $v;
}

$q = (string) get_param('q', '');
$category = (string) get_param('category', '');
$min_price = get_param('min_price', null);
$max_price = get_param('max_price', null);
$sort = (string) get_param('sort', '');
$page = (int) max(1, (int) get_param('page', 1));
$perPage = (int) max(1, (int) get_param('per_page', 15));
$ajax = get_param('ajax', null) !== null;

$min_price = is_numeric($min_price) ? (float) $min_price : null;
$max_price = is_numeric($max_price) ? (float) $max_price : null;

$filtered = array_filter($products, function($p) use ($q, $category, $min_price, $max_price) {
    if ($q !== '') {
        $hay = mb_strtolower($p['product_name'] . ' ' . ($p['store_name'] ?? ''), 'UTF-8');
        if (mb_strpos($hay, mb_strtolower($q,'UTF-8')) === false) return false;
    }
    if ($category !== '' && isset($p['category_id'])) {
        if ((int)$p['category_id'] !== (int)$category) return false;
        
    }
    if ($min_price !== null && isset($p['price'])) {
        if ((float)$p['price'] < $min_price) return false;
    }
    if ($max_price !== null && isset($p['price'])) {
        if ((float)$p['price'] > $max_price) return false;
    }
    return true;
});

if ($sort) {
    usort($filtered, function($a, $b) use ($sort) {
        switch ($sort) {
            case 'price_asc': return $a['price'] <=> $b['price'];
            case 'price_desc': return $b['price'] <=> $a['price'];
            default: return 0;
        }
    });
}

$totalProducts = count($filtered);
$totalPages = (int) max(1, ceil($totalProducts / $perPage));
$page = min($page, $totalPages);
$start = ($page - 1) * $perPage;
$paged = array_slice(array_values($filtered), $start, $perPage);


if ($ajax) {
    $cardsHtml = '';
    foreach ($paged as $p) {
        $id = htmlspecialchars($p['product_id'] ?? '');
        $image = htmlspecialchars('/public/assets/images/products/' .$p['main_image_path'] ?? '');
        $name = htmlspecialchars($p['product_name'] ?? '');
        $price = htmlspecialchars($p['price'] ?? 0);
        $stock = htmlspecialchars($p['stock'] ?? 0);
        $store = htmlspecialchars($p['store_name'] ?? '');
        $category = $p['category_name'] ?? '';

        ob_start();
        include(__DIR__ . '/../components/productCard.php');
        $cardsHtml .= ob_get_clean();
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'html' => $cardsHtml,          
        'total' => $totalProducts,
        'page' => $page,
        'perPage' => $perPage,
        'totalPages' => $totalPages,
    ], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($title ?? 'Store') ?></title>
</head>
<body>
  <div class="detail-store-header">    
    <div class="store-info">
      <?php
        // Build the correct store logo path
        $storeLogoFile = $store['store_logo_path'] ?? '';
        if (!empty($storeLogoFile)) {
            $storeLogoPath = '/public/assets/images/stores/' . $storeLogoFile;
        } else {
            $storeLogoPath = '/public/assets/images/tes.jpg';
        }
      ?>
      <img
        src="<?php echo htmlspecialchars($storeLogoPath); ?>"
        alt="Logo Toko"
        class="detail-store-logo"
      />
      <h1><?= htmlspecialchars($store['store_name'] ?? "Nama Toko") ?></h1>
      <p><?= htmlspecialchars($store['store_description'] ?? 'Deskripsi singkat toko...') ?></p>
    </div>
  </div>

  <div class="discover-container">
    <div class="discover-filters" role="region" aria-label="Filter produk">
    <input type="search" id="q" placeholder="Cari dalam toko ini…"> 
    <div class="discover-filter-row">
      <select id="category">
        <option value="">Semua Kategori</option>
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
      <input type="number" id="min_price" placeholder="Min harga" min="0" value="<?= h($min_price ?? '') ?>" />
      <input type="number" id="max_price" placeholder="Max harga" min="0" value="<?= h($max_price ?? '') ?>" />
      <select id="sort">
        <option value="newest">Terbaru</option>
        <option value="price_asc">Harga: Rendah ke Tinggi</option>
        <option value="price_desc">Harga: Tinggi ke Rendah</option>
      </select>
      <button id="clear" class="btn">Reset</button>
    </div>
  </div>

  <div id="product-container" class="product-container">
    <div id="product-list" class="product-list">
      <?php

        $perPage = 18;
        $totalProducts = count($products);
        $totalPages = ceil($totalProducts / $perPage);
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $page = max(1, min($totalPages, $page));
        $start = ($page - 1) * $perPage;

        $pagedProducts = array_slice($products, $start, $perPage);

        foreach ($pagedProducts as $p) {
        $id = htmlspecialchars($p['product_id'] ?? '');
        $image = htmlspecialchars('/public/assets/images/products/' . $p['main_image_path'] ?? '');
        $name = htmlspecialchars($p['product_name'] ?? '');
        $price = htmlspecialchars($p['price']?? 0);
        $stock = htmlspecialchars($p['stock']?? 0);
        $store = htmlspecialchars($p['store_name'] ?? '');
        $category = $p['category_name'] ?? '';

        include(__DIR__ . '/../components/productCard.php');
      }
      ?>
    </div>
  </div>

  <div id="pagination" class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
      <button onclick="window.location.href='?page=<?= $i ?>'" class="<?= $i == $page ? 'active' : '' ?>">
        <?= $i ?>
      </button>
    <?php endfor; ?>
  </div>

  <script>
    const API_URL = location.pathname;
    const perPage = <?= (int)$perPage ?>;

    function qs(obj) { return new URLSearchParams(obj).toString(); }
    function xhrGet(url, onSuccess, onError) {
      const xhr = new XMLHttpRequest();
      xhr.open('GET', url, true);
      xhr.onreadystatechange = function() {
        if (xhr.readyState !== 4) return;
        if (xhr.status >= 200 && xhr.status < 300) {
          try {
            const json = (xhr.responseType === 'json') ? xhr.response : JSON.parse(xhr.responseText);
            onSuccess(json);
          } catch (e) { onError(e); }
        } else onError(new Error('HTTP ' + xhr.status));
      };
      try { xhr.responseType = 'json'; } catch (e) {}
      xhr.send();
    }

    function loadProducts(params = {}) {
      params.per_page = perPage;
      params.ajax = 1;
      const url = API_URL + '?' + qs(params);

      document.getElementById('product-list').innerHTML = '<p>Memuat...</p>';
      document.getElementById('pagination').innerHTML = '';

      xhrGet(url, function(data) {
        document.getElementById('product-list').innerHTML = data.html || '<p>Tidak ada produk.</p>';
        const totalPages = data.totalPages || 1;
        const page = data.page || 1;
        renderPagination(page, totalPages);
        updateUrl(params, page);
      }, function(err) {
        console.error(err);
        document.getElementById('product-list').innerHTML = '<p>Gagal memuat data.</p>';
      });
    }

    function renderPagination(current, total) {
      const container = document.getElementById('pagination');
      container.innerHTML = '';
      function makeBtn(i, label = null) {
        const btn = document.createElement('button');
        btn.className = 'btn';
        btn.textContent = label ?? i;
        if (i === current) btn.classList.add('active');
        btn.addEventListener('click', () => applyFilters({ page: i }));
        return btn;
      }
      if (current > 1) container.appendChild(makeBtn(current - 1, 'Prev'));
      const start = Math.max(1, current - 2);
      const end = Math.min(total, current + 2);
      for (let i = start; i <= end; i++) container.appendChild(makeBtn(i));
      if (current < total) container.appendChild(makeBtn(current + 1, 'Next'));
    }

    const inputQ = document.getElementById('q');
    const selCategory = document.getElementById('category');
    const inputMin = document.getElementById('min_price');
    const inputMax = document.getElementById('max_price');
    const selSort = document.getElementById('sort');

    function gatherParams(overrides = {}) {
      const p = {
        q: inputQ.value.trim(),
        category: selCategory.value,
        min_price: inputMin.value,
        max_price: inputMax.value,
        sort: selSort.value,
        page: overrides.page ?? 1
      };
      Object.keys(p).forEach(k => { if (p[k] === '' || p[k] === null || typeof p[k] === 'undefined') delete p[k]; });
      return p;
    }
    function applyFilters(overrides = {}) {
      const p = gatherParams(overrides);
      loadProducts(p);
    }

    function debounce(fn, wait = 300) {
      let t;
      return (...args) => {
        clearTimeout(t);
        t = setTimeout(() => fn(...args), wait);
      };
    }
    const debouncedApply = debounce(() => applyFilters({ page: 1 }), 400);

    document.getElementById('clear').addEventListener('click', () => {
      inputQ.value = '';
      selCategory.value = '';
      inputMin.value = '';
      inputMax.value = '';
      selSort.value = '';
      applyFilters({ page: 1 });
    });
    inputQ.addEventListener('input', debouncedApply);
    selCategory.addEventListener('change', () => applyFilters({ page: 1 }));
    inputMin.addEventListener('change', () => applyFilters({ page: 1 }));
    inputMax.addEventListener('change', () => applyFilters({ page: 1 }));
    selSort.addEventListener('change', () => applyFilters({ page: 1 }));

    function updateUrl(params, page) {
      const url = new URL(window.location.href);
      Object.keys(params).forEach(k => {
        if (k === 'ajax' || k === 'per_page') return;
        if (params[k] !== undefined) url.searchParams.set(k, params[k]);
      });
      url.searchParams.set('page', page || 1);
      history.replaceState(null, '', url);
    }

    function initFromUrl() {
      const u = new URL(window.location.href);
      if (u.searchParams.get('q')) inputQ.value = u.searchParams.get('q');
      if (u.searchParams.get('category')) selCategory.value = u.searchParams.get('category');
      if (u.searchParams.get('min_price')) inputMin.value = u.searchParams.get('min_price');
      if (u.searchParams.get('max_price')) inputMax.value = u.searchParams.get('max_price');
      if (u.searchParams.get('sort')) selSort.value = u.searchParams.get('sort');
      applyFilters({ page: u.searchParams.get('page') ? Number(u.searchParams.get('page')) : 1 });
    }
    initFromUrl();
    </script>

</body>
</html>

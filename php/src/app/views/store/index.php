<?php
include_once __DIR__ . '/../components/skeleton.php';

if (!function_exists('h')) {
    function h($s) {
        return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    }
}

function build_query_string($params) {
  $filtered = array_filter($params, function($v) {
    return $v !== '' && $v !== null;
  });
  return http_build_query($filtered);
}

function get_param($key, $default = null) {
  if (!isset($_GET[$key])) return $default;
  $v = $_GET[$key];
  if (is_string($v)) $v = trim($v);
  return $v === '' ? $default : $v;
}

$q = (string) get_param('q', '');
$currentFilters = $filters ?? [];
$paginationData = $pagination ?? ['page' => 1, 'perPage' => 18, 'totalPages' => 1, 'totalProducts' => 0];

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

  <div class="discover-filters" role="region" aria-label="Filter produk">
    
    <form method="GET" action="/store/<?= h($store['store_id']) ?>"class="discover-filter-row">
      <input 
        type="text" 
        name="q" 
        id="q" 
        placeholder="Cari produk..." 
        value="<?= h($q) ?>" 
        autocomplete="off"
      />

      <div class="discover-filter-row">
        <select name="category" id="category">
          <option value="">Semua Kategori</option>
          <?php foreach ($categories as $cat): ?>
            <option 
              value="<?= h($cat['category_id']) ?>" 
              <?= ($currentFilters['category'] ?? '') == $cat['category_id'] ? 'selected' : '' ?>
            >
              <?= h($cat['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        
        <input 
          type="number" 
          name="min_price" 
          id="min_price" 
          placeholder="Min harga" 
          min="0" 
          value="<?= h($currentFilters['min_price'] ?? '') ?>" 
        />
        
        <input 
          type="number" 
          name="max_price" 
          id="max_price" 
          placeholder="Max harga" 
          min="0" 
          value="<?= h($currentFilters['max_price'] ?? '') ?>" 
        />
        
        <select name="sort" id="sort">
          <option value="">Urutkan</option>
          <option value="price_asc" <?= ($currentFilters['sort'] ?? '') === 'price_asc' ? 'selected' : '' ?>>
            Harga: Rendah ke Tinggi
          </option>
          <option value="price_desc" <?= ($currentFilters['sort'] ?? '') === 'price_desc' ? 'selected' : '' ?>>
            Harga: Tinggi ke Rendah
          </option>
        </select>

        <button action="/store/<?= h($store['store_id']) ?>" class="btn">Reset</button>
      </div>
      
      <input type="hidden" name="per_page" value="<?= h($paginationData['perPage']) ?>">
    </form>
  </div>

  <div id="product-list" class="product-list" aria-live="polite">
      <?php if (empty($products)): ?>
        <p id="no-results">Tidak ada produk ditemukan.</p>
      <?php else: ?>
        <?php foreach ($products as $p): ?>
          <?php 
            $id = htmlspecialchars($p['product_id'] ?? '');
            $image = htmlspecialchars('/public/assets/images/products/' . $p['main_image_path'] ?? '');
            $name = htmlspecialchars($p['product_name'] ?? '');
            $price = htmlspecialchars($p['price'] ?? 0);
            $stock = htmlspecialchars($p['stock'] ?? 0);
            $storeName = htmlspecialchars($p['store_name'] ?? '');
            $category = $p['category_name'] ?? '';
            $storeId = htmlspecialchars($p['store_id'] ?? '');
            
            include(__DIR__ . '/../components/productCard.php'); 
          ?>
        <?php endforeach; ?>
      <?php endif; ?>

      <div id="skeleton-loader" class="product-list" style="display:none;">
        <?php for ($i = 0; $i < 18; $i++): ?>
          <div class="product-card">
            <?php skeleton("100%", "180px", "12px"); ?>
            <div style="margin:8px;">
              <?php skeleton("80%", "1rem"); ?>
            </div>
            <div style="margin:8px;">
              <?php skeleton("60%", "0.8rem"); ?>
            </div>
            <div style="margin:8px;">
              <?php skeleton("40%", "1rem"); ?>
            </div>
          </div>
        <?php endfor; ?>
      </div>
    </div>

  <div class="pagination" aria-label="Pagination">
    <?php
      $page = $paginationData['page'];
      $totalPages = $paginationData['totalPages'];
      $baseParams = [
          'q' => $q,
          'category' => $currentFilters['category'] ?? '',
          'min_price' => $currentFilters['min_price'] ?? '',
          'max_price' => $currentFilters['max_price'] ?? '',
          'sort' => $currentFilters['sort'] ?? '',
          'per_page' => $paginationData['perPage'],
      ];
      error_log('DEBUG TYPE STORE: ' . gettype($store));
      error_log("DEBUG LINE 187 - Value: " . print_r($products, true));

      $baseUrl = '/store/' . h($store['store_id']);
      
      if ($page > 1):
          $prevParams = array_merge($baseParams, ['page' => $page - 1]);
          $prevUrl = $baseUrl . '?' . build_query_string($prevParams);
    ?>
        <button onclick="location.href='<?= h($prevUrl) ?>'" class="btn">← Prev</button>
    <?php endif; ?>
      
    <?php
    $start = max(1, $page - 2);
    $end = min($totalPages, $page + 2);
    
    if ($start > 1):
        $firstParams = array_merge($baseParams, ['page' => 1]);
        $firstUrl = $baseUrl . '?' . build_query_string($firstParams);
    ?>
      <button onclick="location.href='<?= h($firstUrl) ?>'" class="btn">1</button>
      <?php if ($start > 2): ?>
        <span class="btn disabled">...</span>
      <?php endif; ?>
    <?php endif; ?>
    
    <?php for ($i = $start; $i <= $end; $i++):
        $pageParams = array_merge($baseParams, ['page' => $i]);
        $pageUrl = $baseUrl . '?' . build_query_string($pageParams);
    ?>
      <button onclick="location.href='<?= h($pageUrl) ?>'" class="btn <?= $i === $page ? 'active' : '' ?>">
        <?= $i ?>
      </button>
    <?php endfor; ?>
    
    <?php
    if ($end < $totalPages):
        if ($end < $totalPages - 1): ?>
          <span class="btn disabled">...</span>
        <?php endif;
        $lastParams = array_merge($baseParams, ['page' => $totalPages]);
        $lastUrl = $baseUrl . '?' . build_query_string($lastParams);
    ?>
      <button onclick="location.href='<?= h($lastUrl) ?>'" class="btn"><?= $totalPages ?></button>
    <?php endif; ?>
    
    <?php if ($page < $totalPages):
        $nextParams = array_merge($baseParams, ['page' => $page + 1]);
        $nextUrl = '/store?' . build_query_string($nextParams);
    ?>
      <button onclick="location.href='<?= h($nextUrl) ?>'" class="btn">Next →</button>
    <?php endif; ?>
  </div>

<script>
const form = document.querySelector('form.discover-filter-row');
const productList = document.getElementById('product-list');
const skeletonTemplate = document.getElementById('skeleton-loader')?.innerHTML || '';
const debounce = (fn, wait) => {
  let t;
  return (...a) => {
    clearTimeout(t);
    t = setTimeout(() => fn(...a), wait);
  };
};

async function fetchDiscoverAjax(params) {
  try {
    if (skeletonTemplate) {
      productList.innerHTML = skeletonTemplate;
    }

    const url = '/store?ajax=1&' + new URLSearchParams(params).toString();
    const res = await fetch(url, { credentials: 'same-origin' });
    if (!res.ok) throw new Error('Network response was not ok');

    const data = await res.json();

    productList.innerHTML = data.html || '<p id="no-results">Tidak ada produk ditemukan.</p>';

    const totalCountEl = document.getElementById('total-count');
    if (totalCountEl && data.total !== undefined) {
      totalCountEl.textContent = data.total;
    }

  } catch (err) {
    console.error('Fetch store AJAX error', err);
    form.removeEventListener('submit', onSubmit);
    form.submit();
  }
}

function collectFormParams() {
  const formData = new FormData(form);
  if (formData.has('page')) formData.set('page', '1');
  const params = {};
  for (const [k, v] of formData.entries()) {
    if (v !== '' && v !== null) params[k] = v;
  }
  return params;
}

const debouncedFetch = debounce(() => {
  const params = collectFormParams();
  fetchDiscoverAjax(params);
}, 500);

async function onSubmit(e) {
  e.preventDefault();
  const params = collectFormParams();
  await fetchDiscoverAjax(params);
}

if (form) {
  form.addEventListener('submit', onSubmit);

  const searchInput = document.getElementById('q');
  if (searchInput) {
    searchInput.addEventListener('input', debouncedFetch);

    searchInput.addEventListener('keypress', (ev) => {
      if (ev.key === 'Enter') {
        ev.preventDefault();
        onSubmit(ev);
      }
    });
  }

  ['category','sort'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('change', () => onSubmit(new Event('submit')));
  });

  ['min_price','max_price'].forEach(id => {
    const el = document.getElementById(id);
    if (el) {
      el.addEventListener('input', debounce(() => onSubmit(new Event('submit')), 500));
    }
  });
}
</script>

</body>
</html>
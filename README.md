## Requirements

### Software Requirements:
- Docker Desktop
- Docker Compose
- Git

## Cara Instalasi

### 1. Clone Repository
```bash
git clone <repository-url>
cd milestone-1-tugas-besar-if-3110-web-based-development-k02-10
```

### 2. Setup Environment Variables
```bash
cp .env.example .env
```
### 3. Build dan Jalankan Docker Containers
```bash
# Build dan start semua services
docker-compose up --build

# Atau jalankan di background
docker-compose up --build -d
```

Database akan otomatis dibuat saat pertama kali menjalankan Docker. Schema mencakup:

Akses aplikasi melalui browser:
- **Aplikasi Web**: http://localhost:8080

## Cara Menjalankan Server

### Development Mode
```bash
# Start semua services
docker-compose up

# Start dalam mode detached (background)
docker-compose up -d

# Lihat logs
docker-compose logs -f

# Stop services
docker-compose down
```

### Production Mode
```bash
# Build dan jalankan untuk production
docker-compose -f docker-compose.yml up --build -d
```

### Troubleshooting Docker
```bash
# Restart containers
docker-compose restart

# Rebuild containers (jika ada perubahan kode)
docker-compose up --build

# Hapus dan rebuild semua
docker-compose down
docker-compose up --build

# Akses container PHP untuk debugging
docker exec -it nimonspedia_php bash
```


## Panduan Development

### 1. Struktur Project
```
php/
├── src/
│   ├── index.php                 # Entry point
│   ├── .htaccess                 # Apache rewrite rules
│   ├── app/
│   │   ├── controllers/          # Controller classes
│   │   ├── models/               # Model classes
│   │   ├── views/                # View templates
│   │   ├── core/                 # Core classes (BaseController, dll)
│   │   └── utils/                # Helper functions
│   ├── config/
│   │   ├── autoload.php          # Autoloader
│   │   ├── database.php          # Database connection
│   │   └── routes.php            # Route definitions
│   └── public/
│       ├── css/                  # CSS files
│       ├── js/                   # JavaScript files
│       └── uploads/              # Upload directory
```

### 2. Routing System
Routes didefinisikan di `config/routes.php`. Contoh:
```php
$this->get('/products', 'ProductController@index');
$this->post('/login', 'AuthController@login');
$this->get('/products/{id}', 'ProductController@show');
```

### 3. Controller Structure
```php
<?php
class ProductController extends BaseController {
    public function index() {
        // Get data
        $products = /* query database */;
        
        // Pass to view
        // 'products/index' artinya di file src/app/views/products/index.php
        $this->render('products/index', [
                'title' => 'Products - Nimonspedia',
                'hideNavbar' => false, 
                'products' => $products
            ]);
    }
}
```

### 4. Database Access
```php
// Di controller
$stmt = $this->db->query("SELECT * FROM Product WHERE price > ?", [100000]);
$products = $stmt->fetchAll();
```

### 5. View System
```php
// Di view file
<?php foreach ($products as $product): ?>
    <div class="product-card">
        <h3><?= escape($product['product_name']) ?></h3>
        <p><?= formatCurrency($product['price']) ?></p>
    </div>
<?php endforeach; ?>
```
## Additional Team Development Notes:
- All code changes auto-reload (no container restart needed)
- Database persists between restarts
- Use `$this->render('view/name', $data)` in controllers
- Database: `$this->db->query($sql, $params)`

## Best Practices

### 1. Security
- Selalu gunakan `escape()` untuk output
- Validasi input di server-side
- Gunakan prepared statements
- Implement CSRF protection

### 2. Code Organization
- Ikuti pola MVC
- Gunakan meaningful naming
- Pisahkan logic dari presentation
- Buat helper functions untuk code reuse

### 3. Database
- Gunakan foreign keys
- Implement soft deletes untuk data penting
- Index untuk kolom yang sering di-query
- Batch operations untuk performance

### 4. Frontend
- Responsive design (min. 1280x768 dan 400x800)
- Loading indicators untuk UX
- Error handling yang user-friendly
- Debouncing untuk search
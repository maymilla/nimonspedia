<div align="center">
    <h1>Nimonspedia</h1>
    <h2>Milestone 1 Tugas Besar IF3110 Pengembangan Aplikasi Web</h2>

<img src="https://img.shields.io/badge/os-windows%20%7C%20apple%20%7C%20linux-lightgrey?logo=linux&logoColor=white" alt="OS">
<img src="https://img.shields.io/badge/php%2B-red?logo=php&logoColor=white" alt="Python">
<img src="https://img.shields.io/badge/JavaScript%2B-blue?logo=javascript&logoColor=white" alt="Javascript">
<img src="https://img.shields.io/badge/CSS%2B-yellow?logo=CSS&logoColor=white" alt="CSS">

<img src="https://img.shields.io/badge/PostgreSQL-blueviolet?logo=postgresql&logoColor=white" alt="PostgreSQL">
<img src="https://img.shields.io/badge/AJAX-supported-darkblue?logo=ajax&logoColor=white" alt="AJAX">

</div>
## Deskripsi Program
Nimonspedia adalah platform e-commerce berbasis web yang menyediakan fitur lengkap untuk pembeli dan penjual. Sistem ini mendukung autentikasi pengguna, manajemen profil, manajemen produk, keranjang belanja, checkout, dan riwayat transaksi. Platform ini dirancang dengan fokus pada keamanan, responsivitas, dan pengalaman pengguna yang optimal.

### Untuk Buyer

- Autentikasi dan manajemen profil.
- Top-up dan pengecekan balance.
- Product discovery dengan search, filter kategori, dan rentang harga.
- Detail produk lengkap, termasuk informasi toko penjual.
- Keranjang belanja yang persisten, dengan fitur add/remove/update quantity**.
- Checkout dengan validasi stok dan balance, serta status order yang terintegrasi.
- Riwayat pesanan lengkap dengan tracking status dan refund otomatis untuk order yang ditolak.
- Konfirmasi penerimaan barang dari status.

### Untuk Seller
- Autentikasi dan manajemen profil serta toko.
- Manajemen produk: tambah, edit, dan delete.
- Order management dengan approve/reject, pengaturan delivery time, dan tracking status.
- Balance toko bertambah otomatis ketika order berhasil diterima buyer.
- Dashboard dengan overview performa toko.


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

## Tangkapan Layar
### Preview Halaman Nimonspedia

| Halaman                      | Tangkapan Layar |
|------------------------------|--------------------|
| Login (Buyer & Seller)       | <img width="1890" height="992" alt="Screenshot 2025-11-02 211947" src="https://github.com/user-attachments/assets/0701ef42-c4cc-469b-b123-271c93d164d4" />
 |
| Register (Buyer & Seller)    | <img width="1888" height="985" alt="Screenshot 2025-11-02 212244" src="https://github.com/user-attachments/assets/3cf2999f-ce23-489c-bca6-4cb0230fd3b4" />
 |
| Product Discovery / Home     | <img width="1890" height="988" alt="Screenshot 2025-11-02 212457" src="https://github.com/user-attachments/assets/394faebf-b696-45fd-910e-a2a13614f4ec" />
 |
| Detail Produk (Buyer)        | <img width="1919" height="985" alt="Screenshot 2025-11-02 213801" src="https://github.com/user-attachments/assets/00eb25cd-5899-483a-b011-8e4798286ecf" />
 |
| Detail Store (Buyer)         | <img width="1886" height="992" alt="Screenshot 2025-11-02 220340" src="https://github.com/user-attachments/assets/2dee282c-a835-4b5f-89c6-57d8cfe83a9e" />
 |
| Shopping Cart (Buyer)        |<img width="1888" height="993" alt="Screenshot 2025-11-02 214211" src="https://github.com/user-attachments/assets/7b570516-ba26-46e6-9015-9c9021c6d882" />

 |
| Checkout (Buyer)             | <img width="1877" height="972" alt="Screenshot 2025-11-02 214310" src="https://github.com/user-attachments/assets/f0f57c9d-dfab-480c-b8a6-00daab2a7c1a" />
 <img width="1919" height="983" alt="Screenshot 2025-11-02 214518" src="https://github.com/user-attachments/assets/235e7cd7-3b30-46ad-b367-70d3fadc1fda" />
 |
| Order History (Buyer)        | <img width="1892" height="986" alt="Screenshot 2025-11-02 214413" src="https://github.com/user-attachments/assets/fedd28ae-d0ab-4b98-9673-639bc550fa0d" />
 |
| Profile (Buyer)              | <img width="1886" height="985" alt="Screenshot 2025-11-02 220044" src="https://github.com/user-attachments/assets/56cf2783-6bd3-4c22-ac1b-c220e084e6d1" />
<img width="1884" height="985" alt="Screenshot 2025-11-02 220054" src="https://github.com/user-attachments/assets/0fc62684-2053-4927-8e49-dfd6c852a736" />
 |
| Dashboard (Seller)           | <img width="1893" height="986" alt="Screenshot 2025-11-02 220534" src="https://github.com/user-attachments/assets/cc165b98-0d0b-423b-96bb-128fa1738488" />
|
| Product Management (Seller)  | ![Product Management](./assets/product_management.png) |
| Add Product (Seller)         |<img width="1893" height="986" alt="Screenshot 2025-11-02 220534" src="https://github.com/user-attachments/assets/57422d35-343c-4b18-bc81-2cf834976a19" />
 |
| Edit Product (Seller)        |<img width="1890" height="976" alt="Screenshot 2025-11-02 220659" src="https://github.com/user-attachments/assets/5121f4f0-3913-4091-9733-a2e118aca4fa" />
 |
| Order Management (Seller)    |<img width="1886" height="981" alt="Screenshot 2025-11-02 220730" src="https://github.com/user-attachments/assets/eeb96499-0357-4592-a66a-0702edd64b76" />
 |


## Pembagian Tugas
| Bagian         | Tugas (Buyer / Seller)        | Anggota  |
|----------------|-------------------------------|----------|
| **Server-side**| Login (Buyer & Seller)        | 13523116 |
|                | Register (Buyer & Seller)     | 13523116 |
|                | Profile (Buyer & Seller)      | 13523116 |
|                | Dashboard (Seller)            | 13523116 |
|                | Product Management (Seller)   | 13523116 |
|                | Detail Produk (Buyer)         | 13523102 |
|                | Shopping Cart (Buyer)         | 13523102 |
|                | Checkout (Buyer)              | 13523102 |
|                | Order History (Buyer)         | 13523102 |
|                | Order Management (Seller)     | 13523102 |
|                | Product Discover (Buyer)      | 13523050 |
|                | Detail Store (Buyer)          | 13523050 |
|                | Add Product (Seller)          | 13523050 |
|                | Edit Product (Seller)         | 13523050 |
| **Client-side**| Login (Buyer & Seller)        | 13523116 |
|                | Register (Buyer & Seller)     | 13523116 |
|                | Profile (Buyer & Seller)      | 13523116 |
|                | Dashboard (Seller)            | 13523116 |
|                | Product Management (Seller)   | 13523116 |
|                | Detail Produk (Buyer)         | 13523102 |
|                | Shopping Cart (Buyer)         | 13523102 |
|                | Checkout (Buyer)              | 13523102 |
|                | Order History (Buyer)         | 13523102 |
|                | Order Management (Seller)     | 13523102 |
|                | Product Discover (Buyer)      | 13523050 |
|                | Detail Store (Buyer)          | 13523050 |
|                | Add Product (Seller)          | 13523050 |
|                | Edit Product (Seller)         | 13523050 |


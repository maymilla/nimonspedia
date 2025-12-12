<div align="center">
    <h1>Nimonspedia</h1>
    <h2>Milestone 2 Tugas Besar IF3110 Pengembangan Aplikasi Web</h2>

<img src="https://img.shields.io/badge/os-windows%20%7C%20apple%20%7C%20linux-lightgrey?logo=linux&logoColor=white" alt="OS">
<img src="https://img.shields.io/badge/php%2B-red?logo=php&logoColor=white" alt="PHP">
<img src="https://img.shields.io/badge/JavaScript%2B-blue?logo=javascript&logoColor=white" alt="Javascript">
<img src="https://img.shields.io/badge/TypeScript%2B-blue?logo=typescript&logoColor=white" alt="TypeScript">
<img src="https://img.shields.io/badge/React-lightblue?logo=react&logoColor=white" alt="React">
<img src="https://img.shields.io/badge/CSS%2B-yellow?logo=CSS&logoColor=white" alt="CSS">

<img src="https://img.shields.io/badge/PostgreSQL-blueviolet?logo=postgresql&logoColor=white" alt="PostgreSQL">
<img src="https://img.shields.io/badge/Socket.IO-black?logo=socketdotio&logoColor=white" alt="Socket.IO">
<img src="https://img.shields.io/badge/WebPush-green?logo=webauthn&logoColor=white" alt="WebPush">

</div>

## Deskripsi Program

Nimonspedia adalah aplikasi belanja online yang lengkap untuk pembeli, penjual, dan administrator. Anda dapat:

- **Pembeli**: Belanja produk, ikut lelang barang, chat dengan toko, dan melacak pesanan
- **Penjual**: Jual produk, buat lelang, kelola pesanan, dan terima pembayaran
- **Admin**: Kelola pengguna dan mengatur fitur-fitur aplikasi

Aplikasi ini dibuat untuk memberikan pengalaman belanja yang mudah, aman, dan menyenangkan untuk semua pengguna.

### Untuk Pembeli

- **Akun & Profil**: Daftar, login, dan kelola profil pribadi Anda
- **Saldo Dompet**: Top-up saldo dan lihat riwayat transaksi
- **Belanja Produk**: Cari produk, lihat detail, dan bandingkan harga antar toko
- **Keranjang**: Tambah/hapus produk ke keranjang dan update jumlah pesanan
- **Checkout**: Bayar pesanan dengan saldo yang dimiliki
- **Riwayat Pesanan**: Lihat semua pesanan, status pengiriman, dan terima barang
- **Lelang (Auction)**:
  - Lihat produk yang sedang dilelang dengan harga terkini dan penghitung waktu
  - Tawar harga produk yang diinginkan
  - Lihat penawaran terbaru dari pembeli lain secara langsung (tanpa refresh)
  - Terima notifikasi saat ditawar, menang lelang, atau lelang akan berakhir
- **Chat**:
  - Mulai percakapan dengan toko untuk bertanya
  - Kirim pesan, gambar, atau produk pilihan
  - Lihat pesan baru dan notifikasi saat ada balasan dari toko
- **Notifikasi**: Atur preferensi notifikasi untuk chat, lelang, dan pesanan

### Untuk Penjual

- **Akun & Toko**: Daftar, login, dan kelola profil toko Anda
- **Produk**:
  - Tambah produk baru dengan foto dan deskripsi
  - Edit atau hapus produk yang dijual
  - Lihat badge "DALAM LELANG" pada produk yang sedang dilelang
  - Tidak bisa edit/hapus produk saat sedang dilelang
- **Pesanan**:
  - Lihat daftar pesanan masuk
  - Terima atau tolak pesanan
  - Atur jadwal pengiriman
  - Lacak status pengiriman pesanan
  - Otomatis terima pembayaran saat pembeli menerima barang
- **Lelang (Auction)**:
  - Buat lelang dari produk yang sudah ada
  - Tentukan harga awal, kenaikan minimum, dan waktu berakhir
  - Hanya bisa punya 1 lelang aktif dalam satu waktu
  - Lihat penawaran masuk dengan real-time
  - Batalkan lelang sebelum ada yang menawar
  - Otomatis buat pesanan untuk pemenang lelang
- **Chat**:
  - Lihat percakapan dengan pembeli
  - Kirim pesan, gambar, atau produk yang ditawarkan
  - Lihat dan balas pesan secara real-time
  - Terima notifikasi saat ada pesan baru
- **Notifikasi**: Atur preferensi notifikasi untuk chat, lelang, dan pesanan

### Untuk Administrator

- **Login**: Masuk dengan email dan password khusus admin
- **Kelola Pengguna**:
  - Lihat daftar semua pembeli dan penjual
  - Cari pengguna berdasarkan nama atau email
  - Filter berdasarkan jenis pengguna (pembeli/penjual)
- **Atur Akses Fitur Per Pengguna**:
  - Nyalakan atau matikan fitur untuk pengguna tertentu (misal: disable chat untuk user X)
  - Tulis alasan saat menonaktifkan fitur
  - Pengguna akan melihat alasan saat mencoba menggunakan fitur yang dimatikan
  - Bisa mengaktifkan kembali kapan saja
- **Atur Akses Fitur Global**:
  - Nyalakan atau matikan fitur untuk semua pengguna (misal: matikan lelang sementara)
  - Perubahan berlaku langsung untuk semua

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

| Halaman                     | Tangkapan Layar                                                                                                                                                                                                                                                                  |
| --------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Login (Buyer & Seller)      | <img width="1890" height="992" alt="Login" src="https://github.com/user-attachments/assets/0701ef42-c4cc-469b-b123-271c93d164d4" />                                                                                                                                              |
| Register (Buyer & Seller)   | <img width="1888" height="985" alt="Register" src="https://github.com/user-attachments/assets/3cf2999f-ce23-489c-bca6-4cb0230fd3b4" />                                                                                                                                           |
| Product Discovery / Home    | <img width="1890" height="988" alt="Home" src="https://github.com/user-attachments/assets/394faebf-b696-45fd-910e-a2a13614f4ec" />                                                                                                                                               |
| Detail Produk (Buyer)       | <img width="1919" height="985" alt="Detail Produk" src="https://github.com/user-attachments/assets/00eb25cd-5899-483a-b011-8e4798286ecf" />                                                                                                                                      |
| Detail Store (Buyer)        | <img width="1886" height="992" alt="Detail Store" src="https://github.com/user-attachments/assets/2dee282c-a835-4b5f-89c6-57d8cfe83a9e" />                                                                                                                                       |
| Shopping Cart (Buyer)       | <img width="1888" height="993" alt="Shopping Cart" src="https://github.com/user-attachments/assets/7b570516-ba26-46e6-9015-9c9021c6d882" />                                                                                                                                      |
| Checkout (Buyer)            | <img width="1877" height="972" alt="Checkout 1" src="https://github.com/user-attachments/assets/f0f57c9d-dfab-480c-b8a6-00daab2a7c1a" /><img width="1919" height="983" alt="Checkout 2" src="https://github.com/user-attachments/assets/235e7cd7-3b30-46ad-b367-70d3fadc1fda" /> |
| Order History (Buyer)       | <img width="1892" height="986" alt="Order History" src="https://github.com/user-attachments/assets/fedd28ae-d0ab-4b98-9673-639bc550fa0d" />                                                                                                                                      |
| Profile (Buyer)             | <img width="1886" height="985" alt="Profile 1" src="https://github.com/user-attachments/assets/56cf2783-6bd3-4c22-ac1b-c220e084e6d1" /><img width="1884" height="985" alt="Profile 2" src="https://github.com/user-attachments/assets/0fc62684-2053-4927-8e49-dfd6c852a736" />   |
| Dashboard (Seller)          | <img width="1893" height="986" alt="Dashboard" src="https://github.com/user-attachments/assets/cc165b98-0d0b-423b-96bb-128fa1738488" />                                                                                                                                          |
| Product Management (Seller) | <img width="1312" height="587" alt="image" src="https://github.com/user-attachments/assets/431e0e9b-2ef1-416d-9b94-171fbbc24e9b" />                                                                                                                                              |
| Add Product (Seller)        | <img width="1893" height="986" alt="Add Product" src="https://github.com/user-attachments/assets/57422d35-343c-4b18-bc81-2cf834976a19" />                                                                                                                                        |
| Edit Product (Seller)       | <img width="1890" height="976" alt="Edit Product" src="https://github.com/user-attachments/assets/5121f4f0-3913-4091-9733-a2e118aca4fa" />                                                                                                                                       |
| Order Management (Seller)   | <img width="1886" height="981" alt="Order Management" src="https://github.com/user-attachments/assets/eeb96499-0357-4592-a66a-0702edd64b76" />                                                                                                                                   |
| Admin Login                 | ![Admin Login](./react/src/assets/admin-login.png)                                                                                                                                                                                                                               |
| Admin Dashboard             | ![Admin Dashboard](./react/src/assets/admin-dash.png)                                                                                                                                                                                                                            |
| Auction                     | ![Auction](./react/src/assets/auction.png)                                                                                                                                                                                                                                       |
| Auction Detail              | ![Auction Detail](./react/src/assets/auction-detail.jpeg)                                                                                                                                                                                                                        |
| Chat                        | ![Chat](./react/src/assets/chat.png)                                                                                                                                                                                                                                             |

## Pembagian Tugas Milestone 1

| Bagian          | Tugas (Buyer / Seller)      | Anggota  |
| --------------- | --------------------------- | -------- |
| **Server-side** | Login (Buyer & Seller)      | 13523116 |
|                 | Register (Buyer & Seller)   | 13523116 |
|                 | Profile (Buyer & Seller)    | 13523116 |
|                 | Dashboard (Seller)          | 13523116 |
|                 | Product Management (Seller) | 13523116 |
|                 | Detail Produk (Buyer)       | 13523102 |
|                 | Shopping Cart (Buyer)       | 13523102 |
|                 | Checkout (Buyer)            | 13523102 |
|                 | Order History (Buyer)       | 13523102 |
|                 | Order Management (Seller)   | 13523102 |
|                 | Product Discover (Buyer)    | 13523050 |
|                 | Detail Store (Buyer)        | 13523050 |
|                 | Add Product (Seller)        | 13523050 |
|                 | Edit Product (Seller)       | 13523050 |
| **Client-side** | Login (Buyer & Seller)      | 13523116 |
|                 | Register (Buyer & Seller)   | 13523116 |
|                 | Profile (Buyer & Seller)    | 13523116 |
|                 | Dashboard (Seller)          | 13523116 |
|                 | Product Management (Seller) | 13523116 |
|                 | Detail Produk (Buyer)       | 13523102 |
|                 | Shopping Cart (Buyer)       | 13523102 |
|                 | Checkout (Buyer)            | 13523102 |
|                 | Order History (Buyer)       | 13523102 |
|                 | Order Management (Seller)   | 13523102 |
|                 | Product Discover (Buyer)    | 13523050 |
|                 | Detail Store (Buyer)        | 13523050 |
|                 | Add Product (Seller)        | 13523050 |
|                 | Edit Product (Seller)       | 13523050 |


## Pembagian Tugas Milestone 2

| Bagian          | Tugas                    | Anggota  |
| --------------- | ------------------------ | -------- |
| **Server-side** | Admin Login              | 13523116 |
|                 | Admin Dashboard          | 13523116 |
|                 | Auction List             | 13523102 |
|                 | Auction Detail           | 13523102 |
|                 | Chat                     | 13523050 |
| **Client-side** | Admin Login              | 13523116 |
|                 | Admin Dashboard          | 13523116 |
|                 | Auction List             | 13523102 |
|                 | Auction Detail           | 13523102 |
|                 | Chat                     | 13523050 |

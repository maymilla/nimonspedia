-- =============================
-- SEEDER DATA DUMMY (PostgreSQL)
-- =============================

-- 1️⃣ User (10 users: 5 buyers, 5 sellers)
INSERT INTO "User" (name, email, password, role, address, balance, user_logo_path)
VALUES
('Alice Buyer', 'alice@example.com', '$2y$10$Sbjj6D6tuEBl/ClSn0Iuxe5zPsozqyWhc4JJnxD2fxeytuu6QLSVS', 'BUYER', 'Jakarta Selatan', 100000, '/public/assets/images/profiles/default-avatar.webp'), -- alicepass
('Bob Buyer', 'bob@example.com', '$2y$10$gC9F0DBOGQ1lDuUL3RP4e.DHqTC4Pw1qjZuyMOLQFuwcvDxpZj3IS', 'BUYER', 'Bandung', 150000, '/public/assets/images/profiles/default-avatar.webp'), -- bobpass
('Cindy Buyer', 'cindy@example.com', '$2y$10$ff2zURxX58FUwGVQ4ujBWeIPYqkPpifx5MxpFfscsRm9nmox/wT76', 'BUYER', 'Surabaya', 80000, '/public/assets/images/profiles/default-avatar.webp'), -- cindypass
('Dani Buyer', 'dani@example.com', '$2y$10$nbXgvBKoo4PeJUGILq65QOUJuBQ2Qv3ETlrT3JL33ePeANjoIG3pG', 'BUYER', 'Yogyakarta', 120000, '/public/assets/images/profiles/default-avatar.webp'), -- danipass
('Eka Buyer', 'eka@example.com', '$2y$10$aGkv4sOqcLbha3VSJIDVTuQll32uu4u6Yt4zEDMogQUlUfyUEndIK', 'BUYER', 'Medan', 90000, '/public/assets/images/profiles/default-avatar.webp'), -- ekapass

('Sally Seller', 'sally@example.com', '$2y$10$wVqtsVf6GfHWoda5TXwkxu7PZSHdDTvB9lACMKMLAopbdE6uqErKi', 'SELLER', 'Jakarta', 200000, '/public/assets/images/profiles/default-avatar.webp'), -- sallypass
('Tom Seller', 'tom@example.com', '$2y$10$JodYRD1R8An./reyZEweU.jEwARnJGBgxurIAXCeNtb9zcWOCWdBa', 'SELLER', 'Bandung', 250000, '/public/assets/images/profiles/default-avatar.webp'), -- tompass
('Nina Seller', 'nina@example.com', '$2y$10$dYk3iYuUOmhV1xkjHpKY1Oin.aWJecYiicB3m4dXVFPqVij.o1sYa', 'SELLER', 'Bali', 180000, '/public/assets/images/profiles/default-avatar.webp'), -- ninapass
('Rudi Seller', 'rudi@example.com', '$2y$10$Woldad0TXD8Vq3nuOL5vpOE3az8IPj17xWkgMAixNfKlecJgi67cO', 'SELLER', 'Semarang', 220000, '/public/assets/images/profiles/default-avatar.webp'), -- rudipass
('Vina Seller', 'vina@example.com', '$2y$10$MrSV6ZHx1uHRPdagegL1e.fgH3pcHAhIF7R2SnTlJ6VALnrY7jJ62', 'SELLER', 'Malang', 300000, '/public/assets/images/profiles/default-avatar.webp'); -- vinapass

-- 2️⃣ Store (10 stores, 1 per seller)
INSERT INTO Store (user_id, store_name, store_description, store_logo_path, balance)
VALUES
(6, 'Sally Fresh', 'Toko bahan segar organik', '/public/assets/images/profiles/default-avatar.webp', 50000),
(7, 'Tom Tech', 'Toko gadget dan aksesoris', '/public/assets/images/profiles/default-avatar.webp', 75000),
(8, 'Nina Beauty', 'Kosmetik dan perawatan kulit', '/public/assets/images/profiles/default-avatar.webp', 40000),
(9, 'Rudi Gear', 'Peralatan outdoor dan camping', '/public/assets/images/profiles/default-avatar.webp', 90000),
(10, 'Vina Home', 'Perabot rumah tangga estetik', '/public/assets/images/profiles/default-avatar.webp', 120000);

-- 3️⃣ Category (10 categories)
-- INSERT INTO Category (name) VALUES 
-- ('Electronics'),
-- ('Fashion'),
-- ('Home & Garden'),
-- ('Sports & Outdoors'),
-- ('Books'),
-- ('Toys & Games'),
-- ('Health & Beauty'),
-- ('Food & Beverages'),
-- ('Automotive'),
-- ('Art & Crafts');

-- 6️⃣ Product (50 products tambahan untuk store_id = 2)
INSERT INTO Product (store_id, product_name, description, price, stock, main_image_path)
VALUES
(1, 'Sayur Organik', 'Sayur segar langsung dari petani', 20000, 50, '/public/assets/default-product.jpg'),
(2, 'Headphone Wireless', 'Suara jernih dan bass mantap', 250000, 20, '/public/assets/default-product.jpg'),
(3, 'Lipstick Matte', 'Warna tahan lama', 120000, 30, '/public/assets/default-product.jpg'),
(4, 'Tenda Camping', 'Tenda 4 orang anti air', 400000, 10, '/public/assets/default-product.jpg'),
(5, 'Meja Kayu Minimalis', 'Cocok untuk ruang tamu', 600000, 15, '/public/assets/default-product.jpg'),
(1, 'Kemeja Denim', 'Desain kasual elegan', 150000, 25, '/public/assets/default-product.jpg'),
(2, 'Novel Fantasi', 'Buku petualangan dunia magis', 90000, 40, '/public/assets/default-product.jpg'),
(3, 'Camilan Kacang', 'Rasa gurih dan renyah', 30000, 100, '/public/assets/default-product.jpg'),
(4, 'Lampu Hias LED', 'Dekorasi kamar tidur', 80000, 35, '/public/assets/default-product.jpg'),
(5, 'Botol Air Reusable', 'Anti bocor dan eco-friendly', 50000, 60, '/public/assets/default-product.jpg'),
(2, 'Tas Ransel Kulit', 'Ransel elegan untuk kerja dan kuliah', 320000, 18, '/public/assets/default-product.jpg'),
(2, 'Powerbank 10000mAh', 'Kapasitas besar dan fast charging', 175000, 40, '/public/assets/default-product.jpg'),
(2, 'Kacamata Hitam', 'Perlindungan UV400, cocok untuk gaya kasual', 85000, 25, '/public/assets/default-product.jpg'),
(2, 'Mouse Wireless', 'Desain ergonomis dan responsif', 110000, 50, '/public/assets/default-product.jpg'),
(2, 'Keyboard Mekanikal', 'Switch tactile dan backlight RGB', 450000, 15, '/public/assets/default-product.jpg'),
(2, 'Jam Tangan Sport', 'Anti air dan dilengkapi stopwatch', 220000, 30, '/public/assets/default-product.jpg'),
(2, 'Charger Type-C Cepat', 'Output 25W untuk semua perangkat modern', 95000, 60, '/public/assets/default-product.jpg'),
(2, 'Speaker Bluetooth', 'Suara stereo dengan bass dalam', 280000, 20, '/public/assets/default-product.jpg'),
(2, 'Tripod Mini Kamera', 'Ringan dan mudah dibawa', 65000, 35, '/public/assets/default-product.jpg'),
(2, 'Casing HP Transparan', 'Anti-selip dan tahan benturan', 55000, 80, '/public/assets/default-product.jpg'),
(2, 'Smartwatch Fitness', 'Pantau detak jantung dan langkah harian', 350000, 40, '/public/assets/default-product.jpg'),
(2, 'Earbuds Bluetooth', 'Suara jernih dan nyaman di telinga', 180000, 50, '/public/assets/default-product.jpg'),
(2, 'Tas Pinggang Sport', 'Ringan dan cocok untuk lari', 120000, 30, '/public/assets/default-product.jpg'),
(2, 'Flashdisk 64GB', 'Menyimpan file dengan cepat', 75000, 80, '/public/assets/default-product.jpg'),
(2, 'Harddisk Eksternal 1TB', 'Backup data dengan aman', 550000, 25, '/public/assets/default-product.jpg'),
(2, 'Lampu Meja LED', 'Cahaya lembut dan hemat energi', 95000, 60, '/public/assets/default-product.jpg'),
(2, 'Speaker Mini Portable', 'Suara jernih, bisa dibawa kemana saja', 85000, 70, '/public/assets/default-product.jpg'),
(2, 'Mousepad Gaming', 'Permukaan halus dan anti slip', 45000, 100, '/public/assets/default-product.jpg'),
(2, 'Kursi Gaming Ergonomis', 'Nyaman untuk bermain lama', 900000, 15, '/public/assets/default-product.jpg'),
(2, 'Keyboard Wireless', 'Ringkas dan praktis untuk kerja', 250000, 30, '/public/assets/default-product.jpg'),
(2, 'Laptop Sleeve', 'Melindungi laptop dari goresan', 180000, 50, '/public/assets/default-product.jpg'),
(2, 'Holder HP Meja', 'Praktis untuk video call atau nonton', 60000, 80, '/public/assets/default-product.jpg'),
(2, 'Charger Wireless', 'Pengisian cepat tanpa kabel', 220000, 40, '/public/assets/default-product.jpg'),
(2, 'Tripod HP', 'Cocok untuk fotografi dan video', 90000, 35, '/public/assets/default-product.jpg'),
(2, 'Powerbank Slim', 'Desain tipis, kapasitas besar', 160000, 45, '/public/assets/default-product.jpg'),
(2, 'Kacamata Gaming', 'Reduces blue light for long session', 95000, 25, '/public/assets/default-product.jpg'),
(2, 'Speaker Bluetooth Waterproof', 'Bisa dibawa berenang', 300000, 20, '/public/assets/default-product.jpg'),
(2, 'Webcam HD', 'Video jernih untuk meeting online', 200000, 30, '/public/assets/default-product.jpg'),
(2, 'Mouse Gaming RGB', 'Desain ergonomis dan tombol ekstra', 180000, 50, '/public/assets/default-product.jpg'),
(2, 'Headset Gaming', 'Suara surround dan nyaman dipakai', 320000, 20, '/public/assets/default-product.jpg'),
(2, 'Router WiFi 6', 'Internet cepat dan stabil', 550000, 15, '/public/assets/default-product.jpg'),
(2, 'Kabel HDMI 2m', 'Transfer video berkualitas tinggi', 45000, 100, '/public/assets/default-product.jpg'),
(2, 'Adaptor USB-C', 'Kompatibel untuk berbagai perangkat', 85000, 60, '/public/assets/default-product.jpg'),
(2, 'Lampu RGB Strip', 'Dekorasi kamar dengan warna-warni', 120000, 40, '/public/assets/default-product.jpg'),
(2, 'Stand Laptop Portable', 'Meningkatkan ergonomi kerja', 95000, 50, '/public/assets/default-product.jpg'),
(2, 'Cooling Pad Laptop', 'Mencegah laptop panas saat dipakai', 150000, 30, '/public/assets/default-product.jpg'),
(2, 'Speaker Soundbar', 'Suara jernih untuk TV dan PC', 650000, 15, '/public/assets/default-product.jpg'),
(2, 'Kabel Charger Panjang 2m', 'Mudah dijangkau di rumah', 55000, 100, '/public/assets/default-product.jpg'),
(2, 'Lampu Gantung LED', 'Cahaya hangat untuk ruang tamu', 250000, 25, '/public/assets/default-product.jpg'),
(2, 'Power Strip USB', 'Colokan tambahan dan charging cepat', 90000, 50, '/public/assets/default-product.jpg'),
(2, 'Camera Action Mini', 'Rekam petualangan outdoor', 400000, 20, '/public/assets/default-product.jpg'),
(2, 'Speaker Portable Bluetooth', 'Kecil tapi bass mantap', 120000, 35, '/public/assets/default-product.jpg'),
(2, 'Kabel Audio 3.5mm', 'Kualitas suara stabil', 35000, 100, '/public/assets/default-product.jpg'),
(2, 'Flashdisk 32GB', 'Kapasitas cukup untuk file penting', 50000, 80, '/public/assets/default-product.jpg'),
(2, 'Microphone USB', 'Rekam suara dengan jelas', 250000, 25, '/public/assets/default-product.jpg'),
(2, 'Laptop Backpack', 'Banyak kantong dan tahan air', 350000, 30, '/public/assets/default-product.jpg'),
(2, 'Smart Lamp', 'Dapat dikontrol via HP', 200000, 40, '/public/assets/default-product.jpg'),
(2, 'Mouse Wireless Mini', 'Ringkas dan hemat energi', 90000, 60, '/public/assets/default-product.jpg'),
(2, 'Keyboard RGB', 'Tombol tactile dengan lampu warna', 400000, 20, '/public/assets/default-product.jpg'),
(2, 'External SSD 500GB', 'Cepat untuk transfer data', 750000, 15, '/public/assets/default-product.jpg'),
(2, 'Tripod Kamera Profesional', 'Stabil untuk foto dan video', 250000, 20, '/public/assets/default-product.jpg'),
(2, 'Headset Bluetooth', 'Praktis tanpa kabel', 280000, 35, '/public/assets/default-product.jpg'),
(2, 'Lampu Hias LED Strip', 'Dekorasi kamar kreatif', 95000, 50, '/public/assets/default-product.jpg'),
(2, 'Webcam Ring Light', 'Kamera + cahaya untuk streaming', 350000, 15, '/public/assets/default-product.jpg'),
(2, 'Powerbank 20000mAh', 'Kapasitas besar, charging cepat', 280000, 40, '/public/assets/default-product.jpg'),
(2, 'Smart Thermometer', 'Pantau suhu ruangan', 180000, 25, '/public/assets/default-product.jpg'),
(2, 'Bluetooth Tracker', 'Lacak barang pentingmu', 95000, 60, '/public/assets/default-product.jpg'),
(2, 'Keyboard Mekanikal Mini', 'Desain ringkas dan tactile', 350000, 20, '/public/assets/default-product.jpg'),
(2, 'Speaker Wireless Outdoor', 'Tahan air, bass mantap', 450000, 30, '/public/assets/default-product.jpg'),
(2, 'Lampu Emergency LED', 'Terang dan tahan lama', 150000, 50, '/public/assets/default-product.jpg'),
(2, 'Tripod Selfie', 'Ringan dan mudah digunakan', 65000, 70, '/public/assets/default-product.jpg');

-- 7️⃣ Category_Item (50 kategori random untuk produk baru, category_id 1-10)
INSERT INTO Category_Item (category_id, product_id)
VALUES (6, 36),(7, 37),(8, 38),(9, 39),(10, 40),
(1, 41),(2, 42),(3, 43),(4, 44),(5, 45),
(6, 46),(7, 47),(8, 48),(9, 49),(10, 50),
(1, 51),(2, 52),(3, 53),(4, 54),(5, 55),
(6, 56),(7, 57),(8, 58),(9, 59),(10, 60),
(1, 61),(2, 62),(3, 63),(4, 64),(5, 65),
(6, 66),(7, 67),(8, 68),(9, 69),(10, 70),
(1, 71),(2, 72),(3, 73),(4, 74),(5, 75),
(6, 76),(7, 77),(8, 78),(9, 79),(10, 80),
(1, 81),(2, 82),(3, 83),(4, 84),(5, 85),
(6, 86),(7, 87),(8, 88),(9, 89),(10, 90),
(1, 91),(2, 92),(3, 93),(4, 94),(5, 95),
(6, 96),(7, 97),(8, 98),(9, 99),(10, 100);

-- 6️⃣ Cart_Item (10 kombinasi random buyer & product)
INSERT INTO Cart_Item (buyer_id, product_id, quantity)
VALUES
(1, 2, 1),
(1, 3, 2),
(2, 4, 1),
(2, 5, 3),
(3, 1, 2),
(3, 7, 1),
(4, 8, 5),
(4, 9, 1),
(5, 6, 2),
(5, 10, 1);

-- 7️⃣ Orders (10 orders total)
INSERT INTO Orders (buyer_id, store_id, total_price, shipping_address, status)
VALUES
(1, 2, 250000, 'Jakarta Selatan', 'waiting_approval'),
(2, 3, 240000, 'Bandung', 'approved'),
(3, 4, 400000, 'Surabaya', 'on_delivery'),
(4, 5, 600000, 'Yogyakarta', 'waiting_approval'),
(5, 2, 150000, 'Medan', 'approved'),
(1, 2, 90000, 'Jakarta Selatan', 'received'),
(2, 2, 30000, 'Bandung', 'received'),
(3, 2, 80000, 'Surabaya', 'on_delivery'),
(4, 3, 50000, 'Yogyakarta', 'approved'),
(5, 1, 20000, 'Medan', 'waiting_approval');

-- 8️⃣ Order_Items (2 per order → total 20)
INSERT INTO Order_Items (order_id, product_id, quantity, price_at_order, subtotal)
VALUES
(1, 2, 1, 250000, 250000),
(1, 3, 1, 120000, 120000),
(2, 3, 2, 120000, 240000),
(3, 4, 1, 400000, 400000),
(4, 5, 1, 600000, 600000),
(5, 6, 1, 150000, 150000),
(6, 7, 1, 90000, 90000),
(7, 8, 3, 10000, 30000),
(8, 9, 1, 80000, 80000),
(9, 10, 1, 50000, 50000),
(10, 1, 1, 20000, 20000),
(2, 5, 1, 600000, 600000),
(3, 2, 1, 250000, 250000),
(4, 9, 2, 80000, 160000),
(5, 10, 1, 50000, 50000),
(6, 3, 1, 120000, 120000),
(7, 1, 2, 20000, 40000),
(8, 5, 1, 600000, 600000),
(9, 6, 2, 150000, 300000),
(10, 7, 1, 90000, 90000);
